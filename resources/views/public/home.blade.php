@extends('layouts.app')

@section('title', 'AgencyTrust BD — Verified Study Abroad & Work Permit Agencies in Bangladesh')
@section('meta_description', 'Find document-verified study abroad, BMET work permit, and tourist visa agencies in Bangladesh. Compare Trust Scores, read country-wise reviews, and request free 1-click consultations.')

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-b from-emerald-50/70 via-slate-50 to-white dark:from-slate-900 dark:via-slate-950 dark:to-slate-950 py-14 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 text-xs font-semibold mb-4">
                    Anti-Scam Verified Directory • 100% Free Consultation Matching
                </span>
                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight text-slate-900 dark:text-slate-100">
                    Find Document-Verified Agencies for <span class="text-emerald-600 dark:text-emerald-400">Study Abroad</span> &amp; <span class="text-sky-600 dark:text-sky-400">Work Permits</span>
                </h1>
                <p class="mt-4 text-base sm:text-lg text-slate-600 dark:text-slate-400 leading-relaxed">
                    Every listed agency passes mandatory Trade License, NID, Office &amp; BMET/MoCAT checks. Read proof-verified reviews before sharing your profile.
                </p>
            </div>

            <!-- Hero Search Bar -->
            <form action="{{ route('agencies.index') }}" method="GET"
                class="mt-8 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-3 sm:p-4 shadow-md grid grid-cols-1 md:grid-cols-4 gap-3 text-slate-900 dark:text-slate-100">
                <input type="hidden" name="filter_submitted" value="1">
                <div>
                    <label for="hero-country" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Preferred Country</label>
                    <select id="hero-country" name="country" class="w-full rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="">All Destinations</option>
                        @foreach($countries as $country)
                            <option value="{{ $country }}">{{ $country }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="hero-service" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Service Type</label>
                    <select id="hero-service" name="service" class="w-full rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <option value="">All Services</option>
                        @foreach($services as $service)
                            <option value="{{ $service }}">{{ $service }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="hero-search" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Agency Name or City</label>
                    <input id="hero-search" type="text" name="search" placeholder="e.g., Horizon, Dhaka, RL-1482"
                        class="w-full rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>

                <div class="flex items-end">
                    <button type="submit" class="w-full h-[42px] rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm shadow transition-colors">
                        Search Verified Agencies
                    </button>
                </div>
            </form>

            <!-- Quick Platform Stats -->
            <div class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 max-w-2xl text-left">
                <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm rounded-xl p-3.5">
                    <p class="text-2xl font-bold text-slate-900 dark:text-slate-100">{{ $stats['verified_agencies'] }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Approved Agencies</p>
                </div>
                <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm rounded-xl p-3.5">
                    <p class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $stats['verified_reviews'] }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Evidence-Verified Reviews</p>
                </div>
                <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm rounded-xl p-3.5">
                    <p class="text-2xl font-bold text-sky-600 dark:text-sky-400">{{ $stats['registered_seekers'] }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Students, Workers &amp; Tourists</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Explore by Top Destinations -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-6">
            <div>
                <h2 class="text-2xl font-bold text-slate-900 dark:text-slate-100">Explore by Top Destinations</h2>
                <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Jump directly to agencies verified for your target study or work country.</p>
            </div>
            <a href="{{ route('agencies.index') }}" class="text-sm font-semibold text-emerald-700 dark:text-emerald-400 hover:text-emerald-800">View Full Directory &rarr;</a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            @foreach($topDestinations as $dest)
                <a href="{{ route('agencies.index', ['country' => $dest['name'], 'filter_submitted' => 1]) }}"
                    class="group bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-4 shadow-sm hover:border-emerald-400 hover:shadow-md transition-all">
                    <span class="inline-block px-2 py-0.5 rounded-md text-[11px] font-semibold {{ str_contains($dest['tag'], 'Work') ? 'bg-sky-50 dark:bg-sky-950/60 text-sky-700 dark:text-sky-300' : 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300' }}">
                        {{ $dest['tag'] }}
                    </span>
                    <h3 class="mt-2 text-lg font-bold text-slate-900 dark:text-slate-100 group-hover:text-emerald-700 dark:group-hover:text-emerald-400">{{ $dest['name'] }}</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $dest['subtitle'] }}</p>
                </a>
            @endforeach
        </div>
    </section>

    <!-- Top Verified Agencies -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-6">
            <div>
                <h2 class="text-2xl font-bold text-slate-900 dark:text-slate-100">Top Verified Agencies</h2>
                <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Ranked by live Trust Score (Trade License, BMET/MoCAT, Verified Reviews &amp; Lead Response).</p>
            </div>
            <a href="{{ route('agencies.index') }}" class="text-sm font-semibold text-emerald-700 dark:text-emerald-400 hover:text-emerald-800">Browse All &rarr;</a>
        </div>

        @if($topAgencies->isEmpty())
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 p-10 text-center text-slate-500 dark:text-slate-400">
                No verified agencies are published yet. Check back soon as our Admin team completes verification checks.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($topAgencies as $agency)
                    <x-agency-card :agency="$agency" />
                @endforeach
            </div>
        @endif
    </section>

    <!-- Recent Verified Reviews -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14">
        <h2 class="text-2xl font-bold text-slate-900 dark:text-slate-100">Recent Evidence-Verified Reviews</h2>
        <p class="text-sm text-slate-600 dark:text-slate-400 mt-1 mb-6">Every published review is backed by private receipt, visa, or offer-letter proof checked by Admins.</p>

        @if($recentReviews->isEmpty())
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 p-8 text-center text-slate-500 dark:text-slate-400">
                Verified client reviews will appear here once moderated by Admins.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($recentReviews as $review)
                    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm space-y-3">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div class="flex items-center gap-3">
                                <x-avatar :src="$review->client?->avatar_url" :name="$review->client?->full_name ?? 'Verified Client'" size="md" :tone="$review->client?->isWorker() ? 'sky' : 'emerald'" />
                                <div>
                                    <p class="font-bold text-slate-900 dark:text-slate-100">{{ $review->client?->full_name ?? 'Verified Client' }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1.5 flex-wrap">
                                        <span>Reviewed</span>
                                        <x-avatar :src="$review->agency?->logo_url" :name="$review->agency?->agency_name ?? 'Agency'" size="xs" shape="square" />
                                        <a href="{{ route('agencies.show', $review->agency_id) }}" class="font-semibold text-emerald-700 dark:text-emerald-400 hover:underline">{{ $review->agency?->agency_name }}</a>
                                    </p>
                                </div>
                            </div>
                            @if($review->isEvidenceVerified())
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                                    ✓ Evidence Verified
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-800">
                                    Unverified
                                </span>
                            @endif
                        </div>
                        <x-star-rating :rating="$review->rating" />
                        <p class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed">"{{ $review->review_text }}"</p>
                        @if($review->agency_reply)
                            <div class="bg-slate-50 dark:bg-slate-800/70 rounded-xl p-3 border border-slate-200 dark:border-slate-700 text-xs text-slate-700 dark:text-slate-300">
                                <span class="font-bold text-slate-900 dark:text-slate-100">Official Agency Reply:</span> {{ $review->agency_reply }}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <!-- How It Works -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
        <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 p-8 sm:p-10 shadow-sm">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-slate-100 text-center">How AgencyTrust BD Protects You</h2>
            <p class="text-sm text-slate-600 dark:text-slate-400 text-center mt-1 max-w-2xl mx-auto">Four transparent steps from profile setup to safe overseas consultation—without paying middleman fees.</p>

            <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-600 text-white font-bold text-sm">1</span>
                    <h3 class="font-bold text-slate-900 dark:text-slate-100 mt-3">Build Profile Once</h3>
                    <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">Students enter academics &amp; budget; Workers enter a 5-field skill profile. Zero document uploads required.</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-600 text-white font-bold text-sm">2</span>
                    <h3 class="font-bold text-slate-900 dark:text-slate-100 mt-3">Filter by Country &amp; License</h3>
                    <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">Browse only Admin-approved agencies with BMET RL, MoCAT/ATAB, and Trade License verification badges.</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-600 text-white font-bold text-sm">3</span>
                    <h3 class="font-bold text-slate-900 dark:text-slate-100 mt-3">1-Click Free Consultation</h3>
                    <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">Send your saved profile instantly or call/WhatsApp directly—and track Sent → Viewed → Contacted sync.</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-600 text-white font-bold text-sm">4</span>
                    <h3 class="font-bold text-slate-900 dark:text-slate-100 mt-3">Hold Agencies Accountable</h3>
                    <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">Post proof-backed reviews agencies cannot delete, or report fraud directly to the Admin gatekeeper.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
