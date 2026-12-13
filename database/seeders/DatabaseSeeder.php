<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\ConsultationLead;
use App\Models\Review;
use App\Models\ScamReport;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        SiteSetting::setValues([
            'site_name' => 'AgencyTrust BD',
            'footer_description' => 'A document-verified directory and consultation network for Bangladeshi students and migrant workers.',
            'support_email' => 'hello@agencytrustbd.com',
            'support_phone' => '+880 1700-000000',
            'address' => 'Dhanmondi, Dhaka, Bangladesh',
            'facebook_url' => 'https://facebook.com',
            'instagram_url' => 'https://instagram.com',
            'linkedin_url' => 'https://linkedin.com',
            'youtube_url' => 'https://youtube.com',
            'whatsapp_url' => 'https://wa.me/8801700000000',
            'copyright_text' => 'AgencyTrust BD. All rights reserved.',
            'enable_public_reviews' => true,
            'enable_scam_reports' => true,
            'show_directory_stats' => true,
            'privacy_title' => 'Privacy Policy',
            'privacy_content' => "AgencyTrust BD collects only the account and profile information needed to connect users with agencies.\n\nPublic agency profiles may display business information and approved reviews. Student and worker profile details are shared only with agencies after a consultation request.\n\nAgency verification files, client proof documents and scam evidence are stored in private storage and may be accessed only by authenticated platform administrators.\n\nWe do not sell personal information. Account holders may request profile correction or account removal through our support channels.",
            'terms_title' => 'Terms of Service',
            'terms_content' => "By using AgencyTrust BD, you agree to provide accurate profile information and use the platform for lawful study or overseas employment purposes.\n\nAgency verification is based on submitted evidence and may change when new information is identified. Trust scores are informational platform indicators and do not guarantee an agency's future conduct.\n\nThe MVP does not process payments or commissions. Users must independently verify contracts, fees and employment terms before making commitments.\n\nMisleading reviews, fraudulent documents, harassment and misuse of consultation leads may result in moderation or account removal.",
            'scam_title' => 'Scam Reporting',
            'scam_content' => "Report an agency if you experience demands for unexplained advance payments, fake job or visa documents, identity misuse, threatening behaviour or misleading representations.\n\nUse the agency profile Report Scam form to provide a clear description and any available evidence. Evidence is private and is shown only to authorized administrators.\n\nThe admin team may deduct trust points, suspend an agency or blacklist it from search results. Reports do not publish a public accusation unless the platform completes a moderation decision.\n\nIf you are in immediate danger or facing financial loss, contact your local police or relevant consumer and labour authorities.",
        ]);
        User::updateOrCreate(['email' => 'admin@agencytrustbd.com'], [
            'name' => 'AgencyTrust Admin',
            'phone' => '01700000000',
            'role' => 'ADMIN',
            'password' => Hash::make('Admin@123'),
        ]);

        $agencies = [
            ['Global Pathway BD', 'APPROVED', ['UK', 'Canada', 'Australia'], ['Study Abroad'], 82, 'Banani, Dhaka'],
            ['Bright Horizon Education', 'APPROVED', ['UK', 'USA', 'Canada'], ['Study Abroad', 'Tourist Visa'], 86, 'Mirpur, Dhaka'],
            ['Gulf Career Connect', 'APPROVED', ['Saudi Arabia', 'UAE', 'Qatar'], ['Work Permit'], 84, 'Motijheel, Dhaka'],
            ['Future Minds International', 'APPROVED', ['Australia', 'Canada'], ['Study Abroad'], 88, 'Uttara, Dhaka'],
            ['EuroWork BD', 'APPROVED', ['Romania', 'Maldives'], ['Work Permit', 'Tourist Visa'], 79, 'Chattogram'],
            ['Student Bridge BD', 'APPROVED', ['USA', 'UK'], ['Study Abroad', 'Tourist Visa'], 91, 'Sylhet'],
            ['Nexa Overseas', 'PENDING', ['Romania', 'Germany', 'Poland'], ['Work Permit'], 50, 'Dhanmondi, Dhaka'],
            ['Scholar Gate', 'PENDING', ['USA', 'UK', 'Ireland'], ['Study Abroad'], 50, 'Gulshan, Dhaka'],
            ['Skyline Migration', 'SUSPENDED', ['UAE', 'Saudi Arabia'], ['Work Permit', 'Tourist Visa'], 38, 'Khilgaon, Dhaka'],
            ['Vision Abroad Care', 'SUSPENDED', ['Canada', 'Australia'], ['Study Abroad'], 42, 'Mohakhali, Dhaka'],
            ['Prime Route BD', 'REJECTED', ['Qatar', 'Maldives'], ['Work Permit'], 20, 'Narayanganj'],
            ['Fairway Education', 'REJECTED', ['UK', 'USA'], ['Study Abroad'], 25, 'Jatrabari, Dhaka'],
            ['Blue Ocean Jobs', 'BLACKLISTED', ['Saudi Arabia', 'Bahrain'], ['Work Permit'], 0, 'Old Dhaka'],
        ];
        foreach ($agencies as $index => $item) {
            $agencyUser = User::updateOrCreate(['email' => 'agency'.($index + 1).'@agencytrustbd.com'], [
                'name' => $item[0],
                'phone' => '018000000'.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                'role' => 'AGENCY',
                'password' => Hash::make('Agency@123'),
            ]);
            Agency::updateOrCreate(['slug' => Str::slug($item[0])], [
                'user_id' => $agencyUser->id,
                'agency_name' => $item[0],
                'office_address' => 'Level '.($index + 2).', '.$item[5].', Bangladesh',
                'maps_link' => 'https://maps.google.com/?q='.urlencode($item[5]),
                'whatsapp_no' => '8801700000'.str_pad((string) ($index + 10), 3, '0', STR_PAD_LEFT),
                'phone' => '+880 2 5500 '.str_pad((string) ($index + 100), 4, '0', STR_PAD_LEFT),
                'services' => $item[3],
                'target_countries' => $item[2],
                'bmet_rl_no' => in_array($item[3][0], ['Work Permit']) ? 'RL-'.(1200 + $index) : null,
                'status' => $item[1],
                'trust_score' => $item[4],
                'average_rating' => $item[1] === 'APPROVED' ? 4.2 + (($index % 4) * 0.2) : 0,
            ]);
        }

        $student = User::updateOrCreate(['email' => 'student@agencytrustbd.com'], [
            'name' => 'Nafisa Rahman',
            'phone' => '01711111111',
            'role' => 'STUDENT',
            'password' => Hash::make('Student@123'),
        ]);
        $student->studentProfile()->updateOrCreate([], [
            'target_country' => 'UK',
            'expected_intake' => 'Fall 2026',
            'budget' => 2500000,
            'intended_major' => 'CSE',
            'latest_degree' => 'HSC',
            'ssc_gpa' => 5,
            'hsc_gpa' => 4.83,
            'test_type' => 'IELTS',
            'ielts_score' => 7,
            'study_gap' => 'No Gap',
            'passport_status' => 'Have Passport',
            'current_city' => 'Dhaka',
        ]);

        $worker = User::updateOrCreate(['email' => 'worker@agencytrustbd.com'], [
            'name' => 'Rahim Uddin',
            'phone' => '01722222222',
            'role' => 'WORKER',
            'password' => Hash::make('Worker@123'),
        ]);
        $worker->workerProfile()->updateOrCreate([], [
            'preferred_country' => 'Saudi Arabia',
            'job_skill' => 'Electrician',
            'experience' => '3+ Years',
            'passport_status' => 'Ready',
        ]);

        $agency = Agency::first();
        if ($agency) {
            Review::updateOrCreate(
                ['client_user_id' => $student->id, 'agency_id' => $agency->id],
                ['rating' => 5, 'review_text' => 'Professional support and clear document guidance from start to finish.', 'status' => 'APPROVED']
            );
        }

        $approvedAgencies = Agency::where('status', 'APPROVED')->get();
        $reviewSamples = [
            [5, 'The agency explained every document requirement clearly and responded quickly.', 'APPROVED'],
            [4, 'Good counselling experience. The visa timeline was shared before payment.', 'APPROVED'],
            [3, 'Service was helpful, but the final appointment took longer than expected.', 'PENDING'],
            [5, 'Verified staff, transparent process and excellent follow-up.', 'APPROVED'],
        ];
        foreach ($approvedAgencies as $index => $approvedAgency) {
            $sample = $reviewSamples[$index % count($reviewSamples)];
            Review::updateOrCreate(
                ['client_user_id' => $student->id, 'agency_id' => $approvedAgency->id],
                [
                    'rating' => $sample[0],
                    'review_text' => $sample[1],
                    'status' => $sample[2],
                    'agency_reply' => $index % 2 === 0 ? 'Thank you for trusting our team. We will continue to provide clear, ethical guidance.' : null,
                ]
            );

            ConsultationLead::updateOrCreate(
                [
                    'client_user_id' => $index % 2 === 0 ? $student->id : $worker->id,
                    'agency_id' => $approvedAgency->id,
                ],
                [
                    'client_type' => $index % 2 === 0 ? 'STUDENT' : 'WORKER',
                    'status' => ['NEW', 'VIEWED', 'CONTACTED'][$index % 3],
                ]
            );
        }

        $pending = Agency::where('status', 'PENDING')->get();
        foreach ($pending as $index => $pendingAgency) {
            ConsultationLead::updateOrCreate(
                ['client_user_id' => $worker->id, 'agency_id' => $pendingAgency->id],
                ['client_type' => 'WORKER', 'status' => $index === 0 ? 'NEW' : 'VIEWED']
            );
        }

        Review::updateOrCreate(
            ['client_user_id' => $worker->id, 'agency_id' => Agency::where('status', 'APPROVED')->skip(2)->first()->id],
            [
                'rating' => 2,
                'review_text' => 'I am waiting for evidence of the promised job offer and appointment letter.',
                'status' => 'PENDING',
            ]
        );

        $skyline = Agency::where('agency_name', 'Skyline Migration')->first();
        $blueOcean = Agency::where('agency_name', 'Blue Ocean Jobs')->first();
        if ($skyline) {
            ScamReport::updateOrCreate(
                ['reporter_user_id' => $worker->id, 'agency_id' => $skyline->id],
                [
                    'reason' => 'Agency requested an advance cash payment before providing any official offer letter.',
                    'status' => 'PENDING',
                ]
            );
        }
        if ($blueOcean) {
            ScamReport::updateOrCreate(
                ['reporter_user_id' => $student->id, 'agency_id' => $blueOcean->id],
                [
                    'reason' => 'Multiple unverified job claims and repeated requests for confidential payment details.',
                    'status' => 'PENDING',
                ]
            );
        }
    }
}
