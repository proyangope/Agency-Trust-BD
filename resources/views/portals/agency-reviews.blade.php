@extends('layouts.app')

@section('title', 'Agency Reviews')

@section('content')
<main class="mx-auto max-w-5xl px-5 py-12">
    <a href="{{ route('agency.dashboard') }}" class="text-sm font-bold text-cyan-300">← Dashboard</a>
    <h1 class="mt-4 text-3xl font-black">Reviews and official replies</h1>

    <div class="mt-6 grid gap-5">
        @forelse($reviews as $review)
            <article class="rounded-2xl border border-white/8 bg-white/[0.025] p-6">
                <div class="flex items-center justify-between">
                    <b>{{ $review->client->name }}</b>
                    <span class="font-bold text-amber-300">★ {{ $review->rating }}/5</span>
                </div>
                <p class="mt-3 text-slate-300">{{ $review->review_text }}</p>
                <form method="POST" action="{{ route('agency.reviews.reply', $review) }}" class="mt-4">
                    @csrf
                    <textarea name="agency_reply" class="w-full rounded-xl border-slate-200 px-3 py-3" placeholder="Write one official reply">{{ $review->agency_reply }}</textarea>
                    <button type="submit" class="mt-3 rounded-xl bg-gradient-to-r from-cyan-300 to-violet-400 px-5 py-2.5 text-sm font-black text-slate-950">
                        Publish reply
                    </button>
                </form>
            </article>
        @empty
            <p class="rounded-2xl border border-dashed border-white/10 p-10 text-center text-slate-500">No reviews yet.</p>
        @endforelse
    </div>
</main>
@endsection
