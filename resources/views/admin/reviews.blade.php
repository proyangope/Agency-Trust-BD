@extends('layouts.app')

@section('title', 'Review Moderation')

@section('content')
<main class="mx-auto max-w-6xl px-5 py-12">
    <a href="{{ route('admin.dashboard') }}" class="text-sm font-bold text-cyan-300">← Admin dashboard</a>

    <div class="mt-5 flex items-end justify-between gap-5">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.24em] text-cyan-300">Evidence control</p>
            <h1 class="mt-2 text-4xl font-black">Review moderation queue</h1>
        </div>
        <span class="rounded-full border border-cyan-300/20 bg-cyan-300/8 px-4 py-2 text-sm font-bold text-cyan-300">
            {{ $reviews->count() }} records
        </span>
    </div>

    <div class="mt-8 grid gap-5">
        @forelse($reviews as $review)
            <article class="rounded-2xl border border-white/8 bg-white/[0.025] p-6">
                <div class="flex flex-col justify-between gap-6 md:flex-row">
                    <div class="max-w-3xl">
                        <div class="flex flex-wrap items-center gap-3">
                            <h2 class="text-xl font-bold">{{ $review->agency->agency_name }}</h2>
                            <span class="rounded-full border border-white/10 px-3 py-1 text-xs font-bold text-slate-400">
                                {{ $review->status }}
                            </span>
                            <span class="text-sm font-bold text-amber-300">★ {{ $review->rating }}/5</span>
                        </div>
                        <p class="mt-4 leading-7 text-slate-300">{{ $review->review_text }}</p>
                        <div class="mt-4 flex flex-wrap gap-3 text-xs text-slate-500">
                            <span>Client: {{ $review->client->name ?? 'Unknown client' }}</span>
                            @if($review->proof_doc)
                                <a href="{{ route('admin.documents.show', ['type' => 'review', 'id' => $review->id]) }}" class="text-cyan-300">View private proof →</a>
                            @else
                                <span>No proof document</span>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-start gap-2">
                        <form method="POST" action="{{ route('admin.reviews.approve', $review) }}">
                            @csrf
                            <button type="submit" class="rounded-xl bg-emerald-500 px-5 py-2.5 text-sm font-black text-slate-950">
                                Approve
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.reviews.reject', $review) }}">
                            @csrf
                            <button type="submit" class="rounded-xl border border-red-400/30 bg-red-400/8 px-5 py-2.5 text-sm font-bold text-red-300">
                                Reject
                            </button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-3xl border border-dashed border-white/10 bg-white/[0.02] px-6 py-16 text-center">
                <div class="mx-auto grid size-14 place-items-center rounded-2xl border border-cyan-300/20 bg-cyan-300/8 text-2xl text-cyan-300">★</div>
                <h2 class="mt-5 text-xl font-bold">No reviews to moderate</h2>
                <p class="mt-2 text-sm text-slate-500">New client evidence submissions will appear here.</p>
            </div>
        @endforelse
    </div>
</main>
@endsection
