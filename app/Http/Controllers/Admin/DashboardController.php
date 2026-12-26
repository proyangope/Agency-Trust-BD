<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AgencyStatus;
use App\Enums\ReviewStatus;
use App\Enums\ScamReportStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\ConsultationLead;
use App\Models\Review;
use App\Models\ScamReport;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $pendingVerifications = Agency::query()->where('status', AgencyStatus::PENDING)->count();
        $pendingReviews = Review::query()->where('status', ReviewStatus::PENDING)->count();
        $pendingReports = ScamReport::query()->where('status', ScamReportStatus::PENDING)->count();

        $stats = [
            'total_students' => User::query()->where('role', UserRole::STUDENT)->count(),
            'total_workers' => User::query()->where('role', UserRole::WORKER)->count(),
            'total_tourists' => User::query()->where('role', UserRole::TOURIST)->count(),
            'verified_agencies' => Agency::query()->where('status', AgencyStatus::APPROVED)->count(),
            'total_leads' => ConsultationLead::query()->count(),
            'pending_verifications' => $pendingVerifications,
            'pending_reviews' => $pendingReviews,
            'pending_reports' => $pendingReports,
            'pending_alerts' => $pendingVerifications + $pendingReviews + $pendingReports,
        ];

        $latestPendingAgencies = Agency::query()
            ->with('user:user_id,full_name,email,phone')
            ->where('status', AgencyStatus::PENDING)
            ->latest()
            ->limit(5)
            ->get();

        $latestPendingReports = ScamReport::query()
            ->with(['reporter:user_id,full_name', 'agency:agency_id,agency_name,trust_score'])
            ->where('status', ScamReportStatus::PENDING)
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'latestPendingAgencies' => $latestPendingAgencies,
            'latestPendingReports' => $latestPendingReports,
        ]);
    }
}
