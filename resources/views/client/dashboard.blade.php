@extends('layouts.app')

@section('title', 'Client Dashboard — AgencyTrust BD')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        <!-- Welcome & Profile Completion Banner -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                <x-avatar :src="$user->avatar_url" :name="$user->full_name" size="xl" :tone="$user->isWorker() ? 'sky' : 'emerald'" />
                <div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 mb-2">
                        {{ $user->role->label() }}
                    </span>
                    <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">Welcome back, {{ $user->full_name }}</h1>
                    <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
                        @if($user->isStudent())
                            Keep your 4-section academic profile updated for instant 1-click university agency consultations.
                        @elseif($user->isTourist())
                            Keep your tourist visa profile updated to match with verified travel &amp; visit visa agencies in one click.
                        @else
                            Keep your 5-field worker profile complete to match with BMET-verified agencies in one click.
                        @endif
                    </p>
                </div>
            </div>

            <div class="w-full lg:w-80 bg-slate-50 dark:bg-slate-800/60 rounded-xl p-4 border border-slate-200 dark:border-slate-700 space-y-2">
                <div class="flex items-center justify-between text-xs font-bold">
                    <span class="text-slate-700 dark:text-slate-300">Profile Completion</span>
                    <span class="{{ $completion === 100 ? 'text-emerald-700 dark:text-emerald-400' : 'text-amber-700 dark:text-amber-400' }}">{{ $completion }}%</span>
                </div>
                <div class="w-full h-2.5 bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden">
                    <div class="h-full {{ $completion === 100 ? 'bg-emerald-600' : 'bg-amber-500' }} rounded-full" style="width: {{ $completion }}%"></div>
                </div>
                <a href="{{ route('client.profile.edit') }}" class="block text-center mt-2 py-2 px-3 rounded-lg bg-slate-900 dark:bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 transition-colors">
                    {{ $completion < 100 ? 'Complete My Profile' : 'Edit My Profile' }}
                </a>
            </div>
        </div>

        <!-- Quick Agency Search Bar -->
        <form action="{{ route('agencies.index') }}" method="GET"
            class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-4 shadow-sm grid grid-cols-1 md:grid-cols-4 gap-3">
            <input type="hidden" name="filter_submitted" value="1">
            <div>
                <select name="country" class="w-full rounded-xl border-slate-300 text-sm">
                    <option value="">Preferred Country...</option>
                    @foreach($countries as $country)
                        <option value="{{ $country }}">{{ $country }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="service" class="w-full rounded-xl border-slate-300 text-sm">
                    <option value="">Service Type...</option>
                    @foreach($services as $service)
                        <option value="{{ $service }}" @selected(($user->isWorker() && $service === 'Work Permit') || ($user->isStudent() && $service === 'Study Abroad') || ($user->isTourist() && $service === 'Tourist Visa'))>{{ $service }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <input type="text" name="search" placeholder="Search agency name or city..." class="w-full rounded-xl border-slate-300 text-sm">
            </div>
            <div class="flex items-center gap-2">
                @if($user->isWorker())
                    <input type="hidden" name="bmet_only" value="1">
                @endif
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
                    Find Matching Agencies
                </button>
            </div>
        </form>

        @if($user->isStudent())
            <!-- Verified Agencies Preview -->
            <section class="space-y-4">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900 dark:text-slate-100">Verified Agencies</h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Top document-verified agencies ranked by live Trust Score.</p>
                    </div>
                    <a href="{{ route('agencies.index') }}"
                        class="inline-flex items-center gap-1 px-3.5 py-2 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 text-xs font-semibold hover:bg-emerald-100 dark:hover:bg-emerald-900/60 transition-colors">
                        View More &rarr;
                    </a>
                </div>

                @if($previewAgencies->isEmpty())
                    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 p-6 text-center text-sm text-slate-500 dark:text-slate-400">
                        No verified agencies are available right now. Check back soon.
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                        @foreach($previewAgencies as $agency)
                            @php
                                $avgRating = $agency->approved_reviews_avg_rating ? round((float) $agency->approved_reviews_avg_rating, 1) : 0;
                                $reviewCount = $agency->approved_reviews_count ?? 0;
                            @endphp
                            <a href="{{ route('agencies.show', $agency) }}"
                                class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm hover:shadow-md hover:border-emerald-300 dark:hover:border-emerald-700 transition-all flex flex-col justify-between gap-3">
                                <div class="space-y-3">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <x-avatar :src="$agency->logo_url" :name="$agency->agency_name" size="md" shape="square" />
                                            <div class="min-w-0">
                                                <h3 class="font-bold text-sm text-slate-900 dark:text-slate-100 truncate">{{ $agency->agency_name }}</h3>
                                                <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ $agency->city ?? 'Bangladesh' }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                                            &#10003; Verified &bull; {{ $agency->trust_score }}% Trust
                                        </span>
                                        @if($agency->isBmetVerified())
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-sky-50 dark:bg-sky-950/60 text-sky-700 dark:text-sky-300 border border-sky-200 dark:border-sky-800">
                                                BMET
                                            </span>
                                        @endif
                                    </div>

                                    @if(!empty($agency->services) || !empty($agency->target_countries))
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach(array_slice($agency->services ?? [], 0, 2) as $service)
                                                <span class="px-2 py-0.5 rounded-md text-[11px] font-medium bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300">{{ $service }}</span>
                                            @endforeach
                                            @foreach(array_slice($agency->target_countries ?? [], 0, 3) as $country)
                                                <span class="px-2 py-0.5 rounded-md text-[11px] font-medium bg-sky-50 dark:bg-sky-950/40 text-sky-700 dark:text-sky-300">{{ $country }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-2 text-xs">
                                    <div class="flex items-center gap-1.5 text-slate-600 dark:text-slate-400">
                                        <x-star-rating :rating="$avgRating" />
                                        <span class="font-semibold text-slate-800 dark:text-slate-200">{{ number_format($avgRating, 1) }}</span>
                                        <span>({{ $reviewCount }})</span>
                                    </div>
                                    <span class="font-semibold text-emerald-700 dark:text-emerald-400">View &rarr;</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- My Sent Requests -->
            <section class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-slate-100">My Sent Requests</h2>
                    <a href="{{ route('client.requests.index') }}" class="text-xs font-semibold text-emerald-700 dark:text-emerald-400 hover:underline">View All &rarr;</a>
                </div>

                @if($recentRequests->isEmpty())
                    <div class="rounded-xl border border-dashed border-slate-300 dark:border-slate-700 p-6 text-center text-sm text-slate-500 dark:text-slate-400">
                        You haven't sent any consultation requests yet. <a href="{{ route('agencies.index') }}" class="text-emerald-700 dark:text-emerald-400 font-semibold hover:underline">Browse verified agencies</a>.
                    </div>
                @else
                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach($recentRequests as $lead)
                            <div class="py-3 flex flex-wrap items-center justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <x-avatar :src="$lead->agency?->logo_url" :name="$lead->agency?->agency_name ?? 'Agency'" size="sm" shape="square" />
                                    <div>
                                        <a href="{{ route('agencies.show', $lead->agency_id) }}" class="font-semibold text-sm text-slate-900 dark:text-slate-100 hover:text-emerald-700 dark:hover:text-emerald-400">
                                            {{ $lead->agency?->agency_name }}
                                        </a>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $lead->agency?->city }} • Sent {{ $lead->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                @php
                                    $leadDarkMap = [
                                        'bg-sky-100 text-sky-800 border-sky-200' => 'dark:bg-sky-950/60 dark:text-sky-300 dark:border-sky-800',
                                        'bg-amber-100 text-amber-800 border-amber-200' => 'dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-800',
                                        'bg-emerald-100 text-emerald-800 border-emerald-200' => 'dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800',
                                    ];
                                    $leadBadge = $lead->status->badgeClasses();
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $leadBadge }} {{ $leadDarkMap[$leadBadge] ?? '' }}">
                                    {{ $lead->status->clientLabel() }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <!-- Saved / Shortlisted Agencies -->
            <section class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-slate-100">Saved / Shortlisted Agencies</h2>
                    <a href="{{ route('client.saved.index') }}" class="text-xs font-semibold text-emerald-700 dark:text-emerald-400 hover:underline">View All &rarr;</a>
                </div>

                @if($savedAgencies->isEmpty())
                    <div class="rounded-xl border border-dashed border-slate-300 dark:border-slate-700 p-6 text-center text-sm text-slate-500 dark:text-slate-400">
                        No bookmarked agencies yet. Save agencies from the directory to compare them easily.
                    </div>
                @else
                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach($savedAgencies as $agency)
                            <div class="py-3 flex flex-wrap items-center justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <x-avatar :src="$agency->logo_url" :name="$agency->agency_name" size="sm" shape="square" />
                                    <div>
                                        <a href="{{ route('agencies.show', $agency) }}" class="font-semibold text-sm text-slate-900 dark:text-slate-100 hover:text-emerald-700 dark:hover:text-emerald-400">
                                            {{ $agency->agency_name }}
                                        </a>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">Trust Score: {{ $agency->trust_score }}% • {{ $agency->city }}</p>
                                    </div>
                                </div>
                                <a href="{{ route('agencies.show', $agency) }}" class="px-3 py-1.5 rounded-lg bg-slate-900 dark:bg-emerald-600 text-white text-xs font-semibold">
                                    Open
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        @if($user->isStudent())
            <!-- Recent Reviews Preview -->
            <section class="space-y-4">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900 dark:text-slate-100">Recent Reviews</h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Latest client experiences across verified agencies.</p>
                    </div>
                    <a href="{{ route('reviews.index') }}"
                        class="inline-flex items-center gap-1 px-3.5 py-2 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 text-xs font-semibold hover:bg-emerald-100 dark:hover:bg-emerald-900/60 transition-colors">
                        View More &rarr;
                    </a>
                </div>

                @if($previewReviews->isEmpty())
                    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 p-6 text-center text-sm text-slate-500 dark:text-slate-400">
                        No reviews published yet. Visit <a href="{{ route('reviews.index') }}" class="text-emerald-700 dark:text-emerald-400 font-semibold hover:underline">Reviews</a> to check back later.
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        @foreach($previewReviews as $review)
                            @php
                                $reviewCountry = $review->country ?: collect($review->agency?->target_countries ?? [])->first();
                            @endphp
                            <article class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm hover:shadow-md transition-all flex flex-col justify-between gap-3">
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between gap-2">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <x-avatar :src="$review->client?->avatar_url" :name="$review->client?->full_name ?? 'Verified Seeker'" size="xs" :tone="$review->client?->isWorker() ? 'sky' : 'emerald'" />
                                            <span class="font-semibold text-xs text-slate-900 dark:text-slate-100 truncate">{{ $review->client?->full_name ?? 'Verified Seeker' }}</span>
                                        </div>
                                        @if($review->isEvidenceVerified())
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 shrink-0">
                                                &#10003; Evidence Verified
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-800 shrink-0">
                                                Unverified
                                            </span>
                                        @endif
                                    </div>

                                    <div class="flex flex-wrap items-center gap-1.5">
                                        @if($review->agency)
                                            <a href="{{ route('agencies.show', $review->agency_id) }}" class="text-sm font-bold text-slate-900 dark:text-slate-100 hover:text-emerald-700 dark:hover:text-emerald-400 truncate">
                                                {{ $review->agency->agency_name }}
                                            </a>
                                        @endif
                                        @if($reviewCountry)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-sky-50 dark:bg-sky-950/60 text-sky-700 dark:text-sky-300 border border-sky-200 dark:border-sky-800">
                                                {{ $reviewCountry }}
                                            </span>
                                        @endif
                                    </div>

                                    <div class="flex items-center justify-between gap-2">
                                        <div class="flex items-center gap-1.5">
                                            <x-star-rating :rating="$review->rating" />
                                            <span class="text-xs font-semibold text-slate-700 dark:text-slate-300">{{ $review->rating }}/5</span>
                                        </div>
                                        <span class="text-[11px] text-slate-500 dark:text-slate-400">
                                            {{ $review->created_at?->format('d M Y') }}
                                        </span>
                                    </div>

                                    <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed line-clamp-2">{{ $review->review_text }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        @endif

        <!-- My Reviews & Scam Reports Activity -->
        <section class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-4">
            <h2 class="text-lg font-bold text-slate-900 dark:text-slate-100">My Reviews &amp; Anti-Scam Activity</h2>

            @if($myReviews->isEmpty() && $myReports->isEmpty())
                <p class="text-sm text-slate-500 dark:text-slate-400">You have not submitted any agency reviews or scam reports yet.</p>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-3">Submitted Reviews</h3>
                        <div class="space-y-2.5">
                            @forelse($myReviews as $review)
                                <div class="p-3 rounded-xl border border-slate-200 dark:border-slate-800 flex flex-wrap items-start justify-between gap-2">
                                    <div class="flex items-start gap-2.5">
                                        <x-avatar :src="$review->agency?->logo_url" :name="$review->agency?->agency_name ?? 'Agency'" size="sm" shape="square" />
                                        <div>
                                            <p class="font-semibold text-sm text-slate-900 dark:text-slate-100">{{ $review->agency?->agency_name }}</p>
                                            <x-star-rating :rating="$review->rating" class="my-1" />
                                            <p class="text-xs text-slate-600 dark:text-slate-400 line-clamp-2">{{ $review->review_text }}</p>
                                        </div>
                                    </div>
                                    <x-status-pill :status="$review->status" />
                                </div>
                            @empty
                                <p class="text-xs text-slate-500 dark:text-slate-400">No reviews submitted.</p>
                            @endforelse
                        </div>
                    </div>

                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-3">Scam Reports</h3>
                        <div class="space-y-2.5">
                            @forelse($myReports as $report)
                                <div class="p-3 rounded-xl border border-slate-200 dark:border-slate-800 flex flex-wrap items-start justify-between gap-2">
                                    <div>
                                        <p class="font-semibold text-sm text-slate-900 dark:text-slate-100">{{ $report->agency?->agency_name }}</p>
                                        <p class="text-xs text-slate-600 dark:text-slate-400 mt-1 line-clamp-2">{{ $report->reason }}</p>
                                    </div>
                                    <x-status-pill :status="$report->status" />
                                </div>
                            @empty
                                <p class="text-xs text-slate-500 dark:text-slate-400">No scam reports submitted.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            @endif
        </section>
    </div>
@endsection
