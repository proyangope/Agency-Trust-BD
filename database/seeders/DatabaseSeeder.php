<?php

namespace Database\Seeders;

use App\Enums\AgencyStatus;
use App\Enums\LeadStatus;
use App\Enums\ReviewStatus;
use App\Enums\ScamReportStatus;
use App\Enums\UserRole;
use App\Models\Agency;
use App\Models\ConsultationLead;
use App\Models\Review;
use App\Models\ScamReport;
use App\Models\StudentProfile;
use App\Models\User;
use App\Models\WorkerProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            // 1. Seed Private Admin Account (No public Admin sign-up allowed)
            $admin = User::create([
                'full_name' => 'Platform Chief Admin',
                'email' => 'admin@agencytrust.bd',
                'email_verified_at' => now(),
                'password_hash' => Hash::make('Admin@12345'),
                'phone' => '+8801758123600',
                'role' => UserRole::ADMIN,
            ]);

            // 2. Seed Demo Student Accounts & Profiles
            $studentOne = User::create([
                'full_name' => 'Ahmed Nafis',
                'email' => 'student@agencytrust.bd',
                'email_verified_at' => now(),
                'password_hash' => Hash::make('Password@123'),
                'phone' => '+8801711223344',
                'role' => UserRole::STUDENT,
            ]);

            $studentOneProfile = StudentProfile::create([
                'user_id' => $studentOne->user_id,
                'target_country' => 'UK',
                'expected_intake' => 'Fall 2026',
                'budget' => 2800000,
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
                'current_city' => 'Dhanmondi, Dhaka',
                'additional_notes' => 'Looking for MSc in AI or Software Engineering in London or Manchester.',
            ]);

            $studentTwo = User::create([
                'full_name' => 'Nusrat Jahan Mim',
                'email' => 'nusrat.student@agencytrust.bd',
                'email_verified_at' => now(),
                'password_hash' => Hash::make('Password@123'),
                'phone' => '+8801812334455',
                'role' => UserRole::STUDENT,
            ]);

            $studentTwoProfile = StudentProfile::create([
                'user_id' => $studentTwo->user_id,
                'target_country' => 'Canada',
                'expected_intake' => 'Fall 2026',
                'budget' => 3500000,
                'intended_major' => 'BBA',
                'funding_interest' => 'Self-Funded',
                'latest_degree' => 'HSC',
                'institution_name' => 'Viqarunnisa Noon School & College',
                'ssc_gpa' => 5.00,
                'hsc_gpa' => 5.00,
                'cgpa' => null,
                'graduation_year' => 2025,
                'english_test_type' => 'IELTS',
                'ielts_score' => 6.5,
                'moi_status' => 'Not Applicable',
                'study_gap' => 'No Gap',
                'current_occupation' => 'Student',
                'passport_status' => 'Have Passport',
                'current_city' => 'Uttara, Dhaka',
                'additional_notes' => 'Interested in co-op undergraduate programs.',
            ]);

            // 3. Seed Demo Worker Accounts & Profiles
            $workerOne = User::create([
                'full_name' => 'Tanvir Hossain',
                'email' => 'worker@agencytrust.bd',
                'email_verified_at' => now(),
                'password_hash' => Hash::make('Password@123'),
                'phone' => '+8801911445566',
                'role' => UserRole::WORKER,
            ]);

            $workerOneProfile = WorkerProfile::create([
                'user_id' => $workerOne->user_id,
                'preferred_country' => 'Saudi Arabia',
                'job_skill' => 'Electrician',
                'experience' => '3+ Years',
                'passport_status' => 'Ready',
            ]);

            $workerTwo = User::create([
                'full_name' => 'Kamrul Islam',
                'email' => 'kamrul.worker@agencytrust.bd',
                'email_verified_at' => now(),
                'password_hash' => Hash::make('Password@123'),
                'phone' => '+8801611778899',
                'role' => UserRole::WORKER,
            ]);

            $workerTwoProfile = WorkerProfile::create([
                'user_id' => $workerTwo->user_id,
                'preferred_country' => 'Romania',
                'job_skill' => 'Construction',
                'experience' => '1–2 Years',
                'passport_status' => 'Ready',
            ]);

            // 4. Seed Agencies (Approved, Pending, Suspended)
            $horizonUser = User::create([
                'full_name' => 'Farhan Sadik (Horizon Edu)',
                'email' => 'horizon@agencytrust.bd',
                'email_verified_at' => now(),
                'password_hash' => Hash::make('Password@123'),
                'phone' => '+8801711001122',
                'role' => UserRole::AGENCY,
            ]);

            $horizonAgency = Agency::create([
                'user_id' => $horizonUser->user_id,
                'agency_name' => 'Horizon Global Education BD',
                'city' => 'Dhaka',
                'office_address' => 'Level 7, House 42, Road 11, Banani, Dhaka 1213',
                'google_maps_url' => 'https://maps.google.com/?q=Banani,Dhaka,Bangladesh',
                'whatsapp_no' => '+8801711001122',
                'phone_no' => '+8801711001122',
                'description' => 'MoCAT-registered and Trade License verified education consultancy specializing in UK, Canada, USA, and Australia university admissions with zero hidden file-opening fees.',
                'services' => ['Study Abroad', 'Tourist Visa'],
                'target_countries' => ['UK', 'Canada', 'USA', 'Australia'],
                'trade_license_doc' => 'private/agency-docs/horizon-trade-license.pdf',
                'owner_nid_doc' => 'private/agency-docs/horizon-owner-nid.pdf',
                'office_photo_doc' => 'private/agency-docs/horizon-office-photo.jpg',
                'mocat_atab_no' => 'ATAB-4419',
                'mocat_atab_doc' => 'private/agency-docs/horizon-atab.pdf',
                'status' => AgencyStatus::APPROVED,
                'base_docs_verified' => true,
                'regulatory_verified' => true,
                'penalty_deduction' => 0,
                'trust_score' => 88,
                'verified_at' => now()->subDays(30),
                'verified_by' => $admin->user_id,
            ]);

            $alBarakaUser = User::create([
                'full_name' => 'Mizanur Rahman (Al-Baraka)',
                'email' => 'albaraka@agencytrust.bd',
                'email_verified_at' => now(),
                'password_hash' => Hash::make('Password@123'),
                'phone' => '+8801819002233',
                'role' => UserRole::AGENCY,
            ]);

            $alBarakaAgency = Agency::create([
                'user_id' => $alBarakaUser->user_id,
                'agency_name' => 'Al-Baraka Overseas Recruiting',
                'city' => 'Dhaka',
                'office_address' => 'Suite 402, Purana Paltan Line, Kakrail, Dhaka 1000',
                'google_maps_url' => 'https://maps.google.com/?q=Kakrail,Dhaka,Bangladesh',
                'whatsapp_no' => '+8801819002233',
                'phone_no' => '+8801819002233',
                'description' => 'BMET-licensed manpower recruiting agency (RL-1482) connecting skilled Bangladeshi drivers, electricians, and hospitality workers with verified Gulf and European employers.',
                'services' => ['Work Permit', 'Tourist Visa'],
                'target_countries' => ['Saudi Arabia', 'UAE', 'Qatar', 'Romania', 'Maldives'],
                'trade_license_doc' => 'private/agency-docs/albaraka-trade-license.pdf',
                'owner_nid_doc' => 'private/agency-docs/albaraka-owner-nid.pdf',
                'office_photo_doc' => 'private/agency-docs/albaraka-office-photo.jpg',
                'bmet_rl_no' => 'RL-1482',
                'bmet_rl_doc' => 'private/agency-docs/albaraka-bmet-rl.pdf',
                'status' => AgencyStatus::APPROVED,
                'base_docs_verified' => true,
                'regulatory_verified' => true,
                'penalty_deduction' => 0,
                'trust_score' => 84,
                'verified_at' => now()->subDays(45),
                'verified_by' => $admin->user_id,
            ]);

            $sylhetBridgeUser = User::create([
                'full_name' => 'Tariqul Chowdhury (Bridge)',
                'email' => 'bridge@agencytrust.bd',
                'email_verified_at' => now(),
                'password_hash' => Hash::make('Password@123'),
                'phone' => '+8801715889900',
                'role' => UserRole::AGENCY,
            ]);

            $sylhetBridgeAgency = Agency::create([
                'user_id' => $sylhetBridgeUser->user_id,
                'agency_name' => 'Sylhet Global Pathways',
                'city' => 'Sylhet',
                'office_address' => '3rd Floor, Zindabazar Commercial Complex, Sylhet 3100',
                'google_maps_url' => 'https://maps.google.com/?q=Zindabazar,Sylhet,Bangladesh',
                'whatsapp_no' => '+8801715889900',
                'phone_no' => '+8801715889900',
                'description' => 'Trusted student placement and European work-permit facilitation center serving Sylhet and Chattogram applicants.',
                'services' => ['Study Abroad', 'Work Permit'],
                'target_countries' => ['UK', 'Canada', 'Germany', 'Romania', 'UAE'],
                'trade_license_doc' => 'private/agency-docs/sylhet-trade-license.pdf',
                'owner_nid_doc' => 'private/agency-docs/sylhet-owner-nid.pdf',
                'office_photo_doc' => 'private/agency-docs/sylhet-office-photo.jpg',
                'bmet_rl_no' => 'RL-2104',
                'bmet_rl_doc' => 'private/agency-docs/sylhet-bmet-rl.pdf',
                'status' => AgencyStatus::APPROVED,
                'base_docs_verified' => true,
                'regulatory_verified' => true,
                'penalty_deduction' => 0,
                'trust_score' => 75,
                'verified_at' => now()->subDays(18),
                'verified_by' => $admin->user_id,
            ]);

            // Pending Agency waiting in Admin Verification Queue
            $pendingUser = User::create([
                'full_name' => 'Shakib Al Hasan (Apex)',
                'email' => 'pending.agency@agencytrust.bd',
                'email_verified_at' => now(),
                'password_hash' => Hash::make('Password@123'),
                'phone' => '+8801919334455',
                'role' => UserRole::AGENCY,
            ]);

            $pendingAgency = Agency::create([
                'user_id' => $pendingUser->user_id,
                'agency_name' => 'Apex Career & Study Hub',
                'city' => 'Chattogram',
                'office_address' => '2nd Floor, GEC Circle Plaza, Chattogram 4000',
                'google_maps_url' => 'https://maps.google.com/?q=GEC+Circle,Chattogram,Bangladesh',
                'whatsapp_no' => '+8801919334455',
                'phone_no' => '+8801919334455',
                'description' => 'Newly registered overseas consultancy awaiting Admin license verification.',
                'services' => ['Study Abroad', 'Work Permit'],
                'target_countries' => ['Australia', 'Malaysia', 'UAE'],
                'trade_license_doc' => 'private/agency-docs/apex-trade-license.pdf',
                'owner_nid_doc' => 'private/agency-docs/apex-owner-nid.pdf',
                'office_photo_doc' => 'private/agency-docs/apex-office-photo.jpg',
                'bmet_rl_no' => 'RL-2499',
                'bmet_rl_doc' => 'private/agency-docs/apex-bmet-rl.pdf',
                'status' => AgencyStatus::PENDING,
                'base_docs_verified' => false,
                'regulatory_verified' => false,
                'trust_score' => 0,
            ]);

            // Suspended Agency (for Admin / Scam demo)
            $suspendedUser = User::create([
                'full_name' => 'Rafiqul Islam (QuickFly)',
                'email' => 'suspended.agency@agencytrust.bd',
                'email_verified_at' => now(),
                'password_hash' => Hash::make('Password@123'),
                'phone' => '+8801511223344',
                'role' => UserRole::AGENCY,
            ]);

            $suspendedAgency = Agency::create([
                'user_id' => $suspendedUser->user_id,
                'agency_name' => 'QuickFly Express Migration',
                'city' => 'Dhaka',
                'office_address' => 'Motijheel Commercial Area, Dhaka 1000',
                'whatsapp_no' => '+8801511223344',
                'services' => ['Work Permit'],
                'target_countries' => ['Saudi Arabia', 'Maldives'],
                'trade_license_doc' => 'private/agency-docs/quickfly-trade.pdf',
                'owner_nid_doc' => 'private/agency-docs/quickfly-nid.pdf',
                'office_photo_doc' => 'private/agency-docs/quickfly-office.jpg',
                'status' => AgencyStatus::SUSPENDED,
                'rejection_reason' => 'Suspended due to verified complaint regarding unauthorized upfront fee demand.',
                'base_docs_verified' => true,
                'regulatory_verified' => false,
                'penalty_deduction' => 20,
                'trust_score' => 30,
            ]);

            // 5. Seed Consultation Leads (Two-way sync ready)
            ConsultationLead::create([
                'client_user_id' => $studentOne->user_id,
                'agency_id' => $horizonAgency->agency_id,
                'client_type' => UserRole::STUDENT,
                'status' => LeadStatus::CONTACTED,
                'profile_snapshot' => $studentOneProfile->load('user')->toLeadSnapshot(),
                'viewed_at' => now()->subDays(4),
                'contacted_at' => now()->subDays(3),
            ]);

            ConsultationLead::create([
                'client_user_id' => $studentTwo->user_id,
                'agency_id' => $horizonAgency->agency_id,
                'client_type' => UserRole::STUDENT,
                'status' => LeadStatus::VIEWED,
                'profile_snapshot' => $studentTwoProfile->load('user')->toLeadSnapshot(),
                'viewed_at' => now()->subDay(),
            ]);

            ConsultationLead::create([
                'client_user_id' => $workerOne->user_id,
                'agency_id' => $alBarakaAgency->agency_id,
                'client_type' => UserRole::WORKER,
                'status' => LeadStatus::CONTACTED,
                'profile_snapshot' => $workerOneProfile->load('user')->toLeadSnapshot(),
                'viewed_at' => now()->subDays(5),
                'contacted_at' => now()->subDays(4),
            ]);

            ConsultationLead::create([
                'client_user_id' => $workerTwo->user_id,
                'agency_id' => $alBarakaAgency->agency_id,
                'client_type' => UserRole::WORKER,
                'status' => LeadStatus::NEW,
                'profile_snapshot' => $workerTwoProfile->load('user')->toLeadSnapshot(),
            ]);

            ConsultationLead::create([
                'client_user_id' => $studentOne->user_id,
                'agency_id' => $sylhetBridgeAgency->agency_id,
                'client_type' => UserRole::STUDENT,
                'status' => LeadStatus::NEW,
                'profile_snapshot' => $studentOneProfile->load('user')->toLeadSnapshot(),
            ]);

            // 6. Seed Evidence-Verified Reviews (Approved + Pending)
            Review::create([
                'client_user_id' => $studentOne->user_id,
                'agency_id' => $horizonAgency->agency_id,
                'country' => 'UK',
                'rating' => 5,
                'review_text' => 'Transparent guidance from offer letter to UK CAS issuance. No hidden charges—everything matched the official university invoice.',
                'proof_doc' => 'private/review-proofs/horizon-uk-cas-letter.pdf',
                'status' => ReviewStatus::APPROVED,
                'admin_note' => 'Verified official UK university offer letter and CAS payment receipt.',
                'agency_reply' => 'Thank you Ahmed! Wishing you great success with your MSc in the UK.',
                'replied_at' => now()->subDays(9),
                'moderated_at' => now()->subDays(10),
                'moderated_by' => $admin->user_id,
            ]);

            Review::create([
                'client_user_id' => $studentTwo->user_id,
                'agency_id' => $horizonAgency->agency_id,
                'country' => 'Canada',
                'rating' => 5,
                'review_text' => 'Helpful counselors in Banani office. They clearly explained Canadian GIC and tuition requirements before I signed anything.',
                'proof_doc' => 'private/review-proofs/horizon-canada-receipt.pdf',
                'status' => ReviewStatus::APPROVED,
                'admin_note' => 'Official consultancy receipt verified.',
                'moderated_at' => now()->subDays(6),
                'moderated_by' => $admin->user_id,
            ]);

            Review::create([
                'client_user_id' => $workerOne->user_id,
                'agency_id' => $alBarakaAgency->agency_id,
                'country' => 'Saudi Arabia',
                'rating' => 5,
                'review_text' => 'Received genuine BMET smart card and Saudi electrician employment visa within the promised timeline. Completely honest dealing.',
                'proof_doc' => 'private/review-proofs/albaraka-bmet-visa.pdf',
                'status' => ReviewStatus::APPROVED,
                'admin_note' => 'Verified BMET clearance copy and visa stamp.',
                'agency_reply' => 'Alhamdulillah, thank you Tanvir bhai for trusting Al-Baraka Overseas.',
                'replied_at' => now()->subDays(11),
                'moderated_at' => now()->subDays(12),
                'moderated_by' => $admin->user_id,
            ]);

            // Pending Review in Admin Moderation Queue
            Review::create([
                'client_user_id' => $workerTwo->user_id,
                'agency_id' => $sylhetBridgeAgency->agency_id,
                'country' => 'Romania',
                'rating' => 4,
                'review_text' => 'Good communication regarding Romania work permit documentation steps.',
                'proof_doc' => 'private/review-proofs/sylhet-romania-letter.pdf',
                'status' => ReviewStatus::PENDING,
            ]);

            // 7. Seed Scam Reports (One pending, one resolved)
            ScamReport::create([
                'reporter_user_id' => $workerTwo->user_id,
                'agency_id' => $suspendedAgency->agency_id,
                'reason' => 'Demanded extra BDT 150,000 in cash without providing an official receipt or BMET smart card verification.',
                'evidence_doc' => 'private/scam-evidence/quickfly-whatsapp-receipt.jpg',
                'status' => ScamReportStatus::ACTION_TAKEN,
                'admin_action' => 'SUSPEND',
                'admin_note' => 'Evidence confirmed unauthorized cash demand; agency suspended and -20% penalty applied.',
                'resolved_at' => now()->subDays(7),
                'resolved_by' => $admin->user_id,
            ]);

            ScamReport::create([
                'reporter_user_id' => $studentTwo->user_id,
                'agency_id' => $sylhetBridgeAgency->agency_id,
                'reason' => 'Delayed refund inquiry after university intake deferral.',
                'evidence_doc' => 'private/scam-evidence/refund-inquiry.pdf',
                'status' => ScamReportStatus::PENDING,
            ]);

            // 8. Seed Bookmarked Agencies
            $studentOne->savedAgencies()->sync([$horizonAgency->agency_id, $sylhetBridgeAgency->agency_id]);
            $workerOne->savedAgencies()->sync([$alBarakaAgency->agency_id]);

            // 9. Seed Initial Agency Notifications (Notification Log)
            DB::table('notifications')->insert([
                [
                    'id' => (string) Str::uuid(),
                    'type' => 'App\\Notifications\\NewConsultationLeadNotification',
                    'notifiable_type' => User::class,
                    'notifiable_id' => $horizonUser->user_id,
                    'data' => json_encode([
                        'title' => 'New Student Assessment Request',
                        'message' => 'Ahmed Nafis requested a consultation for UK (Computer Science).',
                        'lead_status' => 'CONTACTED',
                    ], JSON_THROW_ON_ERROR),
                    'read_at' => now()->subDays(3),
                    'created_at' => now()->subDays(4),
                    'updated_at' => now()->subDays(3),
                ],
                [
                    'id' => (string) Str::uuid(),
                    'type' => 'App\\Notifications\\NewConsultationLeadNotification',
                    'notifiable_type' => User::class,
                    'notifiable_id' => $alBarakaUser->user_id,
                    'data' => json_encode([
                        'title' => 'New Worker Consultation Request',
                        'message' => 'Kamrul Islam (Construction) requested a consultation for Romania.',
                        'lead_status' => 'NEW',
                    ], JSON_THROW_ON_ERROR),
                    'read_at' => null,
                    'created_at' => now()->subHours(5),
                    'updated_at' => now()->subHours(5),
                ],
            ]);

            // 10. Recalculate Seeded Trust Scores via Official Formula
            foreach ([$horizonAgency, $alBarakaAgency, $sylhetBridgeAgency] as $agency) {
                $base = $agency->base_docs_verified ? 50 : 0;
                $reg = $agency->regulatory_verified ? 20 : 0;
                $positiveReviews = Review::where('agency_id', $agency->agency_id)
                    ->where('status', ReviewStatus::APPROVED)
                    ->where('rating', '>=', 4)
                    ->count();
                $reviewPoints = min(20, $positiveReviews * 5);
                $totalLeads = ConsultationLead::where('agency_id', $agency->agency_id)->count();
                $contactedLeads = ConsultationLead::where('agency_id', $agency->agency_id)
                    ->where('status', LeadStatus::CONTACTED)
                    ->count();
                $responsePoints = $totalLeads > 0 ? (int) round(($contactedLeads / $totalLeads) * 10) : 0;

                $score = max(0, min(100, $base + $reg + $reviewPoints + $responsePoints - $agency->penalty_deduction));
                $agency->update(['trust_score' => $score]);
            }
        });
    }
}
