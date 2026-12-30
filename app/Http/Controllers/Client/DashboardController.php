<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Review;
use App\Support\AgencyOptions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if (! $user->isClient()) {
            abort(403, 'Access denied for your account role.');
        }

        $user->load(['studentProfile', 'workerProfile', 'touristProfile']);

        $completion = $user->activeProfileCompletion();

        $recentRequests = $user->consultationLeads()
            ->with(['agency:agency_id,agency_name,logo_path,city,trust_score,status,whatsapp_no,phone_no'])
            ->latest()
            ->limit(5)
            ->get();

        $savedAgencies = $user->savedAgencies()
            ->approved()
            ->withCount('approvedReviews')
            ->withAvg('approvedReviews', 'rating')
            ->limit(4)
            ->get();

        $myReviews = $user->reviews()
            ->with('agency:agency_id,agency_name,logo_path')
            ->latest()
            ->limit(5)
            ->get();

        $myReports = $user->scamReports()
            ->with('agency:agency_id,agency_name')
            ->latest()
            ->limit(5)
            ->get();

        $previewAgencies = $user->isStudent()
            ? Agency::query()
                ->approved()
                ->withCount('approvedReviews')
                ->withAvg('approvedReviews', 'rating')
                ->orderByDesc('trust_score')
                ->orderByDesc('approved_reviews_count')
                ->limit(6)
                ->get()
            : collect();

        $previewReviews = $user->isStudent()
            ? Review::query()
                ->visiblePublicly()
                ->whereHas('agency', fn ($q) => $q->approved())
                ->with([
                    'client:user_id,full_name,role,avatar_path',
                    'agency:agency_id,agency_name,city,status,logo_path,target_countries',
                ])
                ->latest('created_at')
                ->latest('review_id')
                ->limit(3)
                ->get()
            : collect();

        return view('client.dashboard', [
            'user' => $user,
            'completion' => $completion,
            'recentRequests' => $recentRequests,
            'savedAgencies' => $savedAgencies,
            'myReviews' => $myReviews,
            'myReports' => $myReports,
            'previewAgencies' => $previewAgencies,
            'previewReviews' => $previewReviews,
            'countries' => AgencyOptions::countries(),
            'services' => AgencyOptions::services(),
        ]);
    }
}
