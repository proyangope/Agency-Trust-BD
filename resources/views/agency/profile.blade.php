@extends('layouts.app')

@section('title', 'Agency Profile & License Setup — AgencyTrust BD')

@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">Profile &amp; License Setup</h1>
                <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Public business details appear in search; verification papers remain confidential to Admins only.</p>
            </div>
            <x-status-pill :status="$agency->status" />
        </div>

        <form method="POST" action="{{ route('agency.profile.update') }}" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

            <!-- A. Public Business Info -->
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-5">
                <h2 class="text-lg font-bold text-slate-900 dark:text-slate-100 border-b border-slate-100 dark:border-slate-800 pb-2">A. Public Business Information</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Agency Name *</label>
                        <input type="text" name="agency_name" value="{{ old('agency_name', $agency->agency_name) }}" required
                            class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">City *</label>
                        <select name="city" required class="w-full rounded-xl border-slate-300 text-sm">
                            <option value="">Select City</option>
                            @foreach($cities as $city)
                                <option value="{{ $city }}" @selected(old('city', $agency->city) === $city)>{{ $city }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">WhatsApp Number *</label>
                        <input type="text" name="whatsapp_no" value="{{ old('whatsapp_no', $agency->whatsapp_no) }}" required
                            class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Official Phone Number *</label>
                        <input type="text" name="phone_no" value="{{ old('phone_no', $agency->phone_no) }}" required
                            class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Office Address *</label>
                        <input type="text" name="office_address" value="{{ old('office_address', $agency->office_address) }}" required
                            class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Google Maps Link</label>
                        <input type="url" name="google_maps_url" value="{{ old('google_maps_url', $agency->google_maps_url) }}" placeholder="https://maps.google.com/..."
                            class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Agency Logo (JPG/PNG/WEBP, max 2MB)</label>
                        <div class="flex items-start gap-3">
                            <div id="agency-logo-preview-slot" class="shrink-0">
                                <x-avatar :src="$agency->logo_url" :name="$agency->agency_name" size="lg" shape="square" />
                            </div>
                            <div class="flex-1 min-w-0">
                                <input type="file" name="logo" accept="image/*"
                                    data-file-preview data-preview-slot="#agency-logo-preview-slot" data-preview-size="h-12 w-12" data-preview-shape="square"
                                    class="w-full text-sm text-slate-600 dark:text-slate-300 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-slate-100 dark:file:bg-slate-800 dark:file:text-slate-200 file:font-semibold">
                            </div>
                        </div>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">About Your Agency</label>
                        <textarea name="description" rows="3" class="w-full rounded-xl border-slate-300 text-sm">{{ old('description', $agency->description) }}</textarea>
                    </div>
                </div>

                @php
                    $selectedServices = old('services', $agency->services ?? []);
                    $selectedCountries = old('target_countries', $agency->target_countries ?? []);
                @endphp

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-2">Services Offered *</label>
                    <div class="flex flex-wrap gap-4">
                        @foreach($services as $service)
                            <label class="inline-flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300">
                                <input type="checkbox" name="services[]" value="{{ $service }}" @checked(in_array($service, $selectedServices, true))
                                    class="rounded border-slate-300 dark:border-slate-700 text-emerald-600 focus:ring-emerald-500">
                                <span>{{ $service }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-2">Target Countries *</label>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                        @foreach($countries as $country)
                            <label class="inline-flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300">
                                <input type="checkbox" name="target_countries[]" value="{{ $country }}" @checked(in_array($country, $selectedCountries, true))
                                    class="rounded border-slate-300 dark:border-slate-700 text-emerald-600 focus:ring-emerald-500">
                                <span>{{ $country }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- B. Confidential Verification Documents -->
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-5">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 dark:text-slate-100">B. Confidential Verification Documents (Admin-Only Private Storage)</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Uploaded documents are stored outside public web access and inspected exclusively by Admins.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @foreach([
                        ['field' => 'trade_license_doc', 'label' => 'Trade License (+50% Base Docs)'],
                        ['field' => 'owner_nid_doc', 'label' => 'Owner NID (+50% Base Docs)'],
                        ['field' => 'office_photo_doc', 'label' => 'Office Signboard / Utility Photo (+50% Base Docs)'],
                    ] as $doc)
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <label class="text-xs font-bold text-slate-800 dark:text-slate-200">{{ $doc['label'] }}</label>
                                <span class="text-[11px] font-semibold {{ filled($agency->{$doc['field']}) ? 'text-emerald-700 dark:text-emerald-400' : 'text-amber-700 dark:text-amber-400' }}">
                                    {{ filled($agency->{$doc['field']}) ? '✓ Uploaded (Private)' : 'Not uploaded' }}
                                </span>
                            </div>
                            <input type="file" name="{{ $doc['field'] }}" accept=".pdf,.jpg,.jpeg,.png" data-file-preview
                                class="w-full text-xs text-slate-600 dark:text-slate-300 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-white dark:file:bg-slate-900 file:border file:border-slate-300 dark:file:border-slate-700 dark:file:text-slate-200 file:font-semibold">
                        </div>
                    @endforeach
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-2 border-t border-slate-100 dark:border-slate-800">
                    <div class="p-4 rounded-xl bg-sky-50/50 dark:bg-sky-950/30 border border-sky-200 dark:border-sky-800/70 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-sky-900 dark:text-sky-300">BMET RL License (Work Permit +20%)</span>
                            <span class="text-[11px] font-semibold {{ filled($agency->bmet_rl_doc) ? 'text-emerald-700 dark:text-emerald-400' : 'text-slate-500 dark:text-slate-400' }}">
                                {{ filled($agency->bmet_rl_doc) ? '✓ Uploaded' : 'Optional' }}
                            </span>
                        </div>
                        <input type="text" name="bmet_rl_no" value="{{ old('bmet_rl_no', $agency->bmet_rl_no) }}" placeholder="e.g., RL-1482"
                            class="w-full rounded-xl border-slate-300 text-sm">
                        <input type="file" name="bmet_rl_doc" accept=".pdf,.jpg,.jpeg,.png" data-file-preview
                            class="w-full text-xs text-slate-600 dark:text-slate-300 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-white dark:file:bg-slate-900 dark:file:text-slate-200 file:font-semibold">
                    </div>

                    <div class="p-4 rounded-xl bg-indigo-50/50 dark:bg-indigo-950/30 border border-indigo-200 dark:border-indigo-800/70 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-indigo-900 dark:text-indigo-300">MoCAT / ATAB Registration (Tourist/Study +20%)</span>
                            <span class="text-[11px] font-semibold {{ filled($agency->mocat_atab_doc) ? 'text-emerald-700 dark:text-emerald-400' : 'text-slate-500 dark:text-slate-400' }}">
                                {{ filled($agency->mocat_atab_doc) ? '✓ Uploaded' : 'Optional' }}
                            </span>
                        </div>
                        <input type="text" name="mocat_atab_no" value="{{ old('mocat_atab_no', $agency->mocat_atab_no) }}" placeholder="e.g., ATAB-4419"
                            class="w-full rounded-xl border-slate-300 text-sm">
                        <input type="file" name="mocat_atab_doc" accept=".pdf,.jpg,.jpeg,.png" data-file-preview
                            class="w-full text-xs text-slate-600 dark:text-slate-300 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-white dark:file:bg-slate-900 dark:file:text-slate-200 file:font-semibold">
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('agency.dashboard') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-sm font-semibold hover:bg-slate-50 dark:hover:bg-slate-800">Cancel</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow">
                    Save Business Info &amp; Submit Documents
                </button>
            </div>
        </form>
    </div>
@endsection
