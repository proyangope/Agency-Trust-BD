@extends('layouts.app')

@section('title', 'Platform Audit Log — Admin Portal')

@section('content')
    @php
        $tabs = [
            'all' => 'All',
            'registrations' => 'Registrations',
            'applications' => 'Applications',
            'reviews' => 'Reviews',
            'scam_reports' => 'Scam Reports',
        ];
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <!-- Page Header -->
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">Platform Audit Log</h1>
            <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
                Read-only chronological record of registrations, consultation applications/leads, reviews, and scam reports across AgencyTrust BD.
            </p>
        </div>

        <!-- Top Summary Counters -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 dark:text-slate-400">Total Registrations</p>
                <p class="text-3xl font-bold text-slate-900 dark:text-slate-100 mt-1">{{ $summary['total_registrations'] }}</p>
                <p class="text-[11px] text-slate-600 dark:text-slate-400 mt-2 leading-relaxed">
                    Students: <strong>{{ $summary['students'] }}</strong> &middot;
                    Workers: <strong>{{ $summary['workers'] }}</strong> &middot;
                    Tourists: <strong>{{ $summary['tourists'] }}</strong> &middot;
                    Agencies: <strong>{{ $summary['agencies'] }}</strong>
                </p>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 dark:text-slate-400">Applications / Leads</p>
                <p class="text-3xl font-bold text-sky-700 dark:text-sky-400 mt-1">{{ $summary['total_applications'] }}</p>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-2">Client consultation requests sent to agencies</p>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 dark:text-slate-400">Total Reviews</p>
                <p class="text-3xl font-bold text-emerald-700 dark:text-emerald-400 mt-1">{{ $summary['total_reviews'] }}</p>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-2">Approved, pending &amp; rejected review records</p>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 dark:text-slate-400">Scam Reports</p>
                <p class="text-3xl font-bold text-rose-600 dark:text-rose-400 mt-1">{{ $summary['total_scam_reports'] }}</p>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-2">Total fraud &amp; misconduct complaints filed</p>
            </div>
        </div>

        <!-- Filter Tabs & Search -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm space-y-4">
            <div class="flex flex-wrap items-center gap-2" role="navigation" aria-label="Filter audit log by activity type">
                @foreach($tabs as $tabKey => $tabLabel)
                    <a href="{{ route('admin.audit-log.index', array_filter(['type' => $tabKey !== 'all' ? $tabKey : null, 'search' => $search !== '' ? $search : null])) }}"
                        class="px-3.5 py-1.5 rounded-xl text-xs font-semibold border transition-colors {{ $type === $tabKey ? 'bg-slate-900 dark:bg-emerald-600 text-white border-slate-900 dark:border-emerald-600' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 border-slate-300 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                        {{ $tabLabel }}
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('admin.audit-log.index') }}" class="flex flex-col sm:flex-row gap-2.5 pt-2 border-t border-slate-100 dark:border-slate-800">
                @if($type !== 'all')
                    <input type="hidden" name="type" value="{{ $type }}">
                @endif
                <div class="flex-1">
                    <label for="audit-log-search" class="sr-only">Search by user name, email, or agency name</label>
                    <input id="audit-log-search" type="text" name="search" value="{{ $search }}"
                        placeholder="Search by user name, email, or agency name..."
                        class="w-full rounded-xl border-slate-300 dark:border-slate-700 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 dark:bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
                        Search
                    </button>
                    @if($type !== 'all' || $search !== '')
                        <a href="{{ route('admin.audit-log.index') }}" class="px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Chronological Activity Table -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
            @if($activities->isEmpty())
                <div class="p-12 text-center space-y-2">
                    <h2 class="text-base font-bold text-slate-900 dark:text-slate-100">No matching activity records found.</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Try switching the filter tab or clearing your search query.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
                        <thead class="bg-slate-50 dark:bg-slate-800/70 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            <tr>
                                <th class="px-5 py-3.5">Type</th>
                                <th class="px-5 py-3.5">User / Actor</th>
                                <th class="px-5 py-3.5">Target Agency</th>
                                <th class="px-5 py-3.5">Details</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="px-5 py-3.5">Timestamp</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-slate-700 dark:text-slate-300">
                            @foreach($activities as $item)
                                <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $item['type_classes'] }}">
                                            {{ $item['type_label'] }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="font-semibold text-slate-900 dark:text-slate-100">{{ $item['actor_name'] }}</span>
                                            @if(!empty($item['role_label']))
                                                <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300">
                                                    {{ $item['role_label'] }}
                                                </span>
                                            @endif
                                        </div>
                                        @if(!empty($item['actor_email']))
                                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $item['actor_email'] }}</p>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-xs font-medium text-slate-800 dark:text-slate-200 whitespace-nowrap">
                                        {{ $item['agency_name'] ?: '—' }}
                                    </td>
                                    <td class="px-5 py-4 text-xs text-slate-700 dark:text-slate-300 max-w-xs">
                                        <p class="{{ !empty($item['details_sub']) ? 'font-medium text-slate-800 dark:text-slate-200' : '' }}">{{ $item['details'] }}</p>
                                        @if(!empty($item['details_sub']))
                                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400 leading-snug" title="{{ $item['details_full'] }}">
                                                {{ $item['details_sub'] }}
                                            </p>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        @php
                                            $auditStatusDarkMap = [
                                                'bg-emerald-100 text-emerald-800 border-emerald-200' => 'dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800',
                                                'bg-amber-100 text-amber-800 border-amber-200' => 'dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-800',
                                                'bg-sky-100 text-sky-800 border-sky-200' => 'dark:bg-sky-950/60 dark:text-sky-300 dark:border-sky-800',
                                                'bg-rose-100 text-rose-800 border-rose-200' => 'dark:bg-rose-950/60 dark:text-rose-300 dark:border-rose-800',
                                                'bg-slate-100 text-slate-700 border-slate-200' => 'dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700',
                                                'bg-indigo-100 text-indigo-800 border-indigo-200' => 'dark:bg-indigo-950/60 dark:text-indigo-300 dark:border-indigo-800',
                                            ];
                                            $auditStatusRaw = $item['status_classes'];
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $auditStatusRaw }} {{ $auditStatusDarkMap[$auditStatusRaw] ?? '' }}">
                                            {{ $item['status_label'] }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-xs text-slate-500 dark:text-slate-400 whitespace-nowrap">
                                        {{ $item['timestamp']?->format('d M Y, h:i A') ?? '—' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($activities->hasPages())
                    <div class="px-5 py-4 border-t border-slate-100 dark:border-slate-800">
                        {{ $activities->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
@endsection
