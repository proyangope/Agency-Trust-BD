@extends('layouts.app')

@section('title', 'Country-Wise Verified Client Reviews — AgencyTrust BD')
@section('meta_description', 'Read transparent country-wise reviews from Bangladeshi students, workers, and tourists for approved study abroad and migration agencies.')

@section('content')
    @php
        $user = auth()->user();
        $canShowWriteButton = ! ($user?->isAgency() || $user?->isAdmin());
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-slate-100">Verified Client Reviews by Country</h1>
                <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
                    Transparent client reviews — reviews backed by Admin-verified Proof of Service earn the Evidence Verified badge.
                </p>
            </div>

            @if($canShowWriteButton)
                <a href="{{ route('reviews.write') }}"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm shrink-0">
                    Write a Review
                </a>
            @endif
        </div>

        <!-- Country Filter Pills & Agency Search -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm space-y-4">
            <div class="flex flex-wrap items-center gap-2" role="navigation" aria-label="Filter reviews by country">
                <a href="{{ route('reviews.index', array_filter(['search' => $search])) }}"
                    class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition-colors {{ $selectedCountry === '' ? 'bg-slate-900 dark:bg-emerald-600 text-white border-slate-900 dark:border-emerald-600' : 'bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700' }}">
                    All Countries
                </a>
                @foreach($countries as $country)
                    <a href="{{ route('reviews.index', array_filter(['country' => $country, 'search' => $search])) }}"
                        class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition-colors {{ $selectedCountry === $country ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700 hover:border-emerald-400 hover:text-emerald-700 dark:hover:text-emerald-400' }}">
                        {{ $country }}
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('reviews.index') }}" class="flex flex-col sm:flex-row gap-2.5 pt-2 border-t border-slate-100 dark:border-slate-800">
                @if($selectedCountry !== '')
                    <input type="hidden" name="country" value="{{ $selectedCountry }}">
                @endif
                <div class="flex-1">
                    <label for="reviews-agency-search" class="sr-only">Search by agency name</label>
                    <input id="reviews-agency-search" type="text" name="search" value="{{ $search }}" placeholder="Filter by verified agency name (optional)..."
                        class="w-full rounded-xl border-slate-300 dark:border-slate-700 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 dark:bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
                        Search Reviews
                    </button>
                    @if($selectedCountry !== '' || $search !== '')
                        <a href="{{ route('reviews.index') }}" class="px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Verified Reviews Feed -->
        @if($reviews->isEmpty())
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 p-12 text-center space-y-3">
                <h2 class="text-lg font-bold text-slate-900 dark:text-slate-100">No verified reviews found for this country yet.</h2>
                <p class="text-sm text-slate-600 dark:text-slate-400">
                    Try choosing another destination country or clearing your search filter.
                </p>
                @if($selectedCountry !== '' || $search !== '')
                    <div class="pt-1">
                        <a href="{{ route('reviews.index') }}" class="inline-block px-4 py-2 rounded-xl bg-slate-900 dark:bg-emerald-600 text-white text-xs font-semibold">
                            View All Verified Reviews
                        </a>
                    </div>
                @endif
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($reviews as $review)
                    <article class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm flex flex-col justify-between gap-4">
                        <div class="space-y-3">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    @if($review->agency)
                                        <x-avatar :src="$review->agency->logo_url" :name="$review->agency->agency_name" size="md" shape="square" />
                                        <div>
                                            <a href="{{ route('agencies.show', $review->agency_id) }}"
                                                class="text-base font-bold text-slate-900 dark:text-slate-100 hover:text-emerald-700 dark:hover:text-emerald-400">
                                                {{ $review->agency->agency_name }}
                                            </a>
                                            @if($review->agency->city)
                                                <p class="text-xs text-slate-500 dark:text-slate-400">{{ $review->agency->city }}</p>
                                            @endif
                                        </div>
                                    @endif
                                </div>

                                <div class="flex flex-wrap items-center justify-end gap-1.5 shrink-0">
                                    @php
                                        $displayCountry = $review->country ?: ($selectedCountry !== '' ? $selectedCountry : collect($review->agency?->target_countries ?? [])->first());
                                    @endphp
                                    @if($displayCountry)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-sky-50 dark:bg-sky-950/60 text-sky-700 dark:text-sky-300 border border-sky-200 dark:border-sky-800">
                                            {{ $displayCountry }}
                                        </span>
                                    @endif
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
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <x-star-rating :rating="$review->rating" />
                                    <span class="text-xs font-semibold text-slate-700 dark:text-slate-300">{{ $review->rating }}/5</span>
                                </div>
                                <span class="text-xs text-slate-500 dark:text-slate-400">
                                    {{ $review->created_at?->format('d M Y') ?? $review->moderated_at?->format('d M Y') }}
                                </span>
                            </div>

                            <p class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed">{{ $review->review_text }}</p>

                            @if($review->agency_reply)
                                <div class="bg-slate-50 dark:bg-slate-800/70 rounded-xl p-3.5 border border-slate-200 dark:border-slate-700">
                                    <p class="text-xs font-bold text-slate-900 dark:text-slate-100">Official Agency Reply</p>
                                    <p class="text-xs text-slate-700 dark:text-slate-300 mt-1">{{ $review->agency_reply }}</p>
                                </div>
                            @endif
                        </div>

                        <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex flex-wrap items-center justify-between gap-2 text-xs">
                            <div class="flex items-center gap-2">
                                <x-avatar :src="$review->client?->avatar_url" :name="$review->client?->full_name ?? 'Verified Seeker'" size="xs" :tone="$review->client?->isWorker() ? 'sky' : 'emerald'" />
                                <span class="font-semibold text-slate-800 dark:text-slate-200">{{ $review->client?->full_name ?? 'Verified Seeker' }}</span>
                                <span class="px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-semibold">
                                    {{ $review->client?->role?->shortLabel() ?? 'Student' }}
                                </span>
                            </div>
                            @if($review->agency)
                                <a href="{{ route('agencies.show', $review->agency_id) }}" class="font-semibold text-emerald-700 dark:text-emerald-400 hover:underline">
                                    View Agency &rarr;
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            <div>{{ $reviews->links() }}</div>
        @endif
    </div>
@endsection
