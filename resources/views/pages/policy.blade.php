@extends('layouts.app')

@section('title', $title.' | '.($siteSettings['site_name'] ?? config('app.name')))

@section('content')
<main class="mx-auto max-w-5xl px-5 py-16">
    <div class="overflow-hidden rounded-[2rem] border border-white/8 bg-white/[0.025]">
        <div class="border-b border-white/8 px-6 py-8 md:px-10">
            <p class="text-xs font-bold uppercase tracking-[0.24em] text-cyan-300">{{ $eyebrow }}</p>
            <h1 class="mt-3 text-4xl font-black md:text-5xl">{{ $title }}</h1>
            <p class="mt-4 text-sm text-slate-500">Last reviewed {{ date('F Y') }}</p>
        </div>
        <article class="prose prose-invert max-w-none px-6 py-8 md:px-10">
            <div class="space-y-5 leading-8 text-slate-300">
                {!! nl2br(e($content)) !!}
            </div>
        </article>
    </div>
</main>
@endsection
