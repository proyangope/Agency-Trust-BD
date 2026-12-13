@extends('layouts.app')

@section('title', 'Scam Reports')

@section('content')
<main class="mx-auto max-w-6xl px-5 py-12">
    <a href="{{ route('admin.dashboard') }}" class="text-sm font-bold text-cyan-300">← Admin dashboard</a>

    <div class="mt-5 flex items-end justify-between gap-5">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.24em] text-cyan-300">Anti-scam control</p>
            <h1 class="mt-2 text-4xl font-black">Scam reports</h1>
        </div>
        <span class="rounded-full border border-cyan-300/20 bg-cyan-300/8 px-4 py-2 text-sm font-bold text-cyan-300">
            {{ $reports->count() }} reports
        </span>
    </div>

    <div class="mt-8 grid gap-5">
        @forelse($reports as $report)
            <article class="rounded-2xl border border-white/8 bg-white/[0.025] p-6">
                <div class="flex flex-col justify-between gap-6 md:flex-row">
                    <div class="max-w-3xl">
                        <div class="flex flex-wrap items-center gap-3">
                            <h2 class="text-xl font-bold">{{ $report->agency->agency_name }}</h2>
                            <span class="rounded-full border border-white/10 px-3 py-1 text-xs font-bold text-slate-400">{{ $report->status }}</span>
                        </div>
                        <p class="mt-4 leading-7 text-slate-300">{{ $report->reason }}</p>
                        <p class="mt-3 text-xs text-slate-500">Reporter: {{ $report->reporter->name ?? 'Unknown' }}</p>
                        @if($report->evidence_doc)
                            <a href="{{ route('admin.documents.show', ['type' => 'report', 'id' => $report->id]) }}" class="mt-4 inline-block text-sm font-bold text-cyan-300">View private evidence →</a>
                        @endif
                    </div>

                    <div class="grid min-w-44 gap-2">
                        <form method="POST" action="{{ route('admin.reports.deduct', $report) }}">
                            @csrf
                            <button type="submit" class="w-full rounded-xl bg-amber-400 px-4 py-2.5 text-sm font-black text-slate-950">Deduct trust</button>
                        </form>
                        <form method="POST" action="{{ route('admin.agencies.suspend', $report->agency) }}">
                            @csrf
                            <button type="submit" class="w-full rounded-xl bg-orange-600 px-4 py-2.5 text-sm font-bold text-white">Suspend agency</button>
                        </form>
                        <form method="POST" action="{{ route('admin.agencies.blacklist', $report->agency) }}">
                            @csrf
                            <button type="submit" class="w-full rounded-xl bg-red-700 px-4 py-2.5 text-sm font-bold text-white">Blacklist agency</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-3xl border border-dashed border-white/10 bg-white/[0.02] px-6 py-16 text-center">
                <div class="mx-auto grid size-14 place-items-center rounded-2xl border border-cyan-300/20 bg-cyan-300/8 text-2xl text-cyan-300">✓</div>
                <h2 class="mt-5 text-xl font-bold">No scam reports</h2>
                <p class="mt-2 text-sm text-slate-500">Reported agencies and evidence will appear here.</p>
            </div>
        @endforelse
    </div>
</main>
@endsection
