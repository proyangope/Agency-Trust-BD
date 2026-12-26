@extends('layouts.app')

@section('title', 'Scam Reports & Trust Control — Admin Portal')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">Scam Reports &amp; Trust Control</h1>
                <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Verify user complaints and enforce Trust Score deductions, suspension, or blacklisting.</p>
            </div>

            <div class="flex flex-wrap gap-1.5">
                @foreach($statuses as $statusOption)
                    <a href="{{ route('admin.reports.index', ['status' => $statusOption->value]) }}"
                        class="px-3 py-1.5 rounded-xl text-xs font-semibold border {{ $statusFilter === $statusOption->value ? 'bg-slate-900 dark:bg-emerald-600 text-white border-slate-900 dark:border-emerald-600' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 border-slate-300 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                        {{ $statusOption->value }}
                    </a>
                @endforeach
                <a href="{{ route('admin.reports.index', ['status' => 'ALL']) }}"
                    class="px-3 py-1.5 rounded-xl text-xs font-semibold border {{ $statusFilter === 'ALL' ? 'bg-slate-900 dark:bg-emerald-600 text-white border-slate-900 dark:border-emerald-600' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 border-slate-300 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                    ALL
                </a>
            </div>
        </div>

        @if($reports->isEmpty())
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 p-12 text-center text-slate-500 dark:text-slate-400">
                No scam reports found under status {{ $statusFilter }}.
            </div>
        @else
            <div class="space-y-5">
                @foreach($reports as $report)
                    @php
                        $isResolved = in_array($report->status, [\App\Enums\ScamReportStatus::ACTION_TAKEN, \App\Enums\ScamReportStatus::DISMISSED], true);
                    @endphp
                    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-4" x-data="{ action: 'DEDUCT_SCORE' }">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                            <div>
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <h2 class="text-lg font-bold text-slate-900 dark:text-slate-100">{{ $report->agency?->agency_name }}</h2>
                                    <x-status-pill :status="$report->status" />
                                    @if($report->agency)
                                        <x-status-pill :status="$report->agency->status" />
                                        <span class="text-xs font-bold text-slate-600 dark:text-slate-400">Score: {{ $report->agency->trust_score }}%</span>
                                    @endif
                                </div>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                                    Reported by {{ $report->reporter?->full_name }} ({{ $report->reporter?->phone }}) • {{ $report->created_at->format('d M Y, h:i A') }}
                                </p>
                            </div>

                            @if(filled($report->evidence_doc))
                                <a href="{{ route('admin.documents.show', ['type' => 'report', 'id' => $report->report_id, 'field' => 'evidence_doc']) }}"
                                    data-admin-doc-preview
                                    data-doc-title="Scam Report Evidence — {{ $report->agency?->agency_name }}"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-900 dark:bg-slate-800 text-white text-xs font-semibold hover:bg-rose-700 shrink-0">
                                    View Evidence File
                                </a>
                            @endif
                        </div>

                        <div class="bg-rose-50/60 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800/80 rounded-xl p-4 text-sm text-slate-800 dark:text-rose-200">
                            {{ $report->reason }}
                        </div>

                        @if($report->admin_note)
                            <p class="text-xs bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 rounded-xl p-3 text-slate-700 dark:text-slate-300">
                                <strong>Resolution ({{ $report->admin_action }}):</strong> {{ $report->admin_note }}
                            </p>
                        @endif

                        @if(! $isResolved)
                            <form method="POST" action="{{ route('admin.reports.action', $report) }}" class="pt-3 border-t border-slate-100 dark:border-slate-800 grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                                @csrf
                                <div class="md:col-span-3">
                                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Enforcement Action</label>
                                    <select name="action" x-model="action" class="w-full rounded-xl border-slate-300 text-xs">
                                        <option value="MARK_REVIEWED">Mark Under Investigation (Reviewed)</option>
                                        <option value="DEDUCT_SCORE">Deduct Trust Score</option>
                                        <option value="SUSPEND">Suspend Agency (-20% &amp; Hide)</option>
                                        <option value="BLACKLIST">Blacklist Agency Permanently</option>
                                        <option value="DISMISS">Dismiss Complaint</option>
                                    </select>
                                </div>

                                <div class="md:col-span-2" x-show="action === 'DEDUCT_SCORE'" x-cloak>
                                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Deduction (%)</label>
                                    <input type="number" name="deduction_amount" value="20" min="5" max="50"
                                        :disabled="action !== 'DEDUCT_SCORE'"
                                        class="w-full rounded-xl border-slate-300 text-xs">
                                </div>

                                <div :class="action === 'DEDUCT_SCORE' ? 'md:col-span-5' : 'md:col-span-7'">
                                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Admin Audit Note *</label>
                                    <input type="text" name="admin_note" required minlength="5" placeholder="Document findings and enforcement rationale..."
                                        class="w-full rounded-xl border-slate-300 text-xs">
                                </div>

                                <div class="md:col-span-2">
                                    <button type="submit" class="w-full py-2 px-3 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold">
                                        Apply Action
                                    </button>
                                </div>
                            </form>
                        @else
                            <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600 dark:text-slate-400">
                                <span class="inline-flex items-center gap-1.5 font-medium">
                                    <svg class="h-3.5 w-3.5 text-slate-500 dark:text-slate-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M10 1a4.5 4.5 0 0 0-4.5 4.5V9H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2h-.5V5.5A4.5 4.5 0 0 0 10 1Zm3 8V5.5a3 3 0 1 0-6 0V9h6Z" clip-rule="evenodd" />
                                    </svg>
                                    Resolved on {{ $report->resolved_at?->format('d M Y, h:i A') ?? '—' }} — locked against duplicate actions.
                                </span>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            <div>{{ $reports->links() }}</div>
        @endif
    </div>

    <x-admin-doc-viewer />
@endsection
