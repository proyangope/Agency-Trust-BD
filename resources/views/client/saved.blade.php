@extends('layouts.app')

@section('title', 'Saved Agencies — AgencyTrust BD')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">Saved / Shortlisted Agencies</h1>
                <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Compare your bookmarked verified agencies side by side.</p>
            </div>
            <a href="{{ route('agencies.index') }}" class="px-4 py-2 rounded-xl bg-slate-900 dark:bg-emerald-600 dark:hover:bg-emerald-700 text-white text-sm font-semibold transition-colors">
                Browse Directory
            </a>
        </div>

        @if($savedAgencies->isEmpty())
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 p-12 text-center">
                <h3 class="text-lg font-bold text-slate-900 dark:text-slate-100">No agencies bookmarked yet</h3>
                <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Click the bookmark icon on any verified agency card to save it here.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($savedAgencies as $agency)
                    <x-agency-card :agency="$agency" :isSaved="true" />
                @endforeach
            </div>

            <div>{{ $savedAgencies->links() }}</div>
        @endif
    </div>
@endsection
