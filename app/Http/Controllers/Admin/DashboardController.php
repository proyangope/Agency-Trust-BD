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
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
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

    public function auditLog(Request $request): View
    {
        $validTypes = ['all', 'registrations', 'applications', 'reviews', 'scam_reports'];
        $type = strtolower(trim((string) $request->query('type', 'all')));

        if (! in_array($type, $validTypes, true)) {
            $type = 'all';
        }

        $search = trim((string) $request->query('search', ''));
        $escapedSearch = $search !== '' ? addcslashes($search, '%_\\') : '';

        $studentCount = User::query()->where('role', UserRole::STUDENT)->count();
        $workerCount = User::query()->where('role', UserRole::WORKER)->count();
        $touristCount = User::query()->where('role', UserRole::TOURIST)->count();
        $agencyCount = User::query()->where('role', UserRole::AGENCY)->count();

        $summary = [
            'students' => $studentCount,
            'workers' => $workerCount,
            'tourists' => $touristCount,
            'agencies' => $agencyCount,
            'total_registrations' => $studentCount + $workerCount + $touristCount + $agencyCount,
            'total_applications' => ConsultationLead::query()->count(),
            'total_reviews' => Review::query()->count(),
            'total_scam_reports' => ScamReport::query()->count(),
        ];

        $items = collect();

        if ($type === 'all' || $type === 'registrations') {
            $users = User::query()
                ->with('agency:agency_id,user_id,agency_name')
                ->where('role', '!=', UserRole::ADMIN)
                ->when($escapedSearch !== '', function ($query) use ($escapedSearch): void {
                    $query->where(function ($sub) use ($escapedSearch): void {
                        $sub->where('full_name', 'like', "%{$escapedSearch}%")
                            ->orWhere('email', 'like', "%{$escapedSearch}%")
                            ->orWhereHas('agency', fn ($agencyQuery) => $agencyQuery->where('agency_name', 'like', "%{$escapedSearch}%"));
                    });
                })
                ->latest('created_at')
                ->get();

            foreach ($users as $user) {
                $isVerified = $user->hasVerifiedEmail();
                $items->push([
                    'type' => 'registrations',
                    'type_label' => 'Registration',
                    'type_classes' => 'bg-indigo-100 text-indigo-800 border-indigo-200 dark:bg-indigo-950/60 dark:text-indigo-300 dark:border-indigo-800',
                    'actor_name' => $user->full_name,
                    'actor_email' => $user->email,
                    'role_label' => $user->role->shortLabel(),
                    'role_value' => $user->role->value,
                    'agency_name' => $user->agency?->agency_name,
                    'details' => $user->isAgency()
                        ? 'New agency partner account created'
                        : 'New ' . strtolower($user->role->shortLabel()) . ' account created',
                    'status_label' => $isVerified ? 'Verified' : 'Unverified',
                    'status_classes' => $isVerified
                        ? 'bg-emerald-100 text-emerald-800 border-emerald-200'
                        : 'bg-amber-100 text-amber-800 border-amber-200',
                    'timestamp' => $user->created_at,
                ]);
            }
        }

        if ($type === 'all' || $type === 'applications') {
            $leads = ConsultationLead::query()
                ->with([
                    'client:user_id,full_name,email,role',
                    'agency:agency_id,agency_name',
                ])
                ->when($escapedSearch !== '', function ($query) use ($escapedSearch): void {
                    $query->where(function ($sub) use ($escapedSearch): void {
                        $sub->whereHas('client', function ($clientQuery) use ($escapedSearch): void {
                            $clientQuery->where('full_name', 'like', "%{$escapedSearch}%")
                                ->orWhere('email', 'like', "%{$escapedSearch}%");
                        })->orWhereHas('agency', fn ($agencyQuery) => $agencyQuery->where('agency_name', 'like', "%{$escapedSearch}%"));
                    });
                })
                ->latest('created_at')
                ->get();

            foreach ($leads as $lead) {
                $snapshot = $lead->profile_snapshot ?? [];
                $service = match ($lead->client_type) {
                    UserRole::STUDENT => 'Study Abroad',
                    UserRole::TOURIST => 'Tourist Visa',
                    default => 'Work Permit',
                };
                $country = $lead->client_type === UserRole::STUDENT
                    ? ($snapshot['target_country'] ?? 'N/A')
                    : ($snapshot['preferred_country'] ?? 'N/A');

                $items->push([
                    'type' => 'applications',
                    'type_label' => 'Application / Lead',
                    'type_classes' => 'bg-sky-100 text-sky-800 border-sky-200 dark:bg-sky-950/60 dark:text-sky-300 dark:border-sky-800',
                    'actor_name' => $lead->client?->full_name ?? 'Unknown Client',
                    'actor_email' => $lead->client?->email,
                    'role_label' => $lead->client_type?->shortLabel() ?? 'Client',
                    'role_value' => $lead->client_type?->value,
                    'agency_name' => $lead->agency?->agency_name,
                    'details' => "{$service} • {$country}",
                    'status_label' => $lead->status->agencyLabel(),
                    'status_classes' => $lead->status->badgeClasses(),
                    'timestamp' => $lead->created_at,
                ]);
            }
        }

        if ($type === 'all' || $type === 'reviews') {
            $reviews = Review::query()
                ->with([
                    'client:user_id,full_name,email,role',
                    'agency:agency_id,agency_name,target_countries',
                ])
                ->when($escapedSearch !== '', function ($query) use ($escapedSearch): void {
                    $query->where(function ($sub) use ($escapedSearch): void {
                        $sub->whereHas('client', function ($clientQuery) use ($escapedSearch): void {
                            $clientQuery->where('full_name', 'like', "%{$escapedSearch}%")
                                ->orWhere('email', 'like', "%{$escapedSearch}%");
                        })->orWhereHas('agency', fn ($agencyQuery) => $agencyQuery->where('agency_name', 'like', "%{$escapedSearch}%"));
                    });
                })
                ->latest('created_at')
                ->get();

            foreach ($reviews as $review) {
                $country = $review->country ?: (collect($review->agency?->target_countries ?? [])->first() ?: 'N/A');
                $items->push([
                    'type' => 'reviews',
                    'type_label' => 'Review',
                    'type_classes' => 'bg-emerald-100 text-emerald-800 border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800',
                    'actor_name' => $review->client?->full_name ?? 'Unknown Reviewer',
                    'actor_email' => $review->client?->email,
                    'role_label' => $review->client?->role?->shortLabel() ?? 'Client',
                    'role_value' => $review->client?->role?->value,
                    'agency_name' => $review->agency?->agency_name,
                    'details' => "{$review->rating}/5 ★ • {$country}",
                    'details_sub' => Str::limit(trim((string) $review->review_text), 110),
                    'details_full' => trim((string) $review->review_text),
                    'status_label' => $review->status->label(),
                    'status_classes' => $review->status->badgeClasses(),
                    'timestamp' => $review->created_at,
                ]);
            }
        }

        if ($type === 'all' || $type === 'scam_reports') {
            $reports = ScamReport::query()
                ->with([
                    'reporter:user_id,full_name,email,role',
                    'agency:agency_id,agency_name',
                ])
                ->when($escapedSearch !== '', function ($query) use ($escapedSearch): void {
                    $query->where(function ($sub) use ($escapedSearch): void {
                        $sub->whereHas('reporter', function ($reporterQuery) use ($escapedSearch): void {
                            $reporterQuery->where('full_name', 'like', "%{$escapedSearch}%")
                                ->orWhere('email', 'like', "%{$escapedSearch}%");
                        })->orWhereHas('agency', fn ($agencyQuery) => $agencyQuery->where('agency_name', 'like', "%{$escapedSearch}%"));
                    });
                })
                ->latest('created_at')
                ->get();

            foreach ($reports as $report) {
                $items->push([
                    'type' => 'scam_reports',
                    'type_label' => 'Scam Report',
                    'type_classes' => 'bg-rose-100 text-rose-800 border-rose-200 dark:bg-rose-950/60 dark:text-rose-300 dark:border-rose-800',
                    'actor_name' => $report->reporter?->full_name ?? 'Unknown Reporter',
                    'actor_email' => $report->reporter?->email,
                    'role_label' => $report->reporter?->role?->shortLabel() ?? 'User',
                    'role_value' => $report->reporter?->role?->value,
                    'agency_name' => $report->agency?->agency_name,
                    'details' => Str::limit((string) $report->reason, 90),
                    'status_label' => $report->status->label(),
                    'status_classes' => $report->status->badgeClasses(),
                    'timestamp' => $report->created_at,
                ]);
            }
        }

        $sorted = $items
            ->sortByDesc(static fn (array $item): int => $item['timestamp']?->getTimestamp() ?? 0)
            ->values();

        $perPage = 20;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $activities = new LengthAwarePaginator(
            $sorted->forPage($currentPage, $perPage)->values(),
            $sorted->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('admin.audit-log', [
            'summary' => $summary,
            'activities' => $activities,
            'type' => $type,
            'search' => $search,
        ]);
    }
}
