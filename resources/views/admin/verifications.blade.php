@extends('layouts.app')

@section('title', 'Agency Verification Queue — Admin Portal')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">Agency Verification Queue</h1>
                <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Inspect confidential licenses privately before publishing agencies to the directory.</p>
            </div>

            <div class="flex flex-wrap gap-1.5">
                @foreach($statuses as $statusOption)
                    <a href="{{ route('admin.verifications.index', ['status' => $statusOption->value]) }}"
                        class="px-3 py-1.5 rounded-xl text-xs font-semibold border {{ $statusFilter === $statusOption->value ? 'bg-slate-900 dark:bg-emerald-600 text-white border-slate-900 dark:border-emerald-600' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 border-slate-300 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                        {{ $statusOption->value }}
                    </a>
                @endforeach
                <a href="{{ route('admin.verifications.index', ['status' => 'ALL']) }}"
                    class="px-3 py-1.5 rounded-xl text-xs font-semibold border {{ $statusFilter === 'ALL' ? 'bg-slate-900 dark:bg-emerald-600 text-white border-slate-900 dark:border-emerald-600' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 border-slate-300 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                    ALL
                </a>
            </div>
        </div>

        @if($agencies->isEmpty())
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 p-12 text-center text-slate-500 dark:text-slate-400">
                No agencies found under status {{ $statusFilter }}.
            </div>
        @else
            <div class="space-y-6">
                @foreach($agencies as $agency)
                    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-5" x-data="{ showReject: false }">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                            <div>
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <h2 class="text-lg font-bold text-slate-900 dark:text-slate-100">{{ $agency->agency_name }}</h2>
                                    <x-status-pill :status="$agency->status" />
                                    <span class="px-2.5 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-bold">
                                        Trust Score: {{ $agency->trust_score }}%
                                    </span>
                                </div>
                                <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">
                                    Owner: {{ $agency->user?->full_name }} ({{ $agency->user?->email }}, {{ $agency->user?->phone }}) • {{ $agency->city }}
                                </p>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                    Services: {{ implode(', ', $agency->services ?? []) ?: 'N/A' }} |
                                    BMET RL: <strong>{{ $agency->bmet_rl_no ?: 'N/A' }}</strong> |
                                    MoCAT/ATAB: <strong>{{ $agency->mocat_atab_no ?: 'N/A' }}</strong>
                                </p>
                            </div>
                        </div>

                        <!-- Confidential Private Document Links (Admin-Only) -->
                        <div class="bg-slate-50 dark:bg-slate-800/60 rounded-xl border border-slate-200 dark:border-slate-700 p-4">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2.5">Private Verification Files (Admin Viewer)</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach([
                                    'trade_license_doc' => 'Trade License',
                                    'owner_nid_doc' => 'Owner NID',
                                    'office_photo_doc' => 'Office Photo',
                                    'bmet_rl_doc' => 'BMET RL Doc',
                                    'mocat_atab_doc' => 'MoCAT/ATAB Doc',
                                ] as $field => $label)
                                    @if(filled($agency->{$field}))
                                        <a href="{{ route('admin.documents.show', ['type' => 'agency', 'id' => $agency->agency_id, 'field' => $field]) }}"
                                            data-admin-doc-preview
                                            data-doc-title="{{ $label }} — {{ $agency->agency_name }}"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-xs font-semibold text-slate-800 dark:text-slate-200 hover:border-emerald-500 hover:text-emerald-700 dark:hover:text-emerald-400">
                                            View {{ $label }}
                                        </a>
                                    @else
                                        <span class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-400 dark:text-slate-500 text-xs">
                                            {{ $label }}: Missing
                                        </span>
                                    @endif
                                @endforeach
                            </div>
                        </div>

                        <!-- Approve & Reject Controls -->
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pt-2 border-t border-slate-100 dark:border-slate-800">
                            <form method="POST" action="{{ route('admin.verifications.approve', $agency) }}" class="flex flex-wrap items-center gap-4">
                                @csrf
                                <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 dark:text-slate-300">
                                    <input type="hidden" name="verify_base_docs" value="0">
                                    <input type="checkbox" name="verify_base_docs" value="1" @checked($agency->base_docs_verified || $agency->hasAllBaseDocsUploaded())
                                        class="rounded border-slate-300 dark:border-slate-700 text-emerald-600">
                                    <span>Verify Base Docs (+50%)</span>
                                </label>

                                <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 dark:text-slate-300">
                                    <input type="hidden" name="verify_regulatory" value="0">
                                    <input type="checkbox" name="verify_regulatory" value="1" @checked($agency->regulatory_verified || filled($agency->bmet_rl_no) || filled($agency->mocat_atab_no))
                                        class="rounded border-slate-300 dark:border-slate-700 text-sky-600">
                                    <span>Verify BMET / MoCAT License (+20%)</span>
                                </label>

                                <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow">
                                    Approve &amp; Publish
                                </button>
                            </form>

                            <button @click="showReject = !showReject" type="button"
                                class="px-4 py-2 rounded-xl border border-rose-300 dark:border-rose-800 text-rose-700 dark:text-rose-300 bg-rose-50 dark:bg-rose-950/40 hover:bg-rose-100 dark:hover:bg-rose-950/70 text-xs font-bold">
                                Reject with Reason
                            </button>
                        </div>

                        <form x-show="showReject" x-cloak method="POST" action="{{ route('admin.verifications.reject', $agency) }}"
                            class="bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800/80 rounded-xl p-4 space-y-3">
                            @csrf
                            <label class="block text-xs font-bold text-rose-900 dark:text-rose-300">Rejection Reason (shown to agency) *</label>
                            <textarea name="rejection_reason" rows="2" required minlength="10" placeholder="Specify missing or invalid verification details..."
                                class="w-full rounded-xl border-rose-300 text-sm">{{ old('rejection_reason', $agency->rejection_reason) }}</textarea>
                            <div class="flex justify-end gap-2">
                                <button @click="showReject = false" type="button" class="px-3 py-1.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-xs font-semibold">Cancel</button>
                                <button type="submit" class="px-4 py-1.5 rounded-lg bg-rose-600 text-white text-xs font-bold">Confirm Rejection</button>
                            </div>
                        </form>
                    </div>
                @endforeach
            </div>

            <div>{{ $agencies->links() }}</div>
        @endif
    </div>

    <x-admin-doc-viewer />
@endsection
