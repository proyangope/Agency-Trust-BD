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
