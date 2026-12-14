@extends('layouts.app')

@section('title', 'Client Reviews & Official Replies — AgencyTrust BD')

@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Verified Client Reviews &amp; Official Replies</h1>
                <p class="text-sm text-slate-600 mt-1">You can submit one public official reply per approved review. Delete and hide options are strictly disabled.</p>
            </div>
            <span class="px-3 py-1.5 rounded-xl bg-slate-100 border border-slate-200 text-xs font-semibold text-slate-700">
                Immutable Review Policy Active
            </span>
        </div>

        @if($reviews->isEmpty())
            <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center text-slate-500">
                No Admin-approved reviews yet.
            </div>
        @else
            <div class="space-y-4">
                @foreach($reviews as $review)
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-bold text-slate-900">{{ $review->client?->full_name }}</p>
                                <p class="text-xs text-slate-500">{{ $review->client?->role?->label() }} • Published {{ $review->moderated_at?->format('d M Y') }}</p>
                            </div>
                            <x-status-pill :status="$review->status" />
                        </div>

                        <x-star-rating :rating="$review->rating" />
                        <p class="text-sm text-slate-700">{{ $review->review_text }}</p>

                        @if($review->agency_reply)
                            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4">
                                <p class="text-xs font-bold text-emerald-900">Your Official Public Reply ({{ $review->replied_at?->format('d M Y') }})</p>
                                <p class="text-sm text-emerald-900 mt-1">{{ $review->agency_reply }}</p>
                            </div>
                        @else
                            <form method="POST" action="{{ route('agency.reviews.reply', $review) }}" class="pt-3 border-t border-slate-100 space-y-2.5">
                                @csrf
                                <label class="block text-xs font-semibold text-slate-700">Post Official Public Reply (One-Time Only)</label>
                                <textarea name="agency_reply" rows="2" required minlength="5" placeholder="Write a polite, transparent public response..."
                                    class="w-full rounded-xl border-slate-300 text-sm">{{ old('agency_reply') }}</textarea>
                                <div class="flex justify-end">
                                    <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-emerald-700 text-white text-xs font-semibold">
                                        Publish Official Reply
                                    </button>
                                </div>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>

            <div>{{ $reviews->links() }}</div>
        @endif
    </div>
@endsection
