@extends('layouts.app')

@section('title', 'Admin Control Overview — AgencyTrust BD')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Admin Gatekeeper Overview</h1>
                <p class="text-sm text-slate-600 mt-1">Centralized verification, proof moderation, and anti-scam enforcement.</p>
            </div>
            <span class="inline-flex items-center px-3 py-1.5 rounded-xl bg-slate-900 text-white text-xs font-bold">
                Pending Alerts: {{ $stats['pending_alerts'] }}
            </span>
        </div>

        <!-- Global Metrics -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500">Registered Students</p>
                <p class="text-3xl font-bold text-slate-900 mt-1">{{ $stats['total_students'] }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500">Registered Workers</p>
                <p class="text-3xl font-bold text-sky-700 mt-1">{{ $stats['total_workers'] }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500">Verified Agencies</p>
                <p class="text-3xl font-bold text-emerald-700 mt-1">{{ $stats['verified_agencies'] }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500">Total Leads Matched</p>
                <p class="text-3xl font-bold text-indigo-700 mt-1">{{ $stats['total_leads'] }}</p>
            </div>
        </div>

        <!-- Moderation Queues -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <a href="{{ route('admin.verifications.index') }}" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:border-emerald-400 transition-colors">
                <div class="flex items-center justify-between">
                    <h2 class="font-bold text-slate-900">Agency Verification Queue</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">{{ $stats['pending_verifications'] }} Pending</span>
                </div>
                <p class="text-xs text-slate-600 mt-2">Inspect Trade License, Owner NID, Office Photo, BMET RL &amp; MoCAT docs before publishing.</p>
            </a>

            <a href="{{ route('admin.reviews.index') }}" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:border-emerald-400 transition-colors">
                <div class="flex items-center justify-between">
                    <h2 class="font-bold text-slate-900">Review Moderation Queue</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">{{ $stats['pending_reviews'] }} Pending</span>
                </div>
                <p class="text-xs text-slate-600 mt-2">Verify private client Proof of Service receipts/visas and grant the Evidence Verified badge.</p>
            </a>

            <a href="{{ route('admin.reports.index') }}" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:border-rose-400 transition-colors">
                <div class="flex items-center justify-between">
                    <h2 class="font-bold text-slate-900">Scam Reports &amp; Trust Control</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-100 text-rose-800">{{ $stats['pending_reports'] }} Pending</span>
                </div>
                <p class="text-xs text-slate-600 mt-2">Review complaints &amp; evidence; deduct Trust Score, suspend, or blacklist scam agencies.</p>
            </a>
        </div>

        <!-- Latest Queue Previews -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900">Pending Agency Approvals</h2>
                    <a href="{{ route('admin.verifications.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline">Open Queue &rarr;</a>
                </div>
                @forelse($latestPendingAgencies as $agency)
                    <div class="py-3 border-t border-slate-100 flex items-center justify-between gap-2">
                        <div>
                            <p class="font-bold text-sm text-slate-900">{{ $agency->agency_name }}</p>
                            <p class="text-xs text-slate-500">{{ $agency->city ?? 'City N/A' }} • {{ $agency->user?->email }}</p>
                        </div>
                        <a href="{{ route('admin.verifications.index') }}" class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-semibold">Review</a>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 py-4 text-center">All agency submissions are reviewed.</p>
                @endforelse
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900">Pending Scam Reports</h2>
                    <a href="{{ route('admin.reports.index') }}" class="text-xs font-semibold text-rose-700 hover:underline">Open Queue &rarr;</a>
                </div>
                @forelse($latestPendingReports as $report)
                    <div class="py-3 border-t border-slate-100 flex items-center justify-between gap-2">
                        <div>
                            <p class="font-bold text-sm text-slate-900">{{ $report->agency?->agency_name }}</p>
                            <p class="text-xs text-slate-500">Reported by {{ $report->reporter?->full_name }} • {{ $report->created_at->diffForHumans() }}</p>
                        </div>
                        <a href="{{ route('admin.reports.index') }}" class="px-3 py-1.5 rounded-lg bg-rose-600 text-white text-xs font-semibold">Inspect</a>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 py-4 text-center">No pending scam reports.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
