<?php

namespace App\Http\Controllers;

use App\Enums\AgencyStatus;
use App\Models\Agency;
use App\Models\Review;
use App\Models\User;
use App\Services\TrustScoreService;
use App\Support\AgencyOptions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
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
            ->visiblePublicly()
            ->with(['client:user_id,full_name,role,avatar_path', 'agency:agency_id,agency_name,city,logo_path'])
            ->whereHas('agency', fn ($q) => $q->where('status', AgencyStatus::APPROVED))
            ->latest('created_at')
            ->latest('review_id')
            ->limit(4)
            ->get();

        $stats = [
            'verified_agencies' => Agency::query()->approved()->count(),
            'verified_reviews' => Review::query()->approved()->count(),
            'registered_seekers' => User::query()->whereIn('role', ['STUDENT', 'WORKER', 'TOURIST'])->count(),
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

        if ($request->integer('page', 1) > 1 && $agencies->currentPage() > $agencies->lastPage()) {
            abort(404);
        }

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

        $selectedCountry = trim((string) $request->query('country', ''));
        $allowedCountries = Review::COUNTRIES;

        $reviewsQuery = $agency->publicReviews()
            ->with('client:user_id,full_name,role,avatar_path')
            ->latest('created_at')
            ->latest('review_id');

        if ($selectedCountry !== '') {
            if (in_array($selectedCountry, $allowedCountries, true)) {
                $reviewsQuery->forCountry($selectedCountry);
            } else {
                $reviewsQuery->whereRaw('1 = 0');
            }
        }

        $reviews = $reviewsQuery->paginate(8)->withQueryString();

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
            'reviewCountries' => $allowedCountries,
            'selectedReviewCountry' => $selectedCountry,
            'scoreBreakdown' => $scoreBreakdown,
            'alreadyRequested' => $alreadyRequested,
            'isSaved' => $isSaved,
        ]);
    }

    public function reviews(Request $request): View
    {
        $selectedCountry = trim((string) $request->query('country', ''));
        $search = trim((string) $request->query('search', ''));
        $allowedCountries = Review::COUNTRIES;

        $query = Review::query()
            ->visiblePublicly()
            ->whereHas('agency', fn ($q) => $q->approved())
            ->with([
                'client:user_id,full_name,role,avatar_path',
                'agency:agency_id,agency_name,city,status,logo_path,target_countries',
            ])
            ->latest('created_at')
            ->latest('review_id');

        if ($selectedCountry !== '') {
            if (in_array($selectedCountry, $allowedCountries, true)) {
                $query->forCountry($selectedCountry);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($search !== '') {
            $escaped = addcslashes($search, '%_\\');
            $query->whereHas('agency', function ($q) use ($escaped): void {
                $q->approved()->where('agency_name', 'like', "%{$escaped}%");
            });
        }

        $reviews = $query->paginate(10)->withQueryString();

        if ($request->integer('page', 1) > 1 && $reviews->currentPage() > $reviews->lastPage()) {
            abort(404);
        }

        return view('public.reviews', [
            'reviews' => $reviews,
            'countries' => $allowedCountries,
            'selectedCountry' => $selectedCountry,
            'search' => $search,
        ]);
    }

    public function writeReviewPrompt(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user) {
            return redirect()
                ->setIntendedUrl(route('reviews.index'))
                ->route('login')
                ->with('info', 'Please sign in or create a free Student/Worker account to submit an evidence-verified review.');
        }

        if (! $user->hasVerifiedEmail()) {
            return redirect()
                ->route('verification.notice')
                ->with('warning', 'Please verify your email address before submitting a review.');
        }

        abort_unless($user->isClient(), 403, 'Only Student or Worker accounts can submit client reviews.');

        return redirect()
            ->route('agencies.index')
            ->with('info', 'Select the verified agency you worked with and click "Write a Review" on its profile page.');
    }

    public function about(): View
    {
        return view('public.pages.about');
    }

    public function contact(): View
    {
        return view('public.pages.contact');
    }

    public function privacy(): View
    {
        return view('public.pages.privacy');
    }

    public function terms(): View
    {
        return view('public.pages.terms');
    }

    public function faq(): View
    {
        return view('public.pages.faq');
    }

    public function sitemap(): Response
    {
        $staticUrls = [
            ['loc' => route('home'), 'changefreq' => 'daily', 'priority' => '1.0'],
            ['loc' => route('agencies.index'), 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => route('reviews.index'), 'changefreq' => 'daily', 'priority' => '0.8'],
            ['loc' => route('pages.about'), 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => route('pages.contact'), 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => route('pages.faq'), 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => route('pages.privacy'), 'changefreq' => 'yearly', 'priority' => '0.4'],
            ['loc' => route('pages.terms'), 'changefreq' => 'yearly', 'priority' => '0.4'],
        ];

        $agencies = Agency::query()
            ->approved()
            ->select(['agency_id', 'updated_at'])
            ->orderBy('agency_id')
            ->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($staticUrls as $entry) {
            $loc = htmlspecialchars($entry['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $xml .= "  <url>\n";
            $xml .= "    <loc>{$loc}</loc>\n";
            $xml .= "    <changefreq>{$entry['changefreq']}</changefreq>\n";
            $xml .= "    <priority>{$entry['priority']}</priority>\n";
            $xml .= "  </url>\n";
        }

        foreach ($agencies as $agency) {
            $loc = htmlspecialchars(route('agencies.show', $agency), ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $lastmod = $agency->updated_at?->toAtomString();
            $xml .= "  <url>\n";
            $xml .= "    <loc>{$loc}</loc>\n";
            if ($lastmod) {
                $xml .= "    <lastmod>{$lastmod}</lastmod>\n";
            }
            $xml .= "    <changefreq>weekly</changefreq>\n";
            $xml .= "    <priority>0.8</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>' . "\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
