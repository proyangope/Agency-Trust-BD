<?php

namespace Tests\Feature;

use App\Enums\AgencyStatus;
use App\Enums\LeadStatus;
use App\Enums\ReviewStatus;
use App\Enums\ScamReportStatus;
use App\Enums\UserRole;
use App\Models\Agency;
use App\Models\ConsultationLead;
use App\Models\Review;
use App\Models\ScamReport;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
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
        $this->post(route('register.store'), [
            'full_name' => 'Bad Actor',
            'email' => 'badadmin@example.com',
            'phone' => '+8801700000099',
            'role' => 'ADMIN',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ])->assertSessionHasErrors('role');

        $this->assertDatabaseMissing('users', ['email' => 'badadmin@example.com']);

        $this->post(route('register.store'), [
            'full_name' => 'New Agency Owner',
            'email' => 'newagency@example.com',
            'phone' => '+8801711998877',
            'role' => 'AGENCY',
            'agency_name' => 'Dhaka Merit Consultancy',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ])->assertRedirect(route('agency.profile.edit'));

        $this->assertDatabaseHas('agencies', [
            'agency_name' => 'Dhaka Merit Consultancy',
            'status' => AgencyStatus::PENDING->value,
        ]);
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

        // Non-admin cannot inspect private proof document
        $this->actingAs($student)
            ->get(route('admin.documents.show', ['type' => 'review', 'id' => $review->review_id, 'field' => 'proof_doc']))
            ->assertForbidden();

        // Admin can inspect private proof and approve review
        $this->actingAs($admin)
            ->get(route('admin.documents.show', ['type' => 'review', 'id' => $review->review_id, 'field' => 'proof_doc']))
            ->assertOk();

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

        $this->actingAs($admin)
            ->post(route('admin.reports.action', $report), [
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
}
