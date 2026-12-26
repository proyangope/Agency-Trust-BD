@extends('layouts.app')

@section('title', 'Review & Evidence Moderation — Admin Portal')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">Manage Reviews &amp; Proof Verification</h1>
                <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Unverified reviews are live publicly without affecting Trust Score. Inspect Proof of Service to grant the Evidence Verified badge, or reject to hide spam/fake reviews.</p>
            </div>

            <div class="flex flex-wrap gap-1.5">
                @foreach($statuses as $statusOption)
                    <a href="{{ route('admin.reviews.index', ['status' => $statusOption->value]) }}"
                        class="px-3 py-1.5 rounded-xl text-xs font-semibold border {{ $statusFilter === $statusOption->value ? 'bg-slate-900 dark:bg-emerald-600 text-white border-slate-900 dark:border-emerald-600' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 border-slate-300 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                        {{ $statusOption->value }}
                    </a>
                @endforeach
                <a href="{{ route('admin.reviews.index', ['status' => 'ALL']) }}"
                    class="px-3 py-1.5 rounded-xl text-xs font-semibold border {{ $statusFilter === 'ALL' ? 'bg-slate-900 dark:bg-emerald-600 text-white border-slate-900 dark:border-emerald-600' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 border-slate-300 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                    ALL
                </a>
            </div>
        </div>

        @if($reviews->isEmpty())
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 p-12 text-center text-slate-500 dark:text-slate-400">
                No reviews found under status {{ $statusFilter }}.
            </div>
        @else
            <div class="space-y-4">
                @foreach($reviews as $review)
                    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                            <div>
                                <div class="flex items-center gap-2.5">
                                    <h2 class="font-bold text-slate-900 dark:text-slate-100">{{ $review->agency?->agency_name }}</h2>
                                    <x-status-pill :status="$review->status" />
                                </div>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                    By {{ $review->client?->full_name }} ({{ $review->client?->email }}) • {{ $review->created_at->format('d M Y') }}
                                </p>
                            </div>

                            <a href="{{ route('admin.documents.show', ['type' => 'review', 'id' => $review->review_id, 'field' => 'proof_doc']) }}"
                                data-admin-doc-preview
                                data-doc-title="Proof of Service — {{ $review->agency?->agency_name }}"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-900 dark:bg-slate-800 text-white text-xs font-semibold hover:bg-emerald-700 shrink-0">
                                Inspect Proof of Service
                            </a>
                        </div>

                        <x-star-rating :rating="$review->rating" />
                        <p class="text-sm text-slate-700 dark:text-slate-300">{{ $review->review_text }}</p>

                        @if($review->admin_note)
                            <p class="text-xs bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 rounded-xl p-3 text-slate-700 dark:text-slate-300">
                                <strong>Admin Note:</strong> {{ $review->admin_note }}
                            </p>
                        @endif

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-3 border-t border-slate-100 dark:border-slate-800">
                            <form method="POST" action="{{ route('admin.reviews.approve', $review) }}" class="flex gap-2">
                                @csrf
                                <input type="text" name="admin_note" placeholder="Verification note (optional)..."
                                    class="flex-1 rounded-xl border-slate-300 text-xs">
                                <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold">
                                    Verify &amp; Approve
                                </button>
                            </form>

                            <form method="POST" action="{{ route('admin.reviews.reject', $review) }}" class="flex gap-2">
                                @csrf
                                <input type="text" name="admin_note" placeholder="Rejection reason..."
                                    class="flex-1 rounded-xl border-slate-300 text-xs">
                                <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold">
                                    Reject &amp; Hide
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div>{{ $reviews->links() }}</div>
        @endif
    </div>

    <x-admin-doc-viewer />
@endsection
