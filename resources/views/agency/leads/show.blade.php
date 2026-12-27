@extends('layouts.app')

@section('title', 'Lead Details — AgencyTrust BD')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <a href="{{ route('agency.leads.index') }}" class="text-xs font-semibold text-emerald-700 dark:text-emerald-400 hover:underline">&larr; Back to Incoming Leads</a>
                <div class="flex items-center gap-3 mt-1.5">
                    <x-avatar :src="$lead->client?->avatar_url" :name="$lead->client?->full_name ?? 'Client'" size="lg" :tone="$lead->client_type->value === 'WORKER' ? 'sky' : 'emerald'" />
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">{{ $lead->client?->full_name }}</h1>
                        <p class="text-sm text-slate-600 dark:text-slate-400">{{ $lead->client_type->label() }} • Received {{ $lead->created_at->format('d M Y, h:i A') }}</p>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <x-status-pill :status="$lead->status" />
                @if($lead->status->value !== 'CONTACTED')
                    <form method="POST" action="{{ route('agency.leads.status', $lead) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="CONTACTED">
                        <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow">
                            Mark as Contacted
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pb-5 border-b border-slate-100 dark:border-slate-800 text-sm">
                <div>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Phone Number</p>
                    <p class="font-bold text-slate-900 dark:text-slate-100">{{ $snapshot['phone'] ?? $lead->client?->phone }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Email</p>
                    <p class="font-bold text-slate-900 dark:text-slate-100">{{ $snapshot['email'] ?? $lead->client?->email }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Passport Status</p>
                    <p class="font-bold text-slate-900 dark:text-slate-100">{{ $snapshot['passport_status'] ?? 'N/A' }}</p>
                </div>
            </div>

            @if($lead->client_type->value === 'STUDENT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm text-slate-900 dark:text-slate-100">
                    <div><span class="text-xs text-slate-500 dark:text-slate-400 block">Target Country</span><strong>{{ $snapshot['target_country'] ?? 'N/A' }}</strong></div>
                    <div><span class="text-xs text-slate-500 dark:text-slate-400 block">Expected Intake</span><strong>{{ $snapshot['expected_intake'] ?? 'N/A' }}</strong></div>
                    <div><span class="text-xs text-slate-500 dark:text-slate-400 block">Intended Major</span><strong>{{ $snapshot['intended_major'] ?? 'N/A' }}</strong></div>
                    <div><span class="text-xs text-slate-500 dark:text-slate-400 block">Budget (BDT)</span><strong>{{ isset($snapshot['budget']) ? number_format((int) $snapshot['budget']) : 'N/A' }}</strong></div>
                    <div><span class="text-xs text-slate-500 dark:text-slate-400 block">Funding Interest</span><strong>{{ $snapshot['funding_interest'] ?? 'N/A' }}</strong></div>
                    <div><span class="text-xs text-slate-500 dark:text-slate-400 block">Latest Degree &amp; Institution</span><strong>{{ $snapshot['latest_degree'] ?? '' }} — {{ $snapshot['institution_name'] ?? 'N/A' }}</strong></div>
                    <div><span class="text-xs text-slate-500 dark:text-slate-400 block">SSC / HSC GPA</span><strong>SSC: {{ $snapshot['ssc_gpa'] ?? '-' }} / HSC: {{ $snapshot['hsc_gpa'] ?? '-' }}</strong></div>
                    <div><span class="text-xs text-slate-500 dark:text-slate-400 block">Honours CGPA / Grad Year</span><strong>{{ $snapshot['cgpa'] ?? 'N/A' }} ({{ $snapshot['graduation_year'] ?? '-' }})</strong></div>
                    <div><span class="text-xs text-slate-500 dark:text-slate-400 block">English Proficiency</span><strong>{{ $snapshot['english_test_type'] ?? 'N/A' }} {{ $snapshot['ielts_score'] ?? '' }} ({{ $snapshot['moi_status'] ?? '' }})</strong></div>
                    <div><span class="text-xs text-slate-500 dark:text-slate-400 block">Study Gap / Occupation</span><strong>{{ $snapshot['study_gap'] ?? 'N/A' }} • {{ $snapshot['current_occupation'] ?? 'N/A' }}</strong></div>
                    <div class="sm:col-span-2"><span class="text-xs text-slate-500 dark:text-slate-400 block">Current City / Address</span><strong>{{ $snapshot['current_city'] ?? 'N/A' }}</strong></div>
                    @if(!empty($snapshot['additional_notes']))
                        <div class="sm:col-span-2 bg-slate-50 dark:bg-slate-800/60 p-3 rounded-xl border border-slate-200 dark:border-slate-700">
                            <span class="text-xs text-slate-500 dark:text-slate-400 block mb-1">Additional Notes</span>
                            <p class="text-slate-800 dark:text-slate-200">{{ $snapshot['additional_notes'] }}</p>
                        </div>
                    @endif
                </div>
            @elseif($lead->client_type->value === 'TOURIST')
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm text-slate-900 dark:text-slate-100">
                    <div><span class="text-xs text-slate-500 dark:text-slate-400 block">Preferred Country</span><strong>{{ $snapshot['preferred_country'] ?? 'N/A' }}</strong></div>
                    <div><span class="text-xs text-slate-500 dark:text-slate-400 block">Travel Month</span><strong>{{ $snapshot['travel_month'] ?? 'N/A' }}</strong></div>
                    <div><span class="text-xs text-slate-500 dark:text-slate-400 block">Trip Purpose</span><strong>{{ $snapshot['trip_purpose'] ?? 'N/A' }}</strong></div>
                    <div><span class="text-xs text-slate-500 dark:text-slate-400 block">Budget (BDT)</span><strong>{{ !empty($snapshot['budget']) ? '৳ ' . number_format((float) $snapshot['budget']) : 'N/A' }}</strong></div>
                </div>
                @if(!empty($snapshot['additional_notes']))
                    <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-800 text-sm">
                        <span class="text-xs text-slate-500 dark:text-slate-400 block">Additional Travel Notes</span>
                        <p class="text-slate-700 dark:text-slate-300 mt-1">{{ $snapshot['additional_notes'] }}</p>
                    </div>
                @endif
            @else
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm text-slate-900 dark:text-slate-100">
                    <div><span class="text-xs text-slate-500 dark:text-slate-400 block">Preferred Country</span><strong>{{ $snapshot['preferred_country'] ?? 'N/A' }}</strong></div>
                    <div><span class="text-xs text-slate-500 dark:text-slate-400 block">Job Skill / Category</span><strong>{{ $snapshot['job_skill'] ?? 'N/A' }}</strong></div>
                    <div><span class="text-xs text-slate-500 dark:text-slate-400 block">Experience</span><strong>{{ $snapshot['experience'] ?? 'N/A' }}</strong></div>
                </div>
            @endif
        </div>
    </div>
@endsection
