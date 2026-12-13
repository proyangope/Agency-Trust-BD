<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Models\Review;
use App\Models\ScamReport;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    private function authorizeAdmin(): void
    {
        abort_unless(Auth::check() && Auth::user()->role === 'ADMIN', 403);
    }

    public function dashboard()
    {
        $this->authorizeAdmin();
        $stats = [
            'students' => User::where('role', 'STUDENT')->count(),
            'workers' => User::where('role', 'WORKER')->count(),
            'verified' => Agency::where('status', 'APPROVED')->count(),
            'pending' => Agency::where('status', 'PENDING')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function verifications()
    {
        $this->authorizeAdmin();
        $agencies = Agency::whereIn('status', ['PENDING', 'SUSPENDED', 'REJECTED'])->latest()->get();

        return view('admin.verifications', compact('agencies'));
    }

    public function approveAgency(Agency $agency)
    {
        $this->authorizeAdmin();
        $score = 50;
        if ($agency->bmet_rl_no || $agency->regulatory_doc) {
            $score += 20;
        }
        $agency->update(['status' => 'APPROVED', 'trust_score' => $score]);

        return back()->with('success', 'Agency approved and published.');
    }

    public function rejectAgency(Request $request, Agency $agency)
    {
        $this->authorizeAdmin();
        $request->validate(['reason' => 'nullable|string|max:1000']);
        $agency->update(['status' => 'REJECTED']);

        return back()->with('success', 'Agency application rejected.');
    }

    public function reviews()
    {
        $this->authorizeAdmin();
        $reviews = Review::with(['agency', 'client'])->latest()->get();

        return view('admin.reviews', compact('reviews'));
    }

    public function approveReview(Review $review)
    {
        $this->authorizeAdmin();
        $review->update(['status' => 'APPROVED']);
        $agency = $review->agency;
        $average = $agency->reviews()->where('status', 'APPROVED')->avg('rating') ?? 0;
        $agency->update([
            'average_rating' => $average,
            'trust_score' => min(100, $agency->trust_score + 20),
        ]);

        return back()->with('success', 'Review approved.');
    }

    public function rejectReview(Review $review)
    {
        $this->authorizeAdmin();
        $review->update(['status' => 'REJECTED']);

        return back()->with('success', 'Review rejected.');
    }

    public function reports()
    {
        $this->authorizeAdmin();
        $reports = ScamReport::with(['agency', 'reporter'])->latest()->get();

        return view('admin.reports', compact('reports'));
    }

    public function deductTrust(ScamReport $report)
    {
        $this->authorizeAdmin();
        $agency = $report->agency;
        $agency->update(['trust_score' => max(0, $agency->trust_score - 20)]);
        $report->update(['status' => 'RESOLVED']);

        return back()->with('success', 'Trust score deducted.');
    }

    public function suspendAgency(Agency $agency)
    {
        $this->authorizeAdmin();
        $agency->update(['status' => 'SUSPENDED', 'trust_score' => max(0, $agency->trust_score - 20)]);

        return back()->with('success', 'Agency suspended.');
    }

    public function blacklistAgency(Agency $agency)
    {
        $this->authorizeAdmin();
        $agency->update(['status' => 'BLACKLISTED', 'trust_score' => 0]);

        return back()->with('success', 'Agency blacklisted.');
    }

    public function document(string $type, int $id)
    {
        $this->authorizeAdmin();

        $allowed = [
            'agency' => Agency::class,
            'review' => Review::class,
            'report' => ScamReport::class,
        ];
        abort_unless(isset($allowed[$type]), 404);

        $record = $allowed[$type]::findOrFail($id);
        $field = match ($type) {
            'agency' => null,
            'review' => 'proof_doc',
            'report' => 'evidence_doc',
        };
        if ($type === 'agency') {
            $fieldName = request()->query('field');
            abort_unless(is_string($fieldName) && in_array($fieldName, [
                'trade_license_doc',
                'owner_nid_doc',
                'office_photo_doc',
                'regulatory_doc',
            ], true), 404);
            $path = $record->{$fieldName};
        } else {
            $path = $record->{$field};
        }
        abort_unless(is_string($path) && in_array($path, $this->agencyDocumentPaths($record), true), 404);

        abort_unless(Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->download($path);
    }

    public function settings()
    {
        $this->authorizeAdmin();
        $defaults = [
            'site_name' => 'AgencyTrust BD',
            'footer_description' => 'A document-verified directory and consultation network for Bangladeshi students and migrant workers.',
            'support_email' => 'hello@agencytrustbd.com',
            'support_phone' => '+880 1700-000000',
            'address' => 'Dhanmondi, Dhaka, Bangladesh',
            'facebook_url' => '',
            'instagram_url' => '',
            'linkedin_url' => '',
            'youtube_url' => '',
            'whatsapp_url' => '',
            'copyright_text' => 'AgencyTrust BD. All rights reserved.',
            'enable_public_reviews' => '1',
            'enable_scam_reports' => '1',
            'show_directory_stats' => '1',
            'privacy_title' => 'Privacy Policy',
            'privacy_content' => "AgencyTrust BD collects only the account and profile information needed to connect users with agencies.\n\nAgency verification files, client proof documents and scam evidence are stored privately and may be accessed only by authorized administrators.",
            'terms_title' => 'Terms of Service',
            'terms_content' => "By using AgencyTrust BD, you agree to provide accurate information and use the platform lawfully.\n\nVerification and trust scores are platform indicators and do not guarantee an agency's future conduct.",
            'scam_title' => 'Scam Reporting',
            'scam_content' => "Report unexplained payments, fake documents, identity misuse or misleading agency conduct using the private report form.\n\nEvidence is reviewed only by authorized administrators.",
        ];
        foreach ($defaults as $key => $default) {
            $defaults[$key] = SiteSetting::value($key, $default);
        }

        return view('admin.settings', ['settings' => $defaults]);
    }

    public function updateSettings(Request $request)
    {
        $this->authorizeAdmin();
        $data = $request->validate([
            'site_name' => 'required|string|max:100',
            'footer_description' => 'required|string|max:500',
            'support_email' => 'required|email|max:255',
            'support_phone' => 'required|string|max:50',
            'address' => 'required|string|max:255',
            'facebook_url' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'youtube_url' => 'nullable|url|max:255',
            'whatsapp_url' => 'nullable|url|max:255',
            'copyright_text' => 'required|string|max:255',
            'enable_public_reviews' => 'nullable',
            'enable_scam_reports' => 'nullable',
            'show_directory_stats' => 'nullable',
            'privacy_title' => 'required|string|max:150',
            'privacy_content' => 'required|string|max:10000',
            'terms_title' => 'required|string|max:150',
            'terms_content' => 'required|string|max:10000',
            'scam_title' => 'required|string|max:150',
            'scam_content' => 'required|string|max:10000',
        ]);
        $data['enable_public_reviews'] = $request->boolean('enable_public_reviews');
        $data['enable_scam_reports'] = $request->boolean('enable_scam_reports');
        $data['show_directory_stats'] = $request->boolean('show_directory_stats');
        SiteSetting::setValues($data);

        return back()->with('success', 'Platform settings updated.');
    }

    private function agencyDocumentPaths(Agency|Review|ScamReport $record): array
    {
        if ($record instanceof Agency) {
            return array_values(array_filter([
                $record->trade_license_doc,
                $record->owner_nid_doc,
                $record->office_photo_doc,
                $record->regulatory_doc,
            ]));
        }

        return [$record instanceof Review ? $record->proof_doc : $record->evidence_doc];
    }
}
