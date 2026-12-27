@extends('layouts.app')

@section('title', 'Admin Control Overview — AgencyTrust BD')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">Admin Gatekeeper Overview</h1>
                <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Centralized verification, proof moderation, and anti-scam enforcement.</p>
            </div>
            <span class="inline-flex items-center px-3 py-1.5 rounded-xl bg-slate-900 dark:bg-slate-800 dark:border dark:border-slate-700 text-white text-xs font-bold">
                Pending Alerts: {{ $stats['pending_alerts'] }}
            </span>
        </div>

        <!-- Global Metrics -->
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 dark:text-slate-400">Registered Students</p>
                <p class="text-3xl font-bold text-slate-900 dark:text-slate-100 mt-1">{{ $stats['total_students'] }}</p>
            </div>
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 dark:text-slate-400">Registered Workers</p>
                <p class="text-3xl font-bold text-sky-700 dark:text-sky-400 mt-1">{{ $stats['total_workers'] }}</p>
            </div>
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 dark:text-slate-400">Registered Tourists</p>
                <p class="text-3xl font-bold text-amber-600 dark:text-amber-400 mt-1">{{ $stats['total_tourists'] }}</p>
            </div>
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 dark:text-slate-400">Verified Agencies</p>
                <p class="text-3xl font-bold text-emerald-700 dark:text-emerald-400 mt-1">{{ $stats['verified_agencies'] }}</p>
            </div>
            <div class="col-span-2 lg:col-span-1 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 dark:text-slate-400">Total Leads Matched</p>
                <p class="text-3xl font-bold text-indigo-700 dark:text-indigo-400 mt-1">{{ $stats['total_leads'] }}</p>
            </div>
        </div>

        <!-- Moderation Queues -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <a href="{{ route('admin.verifications.index') }}" class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm hover:border-emerald-400 dark:hover:border-emerald-600 transition-colors">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="font-bold text-slate-900 dark:text-slate-100">Agency Verification Queue</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 dark:bg-amber-950/60 text-amber-800 dark:text-amber-300">{{ $stats['pending_verifications'] }} Pending</span>
                </div>
                <p class="text-xs text-slate-600 dark:text-slate-400 mt-2">Inspect Trade License, Owner NID, Office Photo, BMET RL &amp; MoCAT docs before publishing.</p>
            </a>

            <a href="{{ route('admin.reviews.index') }}" class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm hover:border-emerald-400 dark:hover:border-emerald-600 transition-colors">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="font-bold text-slate-900 dark:text-slate-100">Review Moderation Queue</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 dark:bg-amber-950/60 text-amber-800 dark:text-amber-300">{{ $stats['pending_reviews'] }} Pending</span>
                </div>
                <p class="text-xs text-slate-600 dark:text-slate-400 mt-2">Verify private client Proof of Service receipts/visas and grant the Evidence Verified badge.</p>
            </a>

            <a href="{{ route('admin.reports.index') }}" class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm hover:border-rose-400 dark:hover:border-rose-600 transition-colors">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="font-bold text-slate-900 dark:text-slate-100">Scam Reports &amp; Trust Control</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-100 dark:bg-rose-950/60 text-rose-800 dark:text-rose-300">{{ $stats['pending_reports'] }} Pending</span>
                </div>
                <p class="text-xs text-slate-600 dark:text-slate-400 mt-2">Review complaints &amp; evidence; deduct Trust Score, suspend, or blacklist scam agencies.</p>
            </a>
        </div>

        <!-- Latest Queue Previews -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-slate-100">Pending Agency Approvals</h2>
                    <a href="{{ route('admin.verifications.index') }}" class="text-xs font-semibold text-emerald-700 dark:text-emerald-400 hover:underline">Open Queue &rarr;</a>
                </div>
                @forelse($latestPendingAgencies as $agency)
                    <div class="py-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-2">
                        <div>
                            <p class="font-bold text-sm text-slate-900 dark:text-slate-100">{{ $agency->agency_name }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ $agency->city ?? 'City N/A' }} • {{ $agency->user?->email }}</p>
                        </div>
                        <a href="{{ route('admin.verifications.index') }}" class="px-3 py-1.5 rounded-lg bg-slate-900 dark:bg-emerald-600 text-white text-xs font-semibold">Review</a>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 dark:text-slate-400 py-4 text-center">All agency submissions are reviewed.</p>
                @endforelse
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-slate-100">Pending Scam Reports</h2>
                    <a href="{{ route('admin.reports.index') }}" class="text-xs font-semibold text-rose-700 dark:text-rose-400 hover:underline">Open Queue &rarr;</a>
                </div>
                @forelse($latestPendingReports as $report)
                    <div class="py-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-2">
                        <div>
                            <p class="font-bold text-sm text-slate-900 dark:text-slate-100">{{ $report->agency?->agency_name }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Reported by {{ $report->reporter?->full_name }} • {{ $report->created_at->diffForHumans() }}</p>
                        </div>
                        <a href="{{ route('admin.reports.index') }}" class="px-3 py-1.5 rounded-lg bg-rose-600 text-white text-xs font-semibold">Inspect</a>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 dark:text-slate-400 py-4 text-center">No pending scam reports.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
