@extends('layouts.app')

@section('title', 'Incoming Leads & Tracker — AgencyTrust BD')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">Incoming Leads &amp; Quick Action Tracker</h1>
                <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Marking leads as Contacted syncs immediately to the client's dashboard and boosts your Trust Score (+10%).</p>
            </div>

            <form method="GET" action="{{ route('agency.leads.index') }}" class="flex flex-wrap gap-2">
                <select name="status" class="rounded-xl border-slate-300 text-sm">
                    <option value="">All Statuses</option>
                    <option value="NEW" @selected($statusFilter === 'NEW')>New</option>
                    <option value="VIEWED" @selected($statusFilter === 'VIEWED')>Viewed</option>
                    <option value="CONTACTED" @selected($statusFilter === 'CONTACTED')>Contacted</option>
                </select>
                <select name="client_type" class="rounded-xl border-slate-300 text-sm">
                    <option value="">All Client Types</option>
                    <option value="STUDENT" @selected($typeFilter === 'STUDENT')>Student</option>
                    <option value="WORKER" @selected($typeFilter === 'WORKER')>Worker</option>
                    <option value="TOURIST" @selected($typeFilter === 'TOURIST')>Tourist</option>
                </select>
                <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 dark:bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">Filter</button>
            </form>
        </div>

        @if($leads->isEmpty())
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 p-12 text-center text-slate-500 dark:text-slate-400">
                No leads match the selected filter.
            </div>
        @else
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
                        <thead class="bg-slate-50 dark:bg-slate-800/60 text-xs uppercase text-slate-500 dark:text-slate-400">
                            <tr>
                                <th class="px-5 py-3.5 text-left font-bold">Applicant</th>
                                <th class="px-5 py-3.5 text-left font-bold">Type</th>
                                <th class="px-5 py-3.5 text-left font-bold">Destination / Skill</th>
                                <th class="px-5 py-3.5 text-left font-bold">Status</th>
                                <th class="px-5 py-3.5 text-right font-bold">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @foreach($leads as $lead)
                                @php $snap = $lead->profile_snapshot ?? []; @endphp
                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <x-avatar :src="$lead->client?->avatar_url" :name="$lead->client?->full_name ?? 'Client'" size="sm" :tone="$lead->client_type->value === 'WORKER' ? 'sky' : 'emerald'" />
                                            <div>
                                                <p class="font-bold text-slate-900 dark:text-slate-100">{{ $lead->client?->full_name }}</p>
                                                <p class="text-xs text-slate-500 dark:text-slate-400">{{ $lead->client?->phone }} • {{ $lead->created_at->format('d M Y') }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4">
                                        @php
                                            $badgeClass = match($lead->client_type->value) {
                                                'STUDENT' => 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-300',
                                                'TOURIST' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300',
                                                default => 'bg-sky-50 text-sky-700 dark:bg-sky-950/60 dark:text-sky-300',
                                            };
                                        @endphp
                                        <span class="px-2 py-0.5 rounded-md text-xs font-semibold {{ $badgeClass }}">
                                            {{ $lead->client_type->value }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-xs text-slate-700 dark:text-slate-300">
                                        @if($lead->client_type->value === 'STUDENT')
                                            <strong>{{ $snap['target_country'] ?? 'N/A' }}</strong> • {{ $snap['intended_major'] ?? '' }}
                                        @elseif($lead->client_type->value === 'TOURIST')
                                            <strong>{{ $snap['preferred_country'] ?? 'N/A' }}</strong> • {{ $snap['trip_purpose'] ?? '' }}
                                        @else
                                            <strong>{{ $snap['preferred_country'] ?? 'N/A' }}</strong> • {{ $snap['job_skill'] ?? '' }}
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        <x-status-pill :status="$lead->status" />
                                    </td>
                                    <td class="px-5 py-4 text-right space-x-2 whitespace-nowrap">
                                        <a href="{{ route('agency.leads.show', $lead) }}"
                                            class="inline-block px-3 py-1.5 rounded-lg border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-xs font-semibold hover:bg-slate-100 dark:hover:bg-slate-800">
                                            View Details
                                        </a>
                                        @if($lead->status->value !== 'CONTACTED')
                                            <form method="POST" action="{{ route('agency.leads.status', $lead) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="CONTACTED">
                                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                                                    Mark as Contacted
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div>{{ $leads->links() }}</div>
        @endif
    </div>
@endsection
