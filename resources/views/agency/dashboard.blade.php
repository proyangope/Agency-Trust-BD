@extends('layouts.app')

@section('title', 'Agency Dashboard — AgencyTrust BD')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        <!-- Verification Status Banner -->
        @php
            $bannerClass = match($agency->status->value) {
                'APPROVED' => 'bg-emerald-50 dark:bg-emerald-950/40 border-emerald-200 dark:border-emerald-800/80 text-emerald-900 dark:text-emerald-200',
                'PENDING' => 'bg-amber-50 dark:bg-amber-950/40 border-amber-200 dark:border-amber-800/80 text-amber-900 dark:text-amber-200',
                default => 'bg-rose-50 dark:bg-rose-950/40 border-rose-200 dark:border-rose-800/80 text-rose-900 dark:text-rose-200',
            };
        @endphp
        <div class="rounded-2xl border p-5 {{ $bannerClass }} flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3.5">
                <x-avatar :src="$agency->logo_url" :name="$agency->agency_name" size="lg" shape="square" />
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h1 class="text-xl font-bold">{{ $agency->agency_name }}</h1>
                        <x-status-pill :status="$agency->status" />
                    </div>
                    <p class="text-sm mt-1 opacity-90">
                        @if($agency->isApproved())
                            Your agency is live in the public verified directory. Keep responding to leads promptly to maintain 100% Trust Score!
                        @elseif($agency->status->value === 'PENDING')
                            Your profile is hidden from public search until an Admin reviews your Trade License, Owner NID, and Office Photo.
                        @else
                            {{ $agency->rejection_reason ?? 'Account verification requires attention before public listing.' }}
                        @endif
                    </p>
                </div>
            </div>
            <a href="{{ route('agency.profile.edit') }}" class="px-4 py-2.5 rounded-xl bg-slate-900 dark:bg-emerald-600 text-white text-xs font-bold shrink-0 hover:bg-emerald-700 transition-colors">
                Edit Profile &amp; Upload Papers
            </a>
        </div>

        <!-- Quick Stats Grid -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 dark:text-slate-400">Active Leads (New/Viewed)</p>
                <p class="text-3xl font-bold text-slate-900 dark:text-slate-100 mt-1">{{ $stats['active_leads'] }}</p>
            </div>
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 dark:text-slate-400">Total Assessment Requests</p>
                <p class="text-3xl font-bold text-emerald-700 dark:text-emerald-400 mt-1">{{ $stats['assessment_requests'] }}</p>
            </div>
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 dark:text-slate-400">Average Rating</p>
                <p class="text-3xl font-bold text-amber-500 dark:text-amber-400 mt-1">{{ number_format($stats['average_rating'], 1) }} ★</p>
            </div>
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 dark:text-slate-400">Published Reviews</p>
                <p class="text-3xl font-bold text-slate-900 dark:text-slate-100 mt-1">{{ $stats['total_reviews'] }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Live Trust Score Meter & Formula -->
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-slate-100">Live Trust Score Meter</h2>
                    <span class="text-2xl font-extrabold text-emerald-700 dark:text-emerald-400">{{ $agency->trust_score }}%</span>
                </div>

                <x-trust-badge :agency="$agency" />

                <dl class="space-y-2 pt-3 border-t border-slate-100 dark:border-slate-800 text-xs">
                    <div class="flex justify-between">
                        <dt class="text-slate-600 dark:text-slate-400">Base Document Verification</dt>
                        <dd class="font-bold text-slate-900 dark:text-slate-100">+{{ $scoreBreakdown['base_docs'] }}% / 50%</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-600 dark:text-slate-400">Regulatory License (BMET/MoCAT)</dt>
                        <dd class="font-bold text-slate-900 dark:text-slate-100">+{{ $scoreBreakdown['regulatory'] }}% / 20%</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-600 dark:text-slate-400">Verified Positive Reviews</dt>
                        <dd class="font-bold text-slate-900 dark:text-slate-100">+{{ $scoreBreakdown['positive_reviews'] }}% / 20%</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-600 dark:text-slate-400">Lead Response Activity</dt>
                        <dd class="font-bold text-slate-900 dark:text-slate-100">+{{ $scoreBreakdown['lead_response'] }}% / 10%</dd>
                    </div>
                    @if($scoreBreakdown['penalty'] > 0)
                        <div class="flex justify-between text-rose-700 dark:text-rose-400">
                            <dt>Compliance / Scam Penalty</dt>
                            <dd class="font-bold">-{{ $scoreBreakdown['penalty'] }}%</dd>
                        </div>
                    @endif
                </dl>
            </div>

            <!-- Recent Incoming Leads -->
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-slate-100">Recent Incoming Leads</h2>
                    <a href="{{ route('agency.leads.index') }}" class="text-xs font-semibold text-emerald-700 dark:text-emerald-400 hover:underline">Manage All &rarr;</a>
                </div>

                @if($recentLeads->isEmpty())
                    <p class="text-sm text-slate-500 dark:text-slate-400 py-6 text-center">No consultation leads received yet.</p>
                @else
                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach($recentLeads as $lead)
                            <div class="py-3 flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-2.5">
                                    <x-avatar :src="$lead->client?->avatar_url" :name="$lead->client?->full_name ?? 'Client'" size="sm" :tone="$lead->client_type->value === 'WORKER' ? 'sky' : 'emerald'" />
                                    <div>
                                        <a href="{{ route('agency.leads.show', $lead) }}" class="font-semibold text-sm text-slate-900 dark:text-slate-100 hover:text-emerald-700 dark:hover:text-emerald-400">
                                            {{ $lead->client?->full_name }}
                                        </a>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $lead->client_type->value }} • {{ $lead->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <x-status-pill :status="$lead->status" />
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Notification Log -->
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-slate-100">
                        Notification Log
                        @if($unreadCount > 0)
                            <span class="ml-1 px-2 py-0.5 rounded-full bg-rose-100 dark:bg-rose-950/60 text-rose-700 dark:text-rose-300 text-xs">{{ $unreadCount }}</span>
                        @endif
                    </h2>
                    @if($unreadCount > 0)
                        <form method="POST" action="{{ route('agency.notifications.read') }}">
                            @csrf
                            <button type="submit" class="text-xs font-semibold text-emerald-700 dark:text-emerald-400 hover:underline">Mark all read</button>
                        </form>
                    @endif
                </div>

                @if($notifications->isEmpty())
                    <p class="text-sm text-slate-500 dark:text-slate-400 py-6 text-center">No notifications yet.</p>
                @else
                    <div class="space-y-2.5 max-h-80 overflow-y-auto">
                        @foreach($notifications as $notification)
                            <div class="p-3 rounded-xl border {{ $notification->read_at ? 'bg-white dark:bg-slate-800/70 border-slate-200 dark:border-slate-700' : 'bg-emerald-50/50 dark:bg-emerald-950/40 border-emerald-200 dark:border-emerald-800/80' }}">
                                <p class="text-xs font-bold text-slate-900 dark:text-slate-100">{{ $notification->data['title'] ?? 'Notification' }}</p>
                                <p class="text-xs text-slate-600 dark:text-slate-300 mt-0.5">{{ $notification->data['message'] ?? '' }}</p>
                                <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
