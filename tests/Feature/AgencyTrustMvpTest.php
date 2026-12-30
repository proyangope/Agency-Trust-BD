<?php

namespace Tests\Feature;

use App\Enums\AgencyStatus;
use App\Enums\LeadStatus;
use App\Enums\ReviewStatus;
use App\Enums\ScamReportStatus;
use App\Enums\UserRole;
use App\Mail\EmailVerificationOtpMail;
use App\Models\Agency;
use App\Models\ConsultationLead;
use App\Models\EmailVerificationOtp;
use App\Models\PendingRegistration;
use App\Models\Review;
use App\Models\ScamReport;
use App\Models\User;
use App\Services\EmailOtpService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AgencyTrustMvpTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_discovery_enforces_mandatory_approval_gate(): void
    {
        $this->seed(DatabaseSeeder::class);

        $approved = Agency::where('agency_name', 'Horizon Global Education BD')->firstOrFail();
        $pending = Agency::where('agency_name', 'Apex Career & Study Hub')->firstOrFail();
        $suspended = Agency::where('agency_name', 'QuickFly Express Migration')->firstOrFail();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Horizon Global Education BD')
            ->assertDontSee('Apex Career & Study Hub')
            ->assertDontSee('QuickFly Express Migration');

        $this->get(route('agencies.index', ['country' => 'UK', 'service' => 'Study Abroad', 'filter_submitted' => 1]))
            ->assertOk()
            ->assertSee('Horizon Global Education BD');

        $this->get(route('agencies.show', $approved))->assertOk();
        $this->get(route('agencies.show', $pending))->assertNotFound();
        $this->get(route('agencies.show', $suspended))->assertNotFound();
    }

    public function test_public_registration_blocks_admin_and_creates_role_profiles(): void
    {
        Mail::fake();

        $this->post(route('register.store'), [
            'full_name' => 'Bad Actor',
            'email' => 'badadmin@gmail.com',
            'phone' => '+8801700000099',
            'role' => 'ADMIN',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ])->assertSessionHasErrors('role');

        $this->assertDatabaseMissing('users', ['email' => 'badadmin@gmail.com']);

        $agencyOtp = null;

        $this->post(route('register.store'), [
            'full_name' => 'New Agency Owner',
            'email' => 'newagency@gmail.com',
            'phone' => '+8801711998877',
            'role' => 'AGENCY',
            'agency_name' => 'Dhaka Merit Consultancy',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ])->assertRedirect(route('verification.notice'));

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'newagency@gmail.com']);
        $this->assertDatabaseMissing('agencies', ['agency_name' => 'Dhaka Merit Consultancy']);
        $this->assertDatabaseHas('pending_registrations', [
            'email' => 'newagency@gmail.com',
            'phone' => '01711998877',
        ]);

        Mail::assertSent(EmailVerificationOtpMail::class, function (EmailVerificationOtpMail $mail) use (&$agencyOtp): bool {
            $agencyOtp = $mail->otpCode;

            return $mail->hasTo('newagency@gmail.com');
        });

        $this->post(route('verification.verify'), ['otp' => $agencyOtp])
            ->assertRedirect(route('agency.dashboard'));

        $this->assertDatabaseHas('agencies', [
            'agency_name' => 'Dhaka Merit Consultancy',
            'status' => AgencyStatus::PENDING->value,
        ]);

        $createdUser = User::where('email', 'newagency@gmail.com')->firstOrFail();
        $this->assertNotNull($createdUser->email_verified_at);
        $this->assertAuthenticatedAs($createdUser);
        $this->assertDatabaseMissing('pending_registrations', ['email' => 'newagency@gmail.com']);
    }

    public function test_student_profile_consultation_and_two_way_lead_sync(): void
    {
        $this->seed(DatabaseSeeder::class);

        $student = User::where('email', 'student@agencytrust.bd')->firstOrFail();
        $alBaraka = Agency::where('agency_name', 'Al-Baraka Overseas Recruiting')->firstOrFail();

        $this->actingAs($student)
            ->put(route('client.profile.update'), [
                'full_name' => 'Ahmed Nafis',
                'phone' => '+8801711223344',
                'target_country' => 'UK',
                'expected_intake' => 'Fall 2026',
                'budget' => 3000000,
                'intended_major' => 'Computer Science (CSE)',
                'funding_interest' => 'Looking for Scholarship',
                'latest_degree' => "Bachelor's",
                'institution_name' => 'North South University',
                'ssc_gpa' => 5.00,
                'hsc_gpa' => 4.92,
                'cgpa' => 3.74,
                'graduation_year' => 2025,
                'english_test_type' => 'IELTS',
                'ielts_score' => 7.0,
                'moi_status' => 'Have MOI',
                'study_gap' => 'No Gap',
                'current_occupation' => 'Student',
                'passport_status' => 'Have Passport',
                'current_city' => 'Dhaka',
                'additional_notes' => 'Ready for Fall 2026.',
            ])
            ->assertRedirect(route('client.profile.edit'));

        $this->actingAs($student)
            ->post(route('client.consult.store', $alBaraka))
            ->assertRedirect(route('client.requests.index'));

        $lead = ConsultationLead::where('client_user_id', $student->user_id)
            ->where('agency_id', $alBaraka->agency_id)
            ->firstOrFail();

        $this->assertSame(LeadStatus::NEW, $lead->status);

        $this->actingAs($student)
            ->get(route('client.requests.index'))
            ->assertOk()
            ->assertSee('Sent');

        // Agency views lead -> automatically transitions NEW -> VIEWED
        $agencyOwner = $alBaraka->user;
        $this->actingAs($agencyOwner)
            ->get(route('agency.leads.show', $lead))
            ->assertOk();

        $this->assertSame(LeadStatus::VIEWED, $lead->fresh()->status);

        $this->actingAs($student)
            ->get(route('client.requests.index'))
            ->assertOk()
            ->assertSee('Viewed');

        // Agency marks lead as CONTACTED -> syncs to client and updates Trust Score
        $this->actingAs($agencyOwner)
            ->patch(route('agency.leads.status', $lead), ['status' => 'CONTACTED'])
            ->assertSessionHasNoErrors();

        $this->assertSame(LeadStatus::CONTACTED, $lead->fresh()->status);
    }

    public function test_worker_directory_prioritizes_bmet_verified_agencies_by_default(): void
    {
        $this->seed(DatabaseSeeder::class);

        $worker = User::where('email', 'worker@agencytrust.bd')->firstOrFail();

        $this->actingAs($worker)
            ->get(route('agencies.index'))
            ->assertOk()
            ->assertSee('Al-Baraka Overseas Recruiting')
            ->assertDontSee('Horizon Global Education BD');
    }

    public function test_rbac_and_admin_login_separation(): void
    {
        $this->seed(DatabaseSeeder::class);

        $student = User::where('email', 'student@agencytrust.bd')->firstOrFail();
        $horizon = Agency::where('agency_name', 'Horizon Global Education BD')->firstOrFail();
        $alBarakaLead = ConsultationLead::whereHas('agency', fn ($q) => $q->where('agency_name', 'Al-Baraka Overseas Recruiting'))->firstOrFail();

        // Admin cannot log in through public /login
        $this->post(route('login.store'), [
            'email' => 'admin@agencytrust.bd',
            'password' => 'Admin@12345',
        ])->assertSessionHasErrors('email');

        // Student cannot log in through /admin/login
        $this->post(route('admin.login.store'), [
            'email' => 'student@agencytrust.bd',
            'password' => 'Password@123',
        ])->assertSessionHasErrors('email');

        // Student blocked from agency/admin portals
        $this->actingAs($student)->get(route('agency.dashboard'))->assertForbidden();
        $this->actingAs($student)->get(route('admin.dashboard'))->assertForbidden();

        // Agency cannot view another agency's lead
        $this->actingAs($horizon->user)->get(route('agency.leads.show', $alBarakaLead))->assertForbidden();
    }

    public function test_evidence_reviews_immutable_replies_private_docs_and_admin_actions(): void
    {
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('role', UserRole::ADMIN)->firstOrFail();
        $student = User::where('email', 'student@agencytrust.bd')->firstOrFail();
        $alBaraka = Agency::where('agency_name', 'Al-Baraka Overseas Recruiting')->firstOrFail();
        $pendingAgency = Agency::where('agency_name', 'Apex Career & Study Hub')->firstOrFail();

        // Client submits review with private Proof of Service
        $proof = UploadedFile::fake()->create('receipt.pdf', 120, 'application/pdf');
        $this->actingAs($student)
            ->post(route('client.reviews.store', $alBaraka), [
                'country' => 'Saudi Arabia',
                'rating' => 5,
                'review_text' => 'Honest service and full documentation support throughout my process.',
                'proof_doc' => $proof,
            ])
            ->assertRedirect(route('agencies.show', $alBaraka));

        $review = Review::where('client_user_id', $student->user_id)
            ->where('agency_id', $alBaraka->agency_id)
            ->latest('review_id')
            ->firstOrFail();

        $this->assertSame(ReviewStatus::PENDING, $review->status);
        Storage::disk('local')->assertExists($review->proof_doc);

        // Non-admin cannot inspect private proof document (raw or JSON preview)
        $this->actingAs($student)
            ->get(route('admin.documents.show', ['type' => 'review', 'id' => $review->review_id, 'field' => 'proof_doc']))
            ->assertForbidden();

        $this->actingAs($student)
            ->get(route('admin.documents.show', ['type' => 'review', 'id' => $review->review_id, 'field' => 'proof_doc', 'preview' => 'json']))
            ->assertForbidden();

        // Admin can inspect private proof (raw and JSON preview payload) and approve review
        $this->actingAs($admin)
            ->get(route('admin.documents.show', ['type' => 'review', 'id' => $review->review_id, 'field' => 'proof_doc']))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('admin.documents.show', ['type' => 'review', 'id' => $review->review_id, 'field' => 'proof_doc', 'preview' => 'json']))
            ->assertOk()
            ->assertJsonStructure(['filename', 'mime_type', 'data_base64']);

        $this->actingAs($admin)
            ->post(route('admin.reviews.approve', $review), ['admin_note' => 'Receipt verified.'])
            ->assertSessionHasNoErrors();

        $this->assertSame(ReviewStatus::APPROVED, $review->fresh()->status);

        // Agency can post ONE official reply, and cannot post a second
        $this->actingAs($alBaraka->user)
            ->post(route('agency.reviews.reply', $review), ['agency_reply' => 'Thank you for trusting us!'])
            ->assertRedirect(route('agency.reviews.index'));

        $this->actingAs($alBaraka->user)
            ->post(route('agency.reviews.reply', $review), ['agency_reply' => 'Second edit attempt'])
            ->assertForbidden();

        // Admin approves pending agency -> Trust Score becomes 70% (50 base + 20 regulatory)
        $this->actingAs($admin)
            ->post(route('admin.verifications.approve', $pendingAgency), [
                'verify_base_docs' => 1,
                'verify_regulatory' => 1,
            ])
            ->assertSessionHasNoErrors();

        $pendingAgency->refresh();
        $this->assertSame(AgencyStatus::APPROVED, $pendingAgency->status);
        $this->assertSame(70, $pendingAgency->trust_score);

        // Client submits scam report -> Admin deducts 20% then blacklists
        $this->actingAs($student)
            ->post(route('client.reports.store', $pendingAgency), [
                'reason' => 'Agency demanded unreceipted cash deposit outside official terms.',
            ])
            ->assertRedirect(route('agencies.show', $pendingAgency));

        $report = ScamReport::where('agency_id', $pendingAgency->agency_id)->latest('report_id')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.reports.action', $report), [
                'action' => 'DEDUCT_SCORE',
                'deduction_amount' => 20,
                'admin_note' => 'Verified violation warning.',
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame(50, $pendingAgency->fresh()->trust_score);
        $this->assertSame(ScamReportStatus::ACTION_TAKEN, $report->fresh()->status);

        $repeatReport = ScamReport::create([
            'reporter_user_id' => $student->user_id,
            'agency_id' => $pendingAgency->agency_id,
            'reason' => 'Repeated fraud complaint confirmed after initial penalty.',
            'status' => ScamReportStatus::PENDING,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.reports.action', $repeatReport), [
                'action' => 'BLACKLIST',
                'admin_note' => 'Repeated fraud complaint confirmed.',
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame(AgencyStatus::BLACKLISTED, $pendingAgency->fresh()->status);
        $this->actingAs($admin)->get(route('agencies.show', $pendingAgency))->assertOk();
        $this->actingAs($student)->get(route('agencies.show', $pendingAgency))->assertNotFound();
        auth()->logout();
        $this->get(route('agencies.show', $pendingAgency))->assertNotFound();
    }

    public function test_all_portal_views_render_cleanly_without_blade_errors(): void
    {
        $this->seed(DatabaseSeeder::class);

        $student = User::where('email', 'student@agencytrust.bd')->firstOrFail();
        $worker = User::where('email', 'worker@agencytrust.bd')->firstOrFail();
        $agencyOwner = User::where('email', 'horizon@agencytrust.bd')->firstOrFail();
        $admin = User::where('role', UserRole::ADMIN)->firstOrFail();

        // Guest Auth views
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
        $this->get(route('password.request'))->assertOk();
        $this->get(route('password.reset', ['token' => 'test-token', 'email' => 'student@agencytrust.bd']))->assertOk();
        $this->get(route('admin.login'))->assertOk();

        // Client Portal views (Student & Worker)
        $this->actingAs($student)->get(route('client.dashboard'))->assertOk();
        $this->actingAs($student)->get(route('client.profile.edit'))->assertOk();
        $this->actingAs($student)->get(route('client.requests.index'))->assertOk();
        $this->actingAs($student)->get(route('client.saved.index'))->assertOk();

        $this->actingAs($worker)->get(route('client.dashboard'))->assertOk();
        $this->actingAs($worker)->get(route('client.profile.edit'))->assertOk();

        // Agency Portal views
        $this->actingAs($agencyOwner)->get(route('agency.dashboard'))->assertOk();
        $this->actingAs($agencyOwner)->get(route('agency.profile.edit'))->assertOk();
        $this->actingAs($agencyOwner)->get(route('agency.leads.index'))->assertOk();
        $this->actingAs($agencyOwner)->get(route('agency.reviews.index'))->assertOk();

        // Admin Portal views
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.verifications.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.reviews.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.reports.index'))->assertOk();
    }

    public function test_country_wise_reviews_filtering_privacy_and_role_access(): void
    {
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('role', UserRole::ADMIN)->firstOrFail();
        $student = User::where('email', 'student@agencytrust.bd')->firstOrFail();
        $agencyOwner = User::where('email', 'horizon@agencytrust.bd')->firstOrFail();
        $horizon = Agency::where('agency_name', 'Horizon Global Education BD')->firstOrFail();

        // Create UK approved review (with HTML characters to verify escaping), an Australia unverified (PENDING) review, and a REJECTED review
        $scoreBeforePending = $horizon->fresh()->trust_score;

        $ukApproved = Review::factory()->approved()->create([
            'client_user_id' => $student->user_id,
            'agency_id' => $horizon->agency_id,
            'country' => 'UK',
            'review_text' => 'Super smooth UK CAS guidance <script>alert("xss")</script> for students.',
            'proof_doc' => 'private/review-proofs/secret-uk-proof.pdf',
        ]);

        $pendingUnverified = Review::factory()->create([
            'client_user_id' => $student->user_id,
            'agency_id' => $horizon->agency_id,
            'country' => 'Australia',
            'rating' => 5,
            'review_text' => 'Instant published review shown publicly as unverified.',
            'status' => ReviewStatus::PENDING,
        ]);

        Review::factory()->create([
            'client_user_id' => $student->user_id,
            'agency_id' => $horizon->agency_id,
            'country' => 'UK',
            'review_text' => 'Rejected spam review must remain hidden publicly.',
            'status' => ReviewStatus::REJECTED,
        ]);

        // Unverified (PENDING) review must NOT affect agency Trust Score
        $this->assertSame($scoreBeforePending, $horizon->fresh()->trust_score);

        // Role-aware navbar link visibility & Write a Review button
        $this->get(route('reviews.index'))
            ->assertOk()
            ->assertSee(route('reviews.index'))
            ->assertSee('Write a Review')
            ->assertSee($ukApproved->country)
            ->assertSee('Evidence Verified')
            ->assertSee('Unverified')
            ->assertSee('Instant published review shown publicly as unverified.')
            ->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false)
            ->assertDontSee('Rejected spam review must remain hidden publicly.')
            ->assertDontSee('student@agencytrust.bd')
            ->assertDontSee('+8801711223344')
            ->assertDontSee('secret-uk-proof.pdf');

        // Verify unverified review appears on Agency profile, while Home shows only Evidence Verified reviews and REJECTED stays hidden
        $this->get(route('agencies.show', $horizon))
            ->assertOk()
            ->assertSee('Instant published review shown publicly as unverified.')
            ->assertSee('Unverified')
            ->assertDontSee('Rejected spam review must remain hidden publicly.');

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('Instant published review shown publicly as unverified.')
            ->assertDontSee('Rejected spam review must remain hidden publicly.');

        // Admin rejecting hides the review immediately
        $this->actingAs($admin)
            ->post(route('admin.reviews.reject', $pendingUnverified), ['admin_note' => 'Insufficient proof'])
            ->assertSessionHasNoErrors();

        $this->get(route('reviews.index'))
            ->assertOk()
            ->assertDontSee('Instant published review shown publicly as unverified.');

        // Admin approving upgrades an Unverified review to Evidence Verified and recalculates Trust Score
        $scoreBeforeApprove = $horizon->fresh()->trust_score;
        $toVerify = Review::factory()->create([
            'client_user_id' => $student->user_id,
            'agency_id' => $horizon->agency_id,
            'country' => 'Germany',
            'rating' => 5,
            'review_text' => 'Review pending upgrade to evidence verified status.',
            'status' => ReviewStatus::PENDING,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.reviews.approve', $toVerify), ['admin_note' => 'Proof verified'])
            ->assertSessionHasNoErrors();

        $this->assertTrue($toVerify->fresh()->isEvidenceVerified());

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Review pending upgrade to evidence verified status.');
        $this->assertGreaterThanOrEqual($scoreBeforeApprove, $horizon->fresh()->trust_score);

        $this->actingAs($student)
            ->get(route('reviews.index', ['country' => 'UK']))
            ->assertOk()
            ->assertSee('Super smooth UK CAS guidance');

        // Explicit UK review must NOT leak into Canada filter even though Horizon serves Canada
        $this->get(route('reviews.index', ['country' => 'Canada']))
            ->assertOk()
            ->assertDontSee('Super smooth UK CAS guidance')
            ->assertSee('Helpful counselors in Banani office.');

        // Legacy review with null country falls back to linked agency target_countries
        $legacyNullCountryReview = Review::factory()->approved()->create([
            'client_user_id' => $student->user_id,
            'agency_id' => $horizon->agency_id,
            'country' => null,
            'review_text' => 'Legacy approved review matching agency target countries dynamically.',
        ]);

        $this->get(route('reviews.index', ['country' => 'Australia']))
            ->assertOk()
            ->assertSee('Legacy approved review matching agency target countries dynamically.')
            ->assertSee('Australia');

        $this->get(route('agencies.show', ['agency' => $horizon, 'country' => 'Australia']))
            ->assertOk()
            ->assertSee('Legacy approved review matching agency target countries dynamically.')
            ->assertSee('Australia');

        $legacyNullCountryReview->delete();

        // Invalid country in URL returns clean empty state without 500
        $this->get(route('reviews.index', ['country' => 'Atlantis']))
            ->assertOk()
            ->assertSee('No verified reviews found for this country yet.');

        // Agency profile country filter works and rejects unknown countries gracefully
        $this->get(route('agencies.show', ['agency' => $horizon, 'country' => 'UK']))
            ->assertOk()
            ->assertSee('Super smooth UK CAS guidance')
            ->assertDontSee('secret-uk-proof.pdf');

        $this->get(route('agencies.show', ['agency' => $horizon, 'country' => 'Atlantis']))
            ->assertOk()
            ->assertSee('No verified reviews found for this country yet.');

        // Navbar link and Write a Review button hidden for Agency & Admin
        $this->actingAs($agencyOwner)
            ->get(route('reviews.index'))
            ->assertOk()
            ->assertDontSee('Write a Review');

        $this->actingAs($agencyOwner)
            ->get(route('agency.dashboard'))
            ->assertOk()
            ->assertDontSee(route('reviews.index'));

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee(route('reviews.index'));

        // Backend role enforcement: Agency and Admin cannot POST a review
        $proof = UploadedFile::fake()->create('proof.pdf', 50, 'application/pdf');
        $this->actingAs($agencyOwner)
            ->post(route('client.reviews.store', $horizon), [
                'country' => 'UK',
                'rating' => 5,
                'review_text' => 'Unauthorized agency attempt to review.',
                'proof_doc' => $proof,
            ])
            ->assertForbidden();

        $this->actingAs($admin)
            ->post(route('client.reviews.store', $horizon), [
                'country' => 'UK',
                'rating' => 5,
                'review_text' => 'Unauthorized admin attempt to review.',
                'proof_doc' => $proof,
            ])
            ->assertForbidden();

        // Country is required and validated against centralized list
        $this->actingAs($student)
            ->post(route('client.reviews.store', $horizon), [
                'country' => 'Mars',
                'rating' => 5,
                'review_text' => 'Valid length review text for validation test.',
                'proof_doc' => $proof,
            ])
            ->assertSessionHasErrors('country');

        // Guest clicking Write a Review redirects cleanly to Login with intended URL
        auth()->logout();
        $this->get(route('reviews.write'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('url.intended', route('reviews.index'))
            ->assertSessionHas('info');
    }

    public function test_email_otp_verification_temp_mail_phone_normalization_and_gatekeeping(): void
    {
        Mail::fake();
        $this->seed(DatabaseSeeder::class);

        $approvedAgency = Agency::approved()->firstOrFail();

        // 1. Disposable email domains and invalid Bangladesh mobile numbers are rejected cleanly
        $this->post(route('register.store'), [
            'full_name' => 'Temp Mail User',
            'email' => 'fakeuser@YOPMAIL.com',
            'phone' => '01712345678',
            'role' => 'STUDENT',
            'password' => 'StrongPass@1',
            'password_confirmation' => 'StrongPass@1',
        ])->assertSessionHasErrors('email');

        $this->post(route('register.store'), [
            'full_name' => 'Bad Phone User',
            'email' => 'validstudent@gmail.com',
            'phone' => '+8801212345678',
            'role' => 'STUDENT',
            'password' => 'StrongPass@1',
            'password_confirmation' => 'StrongPass@1',
        ])->assertSessionHasErrors('phone');

        // 2. Register with Email A -> pending record created, NOT saved in users, NOT logged in
        $this->post(route('register.store'), [
            'full_name' => 'Rafi Ahmed',
            'email' => 'rafi.wrong.bd@gmail.com',
            'phone' => '+880 1812-345678',
            'role' => 'STUDENT',
            'password' => 'StrongPass@1',
            'password_confirmation' => 'StrongPass@1',
        ])->assertRedirect(route('verification.notice'));

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'rafi.wrong.bd@gmail.com']);
        $this->get(route('verification.notice'))
            ->assertOk()
            ->assertHeader('Cache-Control')
            ->assertSee('rafi.wrong.bd@gmail.com')
            ->assertSee('Wrong email? Go back to registration');

        // 3. Go back to /register and re-submit with Email B & SAME normalized phone -> replaces old pending row cleanly
        $capturedOtp = null;
        $this->post(route('register.store'), [
            'full_name' => 'Rafi Ahmed',
            'email' => 'rafi.student.bd@gmail.com',
            'phone' => '8801812345678',
            'role' => 'STUDENT',
            'password' => 'StrongPass@1',
            'password_confirmation' => 'StrongPass@1',
        ])->assertRedirect(route('verification.notice'));

        $this->assertDatabaseMissing('pending_registrations', ['email' => 'rafi.wrong.bd@gmail.com']);
        $pending = PendingRegistration::where('email', 'rafi.student.bd@gmail.com')->firstOrFail();
        $this->assertSame('01812345678', $pending->phone);
        $this->assertArrayNotHasKey('password', $pending->payload);
        $this->assertTrue(Hash::check('StrongPass@1', $pending->payload['password_hash']));

        $this->get(route('verification.notice'))
            ->assertOk()
            ->assertSee('rafi.student.bd@gmail.com');

        Mail::assertSent(EmailVerificationOtpMail::class, function (EmailVerificationOtpMail $mail) use (&$capturedOtp): bool {
            if ($mail->hasTo('rafi.student.bd@gmail.com')) {
                $capturedOtp = $mail->otpCode;

                return strlen($capturedOtp) === 6;
            }

            return false;
        });

        $this->assertNotSame($capturedOtp, $pending->otp_hash);
        $this->assertTrue(Hash::check($capturedOtp, $pending->otp_hash));

        // 4. Resend cooldown enforced on backend while cooldown > 0
        $this->post(route('verification.send'))->assertSessionHas('warning');

        // 5. Wrong OTP increments attempts and invalidates pending registration after 5 failures
        for ($i = 1; $i <= 4; $i++) {
            $this->post(route('verification.verify'), ['otp' => '000000'])
                ->assertSessionHasErrors('otp');
            $this->assertSame($i, $pending->fresh()->attempts);
        }

        $this->post(route('verification.verify'), ['otp' => '000000'])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors('otp');
        $this->assertDatabaseMissing('pending_registrations', ['email' => 'rafi.student.bd@gmail.com']);

        // 6. Re-submit registration, simulate expired OTP -> redirects cleanly to /register
        $this->post(route('register.store'), [
            'full_name' => 'Rafi Ahmed',
            'email' => 'rafi.student.bd@gmail.com',
            'phone' => '01812345678',
            'role' => 'STUDENT',
            'password' => 'StrongPass@1',
            'password_confirmation' => 'StrongPass@1',
        ])->assertRedirect(route('verification.notice'));

        $pending = PendingRegistration::where('email', 'rafi.student.bd@gmail.com')->firstOrFail();
        $pending->forceFill(['expires_at' => now()->subMinute(), 'sent_at' => now()->subMinutes(11)])->save();

        // Resend refreshes OTP when cooldown elapsed
        $freshOtp = null;
        $this->post(route('verification.send'))->assertSessionHas('success');
        Mail::assertSent(EmailVerificationOtpMail::class, function (EmailVerificationOtpMail $mail) use (&$freshOtp): bool {
            $freshOtp = $mail->otpCode;

            return true;
        });

        // 7. Verify fresh OTP -> creates User + StudentProfile, sets email_verified_at, logs in, and allows re-login (no double hash!)
        $this->post(route('verification.verify'), ['otp' => $freshOtp])
            ->assertRedirect(route('client.dashboard'))
            ->assertSessionHas('success');

        $user = User::where('email', 'rafi.student.bd@gmail.com')->firstOrFail();
        $this->assertNotNull($user->email_verified_at);
        $this->assertDatabaseHas('student_profiles', ['user_id' => $user->user_id]);
        $this->assertDatabaseMissing('pending_registrations', ['email' => 'rafi.student.bd@gmail.com']);

        // Duplicate phone is now blocked once verified user exists
        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->post(route('register.store'), [
            'full_name' => 'Duplicate Phone',
            'email' => 'rafi.other.bd@gmail.com',
            'phone' => '8801812345678',
            'role' => 'STUDENT',
            'password' => 'StrongPass@1',
            'password_confirmation' => 'StrongPass@1',
        ])->assertSessionHasErrors('phone');

        // Logout & Login with chosen plaintext password works (proving password was NOT double-hashed)
        $this->post(route('login.store'), [
            'email' => 'rafi.student.bd@gmail.com',
            'password' => 'StrongPass@1',
        ])->assertRedirect(route('client.dashboard'));

        // 8. Legacy/fallback unverified User record still blocked from portals & reviews by EnsureEmailIsVerified
        auth()->logout();
        $legacyUnverified = User::factory()->create(['email_verified_at' => null]);
        $this->actingAs($legacyUnverified)->get(route('client.dashboard'))->assertRedirect(route('verification.notice'));
        $this->actingAs($legacyUnverified)->get(route('reviews.write'))->assertRedirect(route('verification.notice'));
        $this->actingAs($legacyUnverified)->post(route('client.reviews.store', $approvedAgency), [
            'country' => 'UK',
            'rating' => 5,
            'review_text' => 'Should be blocked until email is verified.',
            'proof_doc' => UploadedFile::fake()->create('proof.pdf', 50, 'application/pdf'),
        ])->assertRedirect(route('verification.notice'));
    }

    public function test_client_avatar_and_agency_logo_upload_and_display(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $student = User::where('email', 'student@agencytrust.bd')->firstOrFail();
        $agencyOwner = User::where('email', 'horizon@agencytrust.bd')->firstOrFail();

        // Student uploads a profile photo (JPG/PNG/WEBP, max 2MB; real 1x1 PNG bytes work without ext-gd)
        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');
        $avatarFile = UploadedFile::fake()->createWithContent('student-avatar.png', $pngBytes);
        $this->actingAs($student)
            ->put(route('client.profile.update'), [
                'full_name' => 'Ahmed Nafis',
                'phone' => '+8801711223344',
                'target_country' => 'UK',
                'expected_intake' => 'Fall 2026',
                'budget' => 3000000,
                'intended_major' => 'Computer Science (CSE)',
                'funding_interest' => 'Looking for Scholarship',
                'latest_degree' => "Bachelor's",
                'institution_name' => 'North South University',
                'ssc_gpa' => 5.00,
                'hsc_gpa' => 4.92,
                'cgpa' => 3.74,
                'graduation_year' => 2025,
                'english_test_type' => 'IELTS',
                'ielts_score' => 7.0,
                'moi_status' => 'Have MOI',
                'study_gap' => 'No Gap',
                'current_occupation' => 'Student',
                'passport_status' => 'Have Passport',
                'current_city' => 'Banani, Dhaka',
                'avatar' => $avatarFile,
            ])
            ->assertRedirect(route('client.profile.edit'));

        $student->refresh();
        $this->assertNotNull($student->avatar_path);
        Storage::disk('public')->assertExists($student->avatar_path);

        // Uploaded avatar displays in navbar user pill, client dashboard, and public reviews
        $this->actingAs($student)->get(route('client.dashboard'))
            ->assertOk()
            ->assertSee($student->avatar_url);

        $this->get(route('reviews.index'))
            ->assertOk()
            ->assertSee($student->avatar_url);

        // Agency logo displays in navbar user pill, Agency Hub, and public reviews
        $logoFile = UploadedFile::fake()->createWithContent('horizon-logo.png', $pngBytes);
        $agency = $agencyOwner->agency;
        $this->actingAs($agencyOwner)
            ->put(route('agency.profile.update'), [
                'agency_name' => $agency->agency_name,
                'city' => $agency->city,
                'whatsapp_no' => $agency->whatsapp_no,
                'phone_no' => $agency->phone_no,
                'office_address' => $agency->office_address,
                'services' => $agency->services,
                'target_countries' => $agency->target_countries,
                'logo' => $logoFile,
            ])
            ->assertRedirect(route('agency.profile.edit'));

        $agency->refresh();
        $this->assertNotNull($agency->logo_path);
        Storage::disk('public')->assertExists($agency->logo_path);

        $this->actingAs($agencyOwner)->get(route('agency.dashboard'))
            ->assertOk()
            ->assertSee($agency->logo_url);

        $this->actingAs($student)->get(route('reviews.index'))
            ->assertOk()
            ->assertSee($agency->logo_url);
    }

    public function test_tourist_role_registration_otp_profile_consultation_and_admin_counts(): void
    {
        $this->seed(DatabaseSeeder::class);
        Mail::fake();
        Storage::fake('public');

        $agency = Agency::where('status', AgencyStatus::APPROVED)->firstOrFail();

        // 1. Register as TOURIST -> verify OTP -> creates User + TouristProfile
        $capturedOtp = null;
        $this->post(route('register.store'), [
            'full_name' => 'Tasnim Travel',
            'email' => 'tasnim.tourist.bd@gmail.com',
            'phone' => '01911223344',
            'role' => 'TOURIST',
            'password' => 'StrongPass@1',
            'password_confirmation' => 'StrongPass@1',
        ])->assertRedirect(route('verification.notice'));

        Mail::assertSent(EmailVerificationOtpMail::class, function (EmailVerificationOtpMail $mail) use (&$capturedOtp): bool {
            if ($mail->hasTo('tasnim.tourist.bd@gmail.com')) {
                $capturedOtp = $mail->otpCode;

                return strlen($capturedOtp) === 6;
            }

            return false;
        });

        $this->post(route('verification.verify'), ['otp' => $capturedOtp])
            ->assertRedirect(route('client.dashboard'));

        $tourist = User::where('email', 'tasnim.tourist.bd@gmail.com')->firstOrFail();
        $this->assertTrue($tourist->isTourist());
        $this->assertTrue($tourist->isClient());
        $this->assertDatabaseHas('tourist_profiles', ['user_id' => $tourist->user_id]);

        // 2. Dashboard pre-selects Tourist Visa and displays (TOURIST) badge
        $this->actingAs($tourist)->get(route('client.dashboard'))
            ->assertOk()
            ->assertSee('(TOURIST)')
            ->assertSee('Tourist Visa');

        // 3. Cannot send consultation before completing tourist profile
        $this->actingAs($tourist)
            ->post(route('client.consult.store', $agency))
            ->assertRedirect(route('client.profile.edit'));

        // 4. Update tourist profile + avatar
        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $avatarFile = UploadedFile::fake()->createWithContent('tourist-avatar.png', $pngBytes);

        $this->actingAs($tourist)
            ->put(route('client.profile.update'), [
                'full_name' => 'Tasnim Travel',
                'phone' => '01911223344',
                'preferred_country' => 'Malaysia',
                'travel_month' => 'December 2026',
                'trip_purpose' => 'Tourism / Sightseeing',
                'budget' => 250000,
                'passport_status' => 'Ready',
                'additional_notes' => 'Traveling with spouse for 7 days.',
                'avatar' => $avatarFile,
            ])
            ->assertRedirect(route('client.profile.edit'));

        $tourist->refresh()->load('touristProfile');
        $this->assertNotNull($tourist->avatar_path);
        $this->assertTrue($tourist->touristProfile->isReadyForConsultation());

        // 5. Submit 1-click consultation request and verify Agency sees TOURIST snapshot
        $this->actingAs($tourist)
            ->post(route('client.consult.store', $agency))
            ->assertRedirect(route('client.requests.index'));

        $lead = ConsultationLead::where('client_user_id', $tourist->user_id)->firstOrFail();
        $this->assertSame(UserRole::TOURIST, $lead->client_type);

        $agencyOwner = $agency->user;
        $this->actingAs($agencyOwner)
            ->get(route('agency.leads.index', ['client_type' => 'TOURIST']))
            ->assertOk()
            ->assertSee('Tasnim Travel')
            ->assertSee('TOURIST')
            ->assertSee('Tourism / Sightseeing');

        $this->actingAs($agencyOwner)
            ->get(route('agency.leads.show', $lead))
            ->assertOk()
            ->assertSee('Malaysia')
            ->assertSee('December 2026')
            ->assertSee('Tourism / Sightseeing')
            ->assertSee('Traveling with spouse for 7 days.');

        // 6. Admin dashboard includes Registered Tourists metric
        $admin = User::where('role', UserRole::ADMIN)->firstOrFail();
        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Registered Tourists');

        // 7. Public home shows updated client label
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Students, Workers &amp; Tourists', false);
    }

    public function test_admin_scam_report_reviewed_status_duplicate_lock_and_validation(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('role', UserRole::ADMIN)->firstOrFail();
        $student = User::where('email', 'student@agencytrust.bd')->firstOrFail();
        $agency = Agency::where('agency_name', 'Sylhet Global Pathways')->firstOrFail();
        $initialScore = $agency->trust_score;
        $initialPenalty = $agency->penalty_deduction;

        $report = ScamReport::create([
            'reporter_user_id' => $student->user_id,
            'agency_id' => $agency->agency_id,
            'reason' => 'Investigation test complaint requiring review before enforcement.',
            'status' => ScamReportStatus::PENDING,
        ]);

        // 1. MARK_REVIEWED moves PENDING -> REVIEWED without altering agency trust score or status
        $this->actingAs($admin)
            ->post(route('admin.reports.action', $report), [
                'action' => 'MARK_REVIEWED',
                'admin_note' => 'Contacting complainant for supporting bank receipt.',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $report->refresh();
        $agency->refresh();
        $this->assertSame(ScamReportStatus::REVIEWED, $report->status);
        $this->assertSame('MARK_REVIEWED', $report->admin_action);
        $this->assertNull($report->resolved_at);
        $this->assertSame($initialScore, $agency->trust_score);
        $this->assertSame($initialPenalty, $agency->penalty_deduction);

        $this->actingAs($admin)
            ->get(route('admin.reports.index', ['status' => 'REVIEWED']))
            ->assertOk()
            ->assertSee('Investigation test complaint requiring review before enforcement.');

        // 2. DEDUCT_SCORE resolves REVIEWED -> ACTION_TAKEN and deducts penalty once
        $this->actingAs($admin)
            ->post(route('admin.reports.action', $report), [
                'action' => 'DEDUCT_SCORE',
                'deduction_amount' => 15,
                'admin_note' => 'Confirmed delay in refund communication.',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $report->refresh();
        $agency->refresh();
        $this->assertSame(ScamReportStatus::ACTION_TAKEN, $report->status);
        $this->assertNotNull($report->resolved_at);
        $this->assertSame($initialPenalty + 15, $agency->penalty_deduction);
        $scoreAfterFirstPenalty = $agency->trust_score;

        // Resolved report view shows locked message instead of action form
        $this->actingAs($admin)
            ->get(route('admin.reports.index', ['status' => 'ACTION_TAKEN']))
            ->assertOk()
            ->assertSee('locked against duplicate actions.');

        // 3. Duplicate action attempt on already-resolved report is blocked with warning
        $this->actingAs($admin)
            ->post(route('admin.reports.action', $report), [
                'action' => 'DEDUCT_SCORE',
                'deduction_amount' => 25,
                'admin_note' => 'Duplicate submission should be blocked.',
            ])
            ->assertRedirect()
            ->assertSessionHas('warning');

        $agency->refresh();
        $this->assertSame($initialPenalty + 15, $agency->penalty_deduction);
        $this->assertSame($scoreAfterFirstPenalty, $agency->trust_score);

        // 4. DISMISS with out-of-range hidden deduction_amount (0) succeeds cleanly
        $dismissReport = ScamReport::create([
            'reporter_user_id' => $student->user_id,
            'agency_id' => $agency->agency_id,
            'reason' => 'Minor inquiry complaint to verify dismiss validation.',
            'status' => ScamReportStatus::PENDING,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.reports.action', $dismissReport), [
                'action' => 'DISMISS',
                'deduction_amount' => 0,
                'admin_note' => 'No policy breach found after reviewing facts.',
            ])
            ->assertRedirect()
            ->assertSessionHas('success')
            ->assertSessionDoesntHaveErrors();

        $this->assertSame(ScamReportStatus::DISMISSED, $dismissReport->fresh()->status);
    }

    public function test_production_seo_security_headers_legal_pages_sitemap_and_pagination_404(): void
    {
        $this->seed(DatabaseSeeder::class);

        $approved = Agency::where('status', AgencyStatus::APPROVED)->firstOrFail();

        // 1. Home page: Vite CSS (no Tailwind CDN), SEO meta tags, security headers, no public Admin login link
        $home = $this->get(route('home'));
        $home->assertOk()
            ->assertSee('<meta name="description"', false)
            ->assertSee('property="og:title"', false)
            ->assertDontSee('cdn.tailwindcss.com')
            ->assertDontSee('Admin Gatekeeper')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

        $this->assertNotEmpty($home->headers->get('Content-Security-Policy'));
        $this->assertNull($home->headers->get('X-Powered-By'));

        // Login page should not advertise the private admin login URL
        $this->get(route('login'))
            ->assertOk()
            ->assertDontSee('Private Admin Login')
            ->assertDontSee(route('admin.login'));

        // 2. Legal / info pages return 200 OK
        foreach (['pages.about', 'pages.contact', 'pages.privacy', 'pages.terms', 'pages.faq'] as $routeName) {
            $this->get(route($routeName))->assertOk();
        }

        // 3. Sitemap XML lists core pages and approved agency profile
        $sitemap = $this->get(route('sitemap'));
        $sitemap->assertOk()
            ->assertSee(route('agencies.index'), false)
            ->assertSee(route('agencies.show', $approved), false);
        $this->assertStringContainsString('application/xml', (string) $sitemap->headers->get('Content-Type'));

        // 4. Out-of-range pagination returns 404
        $this->get(route('agencies.index', ['page' => 999]))->assertNotFound();
        $this->get(route('reviews.index', ['page' => 999]))->assertNotFound();

        // 5. Admin login is noindex and rate-limited against brute force
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('noindex, nofollow', false);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('admin.login.store'), [
                'email' => 'admin@agencytrust.bd',
                'password' => 'WrongPass123!',
            ]);
        }

        $this->post(route('admin.login.store'), [
            'email' => 'admin@agencytrust.bd',
            'password' => 'WrongPass123!',
        ])->assertStatus(429);
    }

    public function test_security_audit_hardening_protections(): void
    {
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('role', UserRole::ADMIN)->firstOrFail();
        $student = User::where('role', UserRole::STUDENT)->firstOrFail();
        $worker = User::where('role', UserRole::WORKER)->firstOrFail();
        $tourist = User::factory()->create([
            'role' => UserRole::TOURIST,
            'email_verified_at' => now(),
            'phone' => '01755552222',
        ]);

        $approvedAgencies = Agency::where('status', AgencyStatus::APPROVED)->orderBy('agency_id')->get();
        $agencyA = $approvedAgencies[0];
        $agencyB = $approvedAgencies[1];
        $agencyOwnerA = $agencyA->user;
        $agencyOwnerB = $agencyB->user;
        $pendingAgency = Agency::where('status', AgencyStatus::PENDING)->firstOrFail();

        $existingReview = Review::where('agency_id', $agencyA->agency_id)
            ->where('status', ReviewStatus::APPROVED)
            ->firstOrFail();

        // 1. Admin Gatekeeper: guests redirect to /admin/login; all non-admin roles receive 403
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.audit-log.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.verifications.index'))->assertRedirect(route('admin.login'));

        foreach ([$student, $worker, $tourist, $agencyOwnerA] as $nonAdmin) {
            $this->actingAs($nonAdmin)->get(route('admin.dashboard'))->assertForbidden();
            $this->actingAs($nonAdmin)->get(route('admin.audit-log.index'))->assertForbidden();
            $this->actingAs($nonAdmin)->post(route('admin.reviews.approve', $existingReview), ['admin_note' => 'Bypass'])->assertForbidden();
            $this->actingAs($nonAdmin)->post(route('admin.verifications.approve', $pendingAgency), ['verify_base_docs' => 1])->assertForbidden();
        }

        // 2. Review mass-assignment prevention (cannot self-approve)
        $freshReviewer = User::factory()->create([
            'role' => UserRole::STUDENT,
            'email_verified_at' => now(),
            'phone' => '01755551111',
        ]);
        $proof = UploadedFile::fake()->create('proof.pdf', 80, 'application/pdf');

        $this->actingAs($freshReviewer)
            ->post(route('client.reviews.store', $agencyA), [
                'country' => 'UK',
                'rating' => 5,
                'review_text' => 'Testing that injected status and moderator fields are ignored completely.',
                'proof_doc' => $proof,
                'status' => 'APPROVED',
                'moderated_by' => $admin->user_id,
                'is_verified' => 1,
                'evidence_verified' => 1,
            ])
            ->assertRedirect(route('agencies.show', $agencyA));

        $createdReview = Review::where('client_user_id', $freshReviewer->user_id)
            ->where('agency_id', $agencyA->agency_id)
            ->firstOrFail();
        $this->assertSame(ReviewStatus::PENDING, $createdReview->status);
        $this->assertNull($createdReview->moderated_by);

        // 3. Duplicate active review blocked + Trust Score counts distinct verified reviewers only
        $reviewCountBefore = Review::where('client_user_id', $freshReviewer->user_id)
            ->where('agency_id', $agencyA->agency_id)
            ->count();

        $this->actingAs($freshReviewer)
            ->post(route('client.reviews.store', $agencyA), [
                'country' => 'UK',
                'rating' => 5,
                'review_text' => 'Duplicate active review attempt should be blocked cleanly.',
                'proof_doc' => UploadedFile::fake()->create('proof2.pdf', 80, 'application/pdf'),
            ])
            ->assertRedirect(route('agencies.show', $agencyA))
            ->assertSessionHas('warning');

        $this->assertSame(
            $reviewCountBefore,
            Review::where('client_user_id', $freshReviewer->user_id)->where('agency_id', $agencyA->agency_id)->count()
        );

        $isolatedAgency = Agency::factory()->create([
            'status' => AgencyStatus::APPROVED,
            'base_docs_verified' => true,
            'regulatory_verified' => false,
            'penalty_deduction' => 0,
            'trust_score' => 50,
        ]);
        Review::factory()->approved()->count(2)->create([
            'client_user_id' => $freshReviewer->user_id,
            'agency_id' => $isolatedAgency->agency_id,
            'rating' => 5,
        ]);
        $breakdown = app(\App\Services\TrustScoreService::class)->breakdown($isolatedAgency);
        $this->assertSame(5, $breakdown['positive_reviews']);
        $this->assertSame(55, $breakdown['total']);

        // 4. Trust Score & verification mass-assignment prevention on agency profile update
        $this->actingAs($agencyOwnerA)
            ->put(route('agency.profile.update'), [
                'agency_name' => $agencyA->agency_name,
                'city' => $agencyA->city ?? 'Dhaka',
                'office_address' => $agencyA->office_address ?? 'Gulshan, Dhaka',
                'whatsapp_no' => $agencyA->whatsapp_no ?? '01700000000',
                'phone_no' => $agencyA->phone_no ?? '01700000000',
                'services' => $agencyA->services ?? ['Study Abroad'],
                'target_countries' => $agencyA->target_countries ?? ['UK'],
                'trust_score' => 100,
                'base_docs_verified' => 1,
                'regulatory_verified' => 1,
                'penalty_deduction' => 0,
                'status' => 'APPROVED',
            ]);
        $pendingOwner = $pendingAgency->user;
        $this->actingAs($pendingOwner)
            ->put(route('agency.profile.update'), [
                'agency_name' => $pendingAgency->agency_name,
                'city' => $pendingAgency->city ?? 'Dhaka',
                'office_address' => $pendingAgency->office_address ?? 'Banani, Dhaka',
                'whatsapp_no' => $pendingAgency->whatsapp_no ?? '01711111111',
                'phone_no' => $pendingAgency->phone_no ?? '01711111111',
                'services' => ['Study Abroad'],
                'target_countries' => ['UK'],
                'trust_score' => 100,
                'base_docs_verified' => 1,
                'regulatory_verified' => 1,
                'penalty_deduction' => 0,
                'status' => 'APPROVED',
            ]);
        $pendingAgency->refresh();
        $this->assertSame(AgencyStatus::PENDING, $pendingAgency->status);
        $this->assertSame(0, $pendingAgency->trust_score);
        $this->assertFalse($pendingAgency->base_docs_verified);

        // 5. IDOR & unpublished agency protections
        $leadForA = ConsultationLead::create([
            'client_user_id' => $freshReviewer->user_id,
            'agency_id' => $agencyA->agency_id,
            'client_type' => UserRole::STUDENT,
            'status' => LeadStatus::NEW,
            'profile_snapshot' => ['type' => 'STUDENT'],
        ]);

        $this->actingAs($agencyOwnerB)->get(route('agency.leads.show', $leadForA))->assertForbidden();
        $this->actingAs($agencyOwnerB)->patch(route('agency.leads.status', $leadForA), ['status' => 'CONTACTED'])->assertForbidden();

        $unrepliedReview = Review::factory()->approved()->create([
            'client_user_id' => $worker->user_id,
            'agency_id' => $agencyA->agency_id,
            'agency_reply' => null,
        ]);
        $this->actingAs($agencyOwnerB)
            ->post(route('agency.reviews.reply', $unrepliedReview), ['agency_reply' => 'Unauthorized cross-agency reply.'])
            ->assertForbidden();

        // Client cannot probe/report unpublished PENDING agency by ID
        $this->actingAs($student)
            ->post(route('client.reports.store', $pendingAgency), [
                'reason' => 'Attempting to submit a report against an unpublished pending agency.',
            ])
            ->assertNotFound();

        // Client cannot spoof another user's phone number on profile update
        $this->actingAs($student)
            ->put(route('client.profile.update'), [
                'full_name' => $student->full_name,
                'phone' => $worker->phone,
                'target_country' => 'UK',
                'expected_intake' => 'Fall 2027',
                'budget' => 2500000,
                'intended_major' => 'CSE',
                'funding_interest' => 'Self-Funded',
                'latest_degree' => "Bachelor's",
                'institution_name' => 'University of Dhaka (DU)',
                'ssc_gpa' => 5.00,
                'hsc_gpa' => 5.00,
                'english_test_type' => 'IELTS',
                'moi_status' => 'Have MOI',
                'study_gap' => 'No Gap',
                'current_occupation' => 'Student',
                'passport_status' => 'Have Passport',
                'current_city' => 'Dhaka',
            ])
            ->assertSessionHasErrors('phone');
    }
}
