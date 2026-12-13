<?php

namespace Tests\Feature;

use App\Models\Agency;
use App\Models\ConsultationLead;
use App\Models\Review;
use App\Models\ScamReport;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MvpWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role, string $email): User
    {
        return User::create([
            'name' => ucfirst(strtolower($role)).' User',
            'email' => $email,
            'phone' => '01700000000',
            'role' => $role,
            'password' => Hash::make('Password123'),
        ]);
    }

    private function agencyFor(User $owner, array $attributes = []): Agency
    {
        return Agency::create(array_merge([
            'user_id' => $owner->id,
            'agency_name' => 'Test Agency',
            'slug' => 'test-agency',
            'office_address' => 'Dhaka',
            'whatsapp_no' => '8801700000000',
            'phone' => '8801700000000',
            'services' => ['Study Abroad'],
            'target_countries' => ['UK'],
            'status' => 'APPROVED',
            'trust_score' => 70,
            'average_rating' => 4.5,
        ], $attributes));
    }

    public function test_public_sitemap_pages_load(): void
    {
        $owner = $this->user('AGENCY', 'owner@example.com');
        $agency = $this->agencyFor($owner);

        $this->get('/')->assertOk();
        $this->get('/agencies')->assertOk();
        $this->get('/agency/'.$agency->slug)->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
        $this->get('/admin/login')->assertOk();
    }

    public function test_pending_agency_is_hidden_from_public_directory(): void
    {
        $owner = $this->user('AGENCY', 'pending@example.com');
        $agency = $this->agencyFor($owner, ['status' => 'PENDING', 'slug' => 'pending-agency']);

        $this->get('/agencies')->assertDontSee($agency->agency_name);
        $this->get('/agency/'.$agency->slug)->assertNotFound();
    }

    public function test_student_dashboard_profile_and_requests_pages_load(): void
    {
        $student = $this->user('STUDENT', 'student@example.com');
        $student->studentProfile()->create(['target_country' => 'UK']);

        $this->actingAs($student)->get('/dashboard')->assertOk();
        $this->actingAs($student)->get('/profile')->assertOk();
        $this->actingAs($student)->get('/my-requests')->assertOk();
        $this->actingAs($student)->get('/saved')->assertOk();
    }

    public function test_worker_profile_updates_and_my_requests_pages_load(): void
    {
        $worker = $this->user('WORKER', 'worker@example.com');
        $worker->workerProfile()->create();

        $this->actingAs($worker)
            ->post('/profile/worker', [
                'preferred_country' => 'Saudi Arabia',
                'job_skill' => 'Electrician',
                'experience' => '3+ Years',
                'passport_status' => 'Ready',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('worker_profiles', [
            'user_id' => $worker->id,
            'preferred_country' => 'Saudi Arabia',
            'job_skill' => 'Electrician',
        ]);
        $this->actingAs($worker)->get('/my-requests')->assertOk();
    }

    public function test_student_profile_updates_and_profile_completion_is_calculated(): void
    {
        $student = $this->user('STUDENT', 'student-profile@example.com');
        $student->studentProfile()->create();

        $this->actingAs($student)
            ->post('/profile/student', [
                'target_country' => 'UK',
                'expected_intake' => 'Fall 2026',
                'budget' => 2500000,
                'intended_major' => 'CSE',
                'latest_degree' => 'HSC',
                'ssc_gpa' => 5,
                'hsc_gpa' => 4.83,
                'cgpa' => 3.90,
                'test_type' => 'IELTS',
                'ielts_score' => 7,
                'study_gap' => 'No Gap',
                'passport_status' => 'Have Passport',
                'current_city' => 'Dhaka',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('student_profiles', [
            'user_id' => $student->id,
            'target_country' => 'UK',
            'intended_major' => 'CSE',
        ]);
        $this->actingAs($student)->get('/dashboard')->assertOk()->assertSee('100%');
    }

    public function test_consultation_request_saves_lead_and_two_way_status_sync(): void
    {
        $student = $this->user('STUDENT', 'lead-client@example.com');
        $owner = $this->user('AGENCY', 'lead-owner@example.com');
        $agency = $this->agencyFor($owner);

        $this->actingAs($student)
            ->post('/agency/'.$agency->id.'/consult')
            ->assertRedirect();

        $lead = ConsultationLead::firstOrFail();
        $this->assertDatabaseHas('consultation_leads', [
            'client_user_id' => $student->id,
            'agency_id' => $agency->id,
            'status' => 'NEW',
        ]);

        $this->actingAs($owner)
            ->post('/agency/leads/'.$lead->id.'/status', ['status' => 'CONTACTED'])
            ->assertRedirect();

        $this->assertDatabaseHas('consultation_leads', ['id' => $lead->id, 'status' => 'CONTACTED']);
        $this->actingAs($student)->get('/my-requests')->assertOk()->assertSee('CONTACTED');
    }

    public function test_agency_cannot_update_another_agency_lead(): void
    {
        $student = $this->user('STUDENT', 'tenant-client@example.com');
        $owner = $this->user('AGENCY', 'tenant-owner@example.com');
        $otherOwner = $this->user('AGENCY', 'other-owner@example.com');
        $agency = $this->agencyFor($owner);
        $lead = ConsultationLead::create([
            'client_user_id' => $student->id,
            'agency_id' => $agency->id,
            'client_type' => 'STUDENT',
            'status' => 'NEW',
        ]);

        $this->actingAs($otherOwner)
            ->post('/agency/leads/'.$lead->id.'/status', ['status' => 'VIEWED'])
            ->assertForbidden();
    }

    public function test_agency_portal_pages_load_and_profile_documents_are_private(): void
    {
        Storage::fake('local');
        $owner = $this->user('AGENCY', 'portal-owner@example.com');
        $agency = $this->agencyFor($owner);

        $this->actingAs($owner)->get('/agency/dashboard')->assertOk();
        $this->actingAs($owner)->get('/agency/profile')->assertOk();
        $this->actingAs($owner)->get('/agency/leads')->assertOk();
        $this->actingAs($owner)->get('/agency/reviews')->assertOk();

        $this->actingAs($owner)
            ->post('/agency/profile', [
                'agency_name' => 'Test Agency',
                'office_address' => 'Dhaka',
                'maps_link' => 'https://maps.google.com',
                'whatsapp_no' => '8801700000000',
                'phone' => '8801700000000',
                'services' => ['Study Abroad'],
                'target_countries' => ['UK'],
                'bmet_rl_no' => 'RL-123',
                'trade_license_doc' => UploadedFile::fake()->create('license.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect();

        $agency->refresh();
        $this->assertNotNull($agency->trade_license_doc);
        Storage::disk('local')->assertExists($agency->trade_license_doc);

        $admin = $this->user('ADMIN', 'portal-admin@example.com');
        $this->actingAs($admin)
            ->get('/admin/documents/agency/'.$agency->id.'?field=trade_license_doc')
            ->assertOk();
        $this->actingAs($owner)
            ->get('/admin/documents/agency/'.$agency->id.'?field=trade_license_doc')
            ->assertForbidden();
    }

    public function test_review_and_scam_evidence_are_moderated_as_private_documents(): void
    {
        Storage::fake('local');
        $student = $this->user('STUDENT', 'evidence-client@example.com');
        $owner = $this->user('AGENCY', 'evidence-owner@example.com');
        $agency = $this->agencyFor($owner);

        $this->actingAs($student)
            ->post('/agency/'.$agency->id.'/review', [
                'rating' => 5,
                'review_text' => 'Excellent documented process.',
                'proof_doc' => UploadedFile::fake()->create('proof.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect();

        $review = Review::firstOrFail();
        Storage::disk('local')->assertExists($review->proof_doc);

        $this->actingAs($student)
            ->post('/agency/'.$agency->id.'/report', [
                'reason' => 'Requested payment outside the platform.',
                'evidence_doc' => UploadedFile::fake()->create('evidence.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect();

        $report = ScamReport::firstOrFail();
        Storage::disk('local')->assertExists($report->evidence_doc);

        $admin = $this->user('ADMIN', 'evidence-admin@example.com');
        $this->actingAs($admin)->get('/admin/reviews')->assertOk()->assertSee('Excellent documented process.');
        $this->actingAs($admin)->get('/admin/reports')->assertOk()->assertSee('Requested payment outside');
        $this->actingAs($admin)->get('/admin/documents/review/'.$review->id)->assertOk();
        $this->actingAs($admin)->get('/admin/documents/report/'.$report->id)->assertOk();
    }

    public function test_admin_pages_load_and_role_is_enforced(): void
    {
        $admin = $this->user('ADMIN', 'role-admin@example.com');
        $student = $this->user('STUDENT', 'role-student@example.com');

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/admin/verifications')->assertOk();
        $this->actingAs($admin)->get('/admin/reviews')->assertOk();
        $this->actingAs($admin)->get('/admin/reports')->assertOk();

        $this->actingAs($student)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($student)->get('/agency/dashboard')->assertForbidden();
    }

    public function test_saved_agency_toggle_and_trust_moderation_actions(): void
    {
        $student = $this->user('STUDENT', 'saved-client@example.com');
        $owner = $this->user('AGENCY', 'saved-owner@example.com');
        $agency = $this->agencyFor($owner);

        $this->actingAs($student)
            ->post('/agency/'.$agency->id.'/save')
            ->assertRedirect();
        $this->assertDatabaseHas('saved_agencies', ['user_id' => $student->id, 'agency_id' => $agency->id]);
        $this->actingAs($student)->get('/saved')->assertOk()->assertSee('Test Agency');

        $review = Review::create([
            'client_user_id' => $student->id,
            'agency_id' => $agency->id,
            'rating' => 5,
            'review_text' => 'Excellent service.',
            'status' => 'PENDING',
        ]);
        $admin = $this->user('ADMIN', 'trust-admin@example.com');
        $this->actingAs($admin)
            ->post('/admin/reviews/'.$review->id.'/approve')
            ->assertRedirect();
        $this->assertDatabaseHas('reviews', ['id' => $review->id, 'status' => 'APPROVED']);
        $agency->refresh();
        $this->assertGreaterThan(70, $agency->trust_score);
    }

    public function test_admin_can_update_platform_settings(): void
    {
        $admin = $this->user('ADMIN', 'settings-admin@example.com');

        $this->actingAs($admin)
            ->get('/admin/settings')
            ->assertOk()
            ->assertSee('Website settings');

        $this->actingAs($admin)
            ->post('/admin/settings', [
                'site_name' => 'AgencyTrust International',
                'footer_description' => 'A safer way to find verified overseas agencies.',
                'support_email' => 'support@example.com',
                'support_phone' => '+880 1700-999999',
                'address' => 'Banani, Dhaka',
                'facebook_url' => 'https://facebook.com/agencytrust',
                'instagram_url' => '',
                'linkedin_url' => '',
                'youtube_url' => '',
                'whatsapp_url' => '',
                'copyright_text' => 'AgencyTrust International. All rights reserved.',
                'privacy_title' => 'Privacy Policy',
                'privacy_content' => 'We protect private agency and user documents.',
                'terms_title' => 'Terms of Service',
                'terms_content' => 'Use the platform lawfully and provide accurate information.',
                'scam_title' => 'Scam Reporting',
                'scam_content' => 'Submit suspicious activity and private evidence.',
                'enable_public_reviews' => '1',
                'enable_scam_reports' => '1',
                'show_directory_stats' => '1',
            ])
            ->assertRedirect();

        $this->assertSame('AgencyTrust International', SiteSetting::value('site_name'));
        $this->assertSame('support@example.com', SiteSetting::value('support_email'));
        $this->get('/')->assertOk()->assertSee('AgencyTrust International');
    }

    public function test_footers_link_to_editable_policy_pages(): void
    {
        $this->get('/privacy-policy')->assertOk()->assertSee('Privacy Policy');
        $this->get('/terms-of-service')->assertOk()->assertSee('Terms of Service');
        $this->get('/scam-reporting')->assertOk()->assertSee('Scam Reporting');
        $this->get('/')->assertSee('privacy-policy')->assertSee('terms-of-service')->assertSee('scam-reporting');
    }
}
