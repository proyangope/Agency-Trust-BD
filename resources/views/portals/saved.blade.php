@extends('layouts.app')
@section('title', 'Saved Agencies')
@section('content')
<main class="mx-auto max-w-5xl px-5 py-12">
    <a href="{{ route('dashboard') }}" class="text-sm font-bold text-cyan-300">← Dashboard</a>
    <h1 class="mt-4 text-3xl font-black">Saved agencies</h1>
    <div class="mt-6 grid gap-5 md:grid-cols-2">
        @forelse($agencies as $agency)
            <article class="rounded-2xl border border-white/8 bg-white/[0.025] p-6">
                <h2 class="text-xl font-bold">{{ $agency->agency_name }}</h2>
                <p class="mt-2 text-sm text-slate-500">{{ $agency->office_address }}</p>
                <a href="{{ route('agencies.show', $agency->slug) }}" class="mt-5 inline-block font-bold text-cyan-300">Open profile →</a>
            </article>
        @empty
            <p class="col-span-full rounded-2xl border border-dashed border-white/10 p-10 text-center text-slate-500">No saved agencies.</p>
        @endforelse
    </div>
</main>
@endsection
