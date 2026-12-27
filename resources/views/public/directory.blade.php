@extends('layouts.app')

@section('title', 'Verified Agency Directory — AgencyTrust BD')
@section('meta_description', 'Browse Admin-approved study abroad, BMET work permit, and tourist visa agencies in Bangladesh. Filter by country, city, license, and live Trust Score.')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-slate-100">Verified Agency Directory</h1>
                <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Showing Admin-approved agencies only. Sorted by live Trust Score.</p>
            </div>
            @if(auth()->user()?->isWorker() && $filters['bmet_only'])
                <span class="inline-flex items-center px-3 py-1.5 rounded-xl bg-sky-50 dark:bg-sky-950/60 border border-sky-200 dark:border-sky-800 text-sky-800 dark:text-sky-300 text-xs font-semibold">
                    Worker Mode: Prioritizing BMET Verified Agencies
                </span>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Sidebar Filters -->
            <aside class="lg:col-span-1">
                <form method="GET" action="{{ route('agencies.index') }}" class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm space-y-4 lg:sticky lg:top-20">
                    <input type="hidden" name="filter_submitted" value="1">
                    <h2 class="font-bold text-slate-900 dark:text-slate-100 text-base">Filter Agencies</h2>

                    <div>
                        <label for="search" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Agency / BMET RL / Keyword</label>
                        <input id="search" type="text" name="search" value="{{ $filters['search'] }}" placeholder="Search name or RL no..."
                            class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label for="country" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Preferred Country</label>
                        <select id="country" name="country" class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="">All Countries</option>
                            @foreach($countries as $country)
                                <option value="{{ $country }}" @selected($filters['country'] === $country)>{{ $country }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="service" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Service Type</label>
                        <select id="service" name="service" class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="">All Services</option>
                            @foreach($services as $service)
                                <option value="{{ $service }}" @selected($filters['service'] === $service)>{{ $service }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="city" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">City</label>
                        <select id="city" name="city" class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="">All Cities</option>
                            @foreach($cities as $city)
                                <option value="{{ $city }}" @selected($filters['city'] === $city)>{{ $city }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="pt-2 border-t border-slate-100 dark:border-slate-800 space-y-2.5">
                        <label class="flex items-center gap-2.5 text-sm text-slate-700 dark:text-slate-300 cursor-pointer">
                            <input type="checkbox" name="verified_only" value="1" @checked($filters['verified_only'])
                                class="rounded border-slate-300 dark:border-slate-700 text-emerald-600 focus:ring-emerald-500">
                            <span>Verified Docs Only (+50%)</span>
                        </label>

                        <label class="flex items-center gap-2.5 text-sm text-slate-700 dark:text-slate-300 cursor-pointer">
                            <input type="checkbox" name="bmet_only" value="1" @checked($filters['bmet_only'])
                                class="rounded border-slate-300 dark:border-slate-700 text-sky-600 focus:ring-sky-500">
                            <span>BMET Verified Only</span>
                        </label>
                    </div>

                    <div class="pt-2 flex gap-2">
                        <button type="submit" class="flex-1 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
                            Apply Filters
                        </button>
                        <a href="{{ route('agencies.index', ['filter_submitted' => 1]) }}"
                            class="px-3 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800">
                            Reset
                        </a>
                    </div>
                </form>
            </aside>

            <!-- Results Grid -->
            <div class="lg:col-span-3 space-y-6">
                @if($agencies->isEmpty())
                    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 p-12 text-center">
                        <h3 class="text-lg font-bold text-slate-900 dark:text-slate-100">No matching verified agencies found</h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Try broadening your country, city, or BMET filter criteria.</p>
                        <a href="{{ route('agencies.index', ['filter_submitted' => 1]) }}"
                            class="inline-block mt-4 px-4 py-2 rounded-xl bg-slate-900 dark:bg-emerald-600 text-white text-sm font-semibold">
                            Clear All Filters
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                        @foreach($agencies as $agency)
                            <x-agency-card
                                :agency="$agency"
                                :isSaved="in_array($agency->agency_id, $savedAgencyIds, true)" />
                        @endforeach
                    </div>

                    <div>
                        {{ $agencies->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
