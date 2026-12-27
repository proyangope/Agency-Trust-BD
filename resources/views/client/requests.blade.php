@extends('layouts.app')

@section('title', 'My Sent Requests — AgencyTrust BD')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">My Sent Consultation Requests</h1>
                <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Live two-way status synced directly with each agency's lead tracker (Sent → Viewed → Contacted).</p>
            </div>
            <a href="{{ route('agencies.index') }}" class="px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700">
                Find More Agencies
            </a>
        </div>

        @if($leads->isEmpty())
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 p-12 text-center">
                <h3 class="text-lg font-bold text-slate-900 dark:text-slate-100">No consultation requests sent yet</h3>
                <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Open any verified agency profile and click "Request Free Consultation / Apply".</p>
                <a href="{{ route('agencies.index') }}" class="inline-block mt-4 px-5 py-2.5 rounded-xl bg-slate-900 dark:bg-emerald-600 dark:hover:bg-emerald-700 text-white text-sm font-semibold transition-colors">
                    Browse Agencies
                </a>
            </div>
        @else
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
                        <thead class="bg-slate-50 dark:bg-slate-800/60 text-xs uppercase text-slate-500 dark:text-slate-400">
                            <tr>
                                <th class="px-5 py-3.5 text-left font-bold">Agency</th>
                                <th class="px-5 py-3.5 text-left font-bold">Trust Score</th>
                                <th class="px-5 py-3.5 text-left font-bold">Live Status</th>
                                <th class="px-5 py-3.5 text-left font-bold">Timeline</th>
                                <th class="px-5 py-3.5 text-right font-bold">Direct Contact</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @foreach($leads as $lead)
                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <x-avatar :src="$lead->agency?->logo_url" :name="$lead->agency?->agency_name ?? 'Agency'" size="md" shape="square" />
                                            <div>
                                                <a href="{{ route('agencies.show', $lead->agency_id) }}" class="font-bold text-slate-900 dark:text-slate-100 hover:text-emerald-700 dark:hover:text-emerald-400">
                                                    {{ $lead->agency?->agency_name }}
                                                </a>
                                                <p class="text-xs text-slate-500 dark:text-slate-400">{{ $lead->agency?->city }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 font-bold text-emerald-700 dark:text-emerald-400">{{ $lead->agency?->trust_score }}%</td>
                                    <td class="px-5 py-4">
                                        @php
                                            $reqDarkMap = [
                                                'bg-sky-100 text-sky-800 border-sky-200' => 'dark:bg-sky-950/60 dark:text-sky-300 dark:border-sky-800',
                                                'bg-amber-100 text-amber-800 border-amber-200' => 'dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-800',
                                                'bg-emerald-100 text-emerald-800 border-emerald-200' => 'dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800',
                                            ];
                                            $reqBadge = $lead->status->badgeClasses();
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $reqBadge }} {{ $reqDarkMap[$reqBadge] ?? '' }}">
                                            {{ $lead->status->clientLabel() }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-xs text-slate-600 dark:text-slate-400 space-y-0.5">
                                        <p>Sent: {{ $lead->created_at->format('d M Y, h:i A') }}</p>
                                        @if($lead->viewed_at)
                                            <p>Viewed: {{ $lead->viewed_at->format('d M Y, h:i A') }}</p>
                                        @endif
                                        @if($lead->contacted_at)
                                            <p class="text-emerald-700 dark:text-emerald-400 font-semibold">Contacted: {{ $lead->contacted_at->format('d M Y, h:i A') }}</p>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-right space-x-2 whitespace-nowrap">
                                        @if($lead->agency?->whatsapp_url)
                                            <a href="{{ $lead->agency->whatsapp_url }}" target="_blank" rel="noopener noreferrer"
                                                class="inline-block px-3 py-1.5 rounded-lg bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 text-xs font-semibold hover:bg-emerald-100 dark:hover:bg-emerald-900/60">
                                                WhatsApp
                                            </a>
                                        @endif
                                        @if($lead->agency?->contact_phone)
                                            <a href="tel:{{ $lead->agency->contact_phone }}"
                                                class="inline-block px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-xs font-semibold hover:bg-slate-200 dark:hover:bg-slate-700">
                                                Call
                                            </a>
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
