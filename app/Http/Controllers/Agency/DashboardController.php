<?php

namespace App\Http\Controllers\Agency;

use App\Enums\LeadStatus;
use App\Http\Controllers\Controller;
use App\Services\TrustScoreService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, TrustScoreService $trustScoreService): View
    {
        $user = $request->user();
        $agency = $user->agency()
            ->withCount('approvedReviews')
            ->withAvg('approvedReviews', 'rating')
            ->firstOrFail();

        $scoreBreakdown = $trustScoreService->breakdown($agency);

        $stats = [
            'active_leads' => $agency->leads()->whereIn('status', [LeadStatus::NEW, LeadStatus::VIEWED])->count(),
            'assessment_requests' => $agency->leads()->count(),
            'average_rating' => $agency->approved_reviews_avg_rating
                ? round((float) $agency->approved_reviews_avg_rating, 1)
                : 0.0,
            'total_reviews' => $agency->approved_reviews_count,
        ];

        $recentLeads = $agency->leads()
            ->with('client:user_id,full_name,phone,avatar_path')
            ->latest()
            ->limit(5)
            ->get();

        $notifications = $user->notifications()
            ->latest()
            ->limit(8)
            ->get();

        return view('agency.dashboard', [
            'agency' => $agency,
            'scoreBreakdown' => $scoreBreakdown,
            'stats' => $stats,
            'recentLeads' => $recentLeads,
            'notifications' => $notifications,
            'unreadCount' => $user->unreadNotifications()->count(),
        ]);
    }

    public function markNotificationsRead(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'All notifications marked as read.');
    }
}
