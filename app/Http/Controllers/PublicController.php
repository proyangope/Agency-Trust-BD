<?php

namespace App\Http\Controllers;

use App\Enums\AgencyStatus;
use App\Models\Agency;
use App\Models\Review;
use App\Models\User;
use App\Services\TrustScoreService;
use App\Support\AgencyOptions;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $topAgencies = Agency::query()
            ->approved()
            ->withCount('approvedReviews')
            ->withAvg('approvedReviews', 'rating')
            ->orderByDesc('trust_score')
            ->orderByDesc('approved_reviews_count')
            ->limit(6)
            ->get();

        $recentReviews = Review::query()
            ->approved()
            ->with(['client:user_id,full_name', 'agency:agency_id,agency_name,city'])
            ->whereHas('agency', fn ($q) => $q->where('status', AgencyStatus::APPROVED))
            ->latest('moderated_at')
            ->limit(4)
            ->get();

        $stats = [
            'verified_agencies' => Agency::query()->approved()->count(),
            'verified_reviews' => Review::query()->approved()->count(),
            'registered_seekers' => User::query()->whereIn('role', ['STUDENT', 'WORKER'])->count(),
        ];

        return view('public.home', [
            'topAgencies' => $topAgencies,
            'recentReviews' => $recentReviews,
            'topDestinations' => AgencyOptions::topDestinations(),
            'countries' => AgencyOptions::countries(),
            'services' => AgencyOptions::services(),
            'stats' => $stats,
        ]);
    }

    public function directory(Request $request): View
    {
        $isWorkerDefault = $request->user()?->isWorker() && ! $request->boolean('filter_submitted');

        $filters = [
            'search' => trim((string) $request->input('search', '')),
            'country' => (string) $request->input('country', ''),
            'service' => (string) $request->input('service', ''),
            'city' => (string) $request->input('city', ''),
            'verified_only' => $request->boolean('verified_only'),
            'bmet_only' => $isWorkerDefault ? true : $request->boolean('bmet_only'),
        ];

        $agencies = Agency::query()
            ->approved()
            ->filter($filters)
            ->withCount('approvedReviews')
            ->withAvg('approvedReviews', 'rating')
            ->orderByDesc('trust_score')
            ->orderByDesc('approved_reviews_count')
            ->paginate(9)
            ->withQueryString();

        $savedAgencyIds = $request->user()?->isClient()
            ? $request->user()->savedAgencies()->pluck('agencies.agency_id')->all()
            : [];

        return view('public.directory', [
            'agencies' => $agencies,
            'filters' => $filters,
            'countries' => AgencyOptions::countries(),
            'services' => AgencyOptions::services(),
            'cities' => AgencyOptions::cities(),
            'savedAgencyIds' => $savedAgencyIds,
        ]);
    }

    public function show(Request $request, Agency $agency, TrustScoreService $trustScoreService): View
    {
        $user = $request->user();
        $canPreview = $user && ($user->isAdmin() || ($user->isAgency() && $agency->user_id === $user->user_id));

        abort_unless($agency->isApproved() || $canPreview, 404);

        $agency->load('user:user_id,phone')
            ->loadCount('approvedReviews')
            ->loadAvg('approvedReviews', 'rating');

        $reviews = $agency->approvedReviews()
            ->with('client:user_id,full_name,role')
            ->latest('moderated_at')
            ->paginate(8);

        $scoreBreakdown = $trustScoreService->breakdown($agency);

        $alreadyRequested = false;
        $isSaved = false;

        if ($user && $user->isClient()) {
            $alreadyRequested = $user->consultationLeads()
                ->where('agency_id', $agency->agency_id)
                ->exists();

            $isSaved = $user->savedAgencies()
                ->where('agencies.agency_id', $agency->agency_id)
                ->exists();
        }

        return view('public.agency-show', [
            'agency' => $agency,
            'reviews' => $reviews,
            'scoreBreakdown' => $scoreBreakdown,
            'alreadyRequested' => $alreadyRequested,
            'isSaved' => $isSaved,
        ]);
    }
}
