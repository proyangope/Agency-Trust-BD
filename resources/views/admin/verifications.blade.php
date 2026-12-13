@extends('layouts.app')

@section('title', 'Agency Verifications')

@section('content')
<main class="mx-auto max-w-6xl px-5 py-12">
    <a href="{{ route('admin.dashboard') }}" class="text-sm font-bold text-cyan-300">← Admin dashboard</a>

    <div class="mt-5 flex items-end justify-between gap-5">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.24em] text-cyan-300">Verification gate</p>
            <h1 class="mt-2 text-4xl font-black">Agency verification queue</h1>
        </div>
        <span class="rounded-full border border-cyan-300/20 bg-cyan-300/8 px-4 py-2 text-sm font-bold text-cyan-300">
            {{ $agencies->count() }} pending
        </span>
    </div>

    <div class="mt-8 grid gap-5">
        @forelse($agencies as $agency)
            <article class="rounded-2xl border border-white/8 bg-white/[0.025] p-6">
                <div class="flex flex-col justify-between gap-6 md:flex-row">
                    <div class="grid gap-4 md:grid-cols-[56px_1fr]">
                        <div class="grid size-14 place-items-center rounded-2xl border border-cyan-300/20 bg-cyan-300/8 font-black text-cyan-300">
                            {{ strtoupper(substr($agency->agency_name, 0, 2)) }}
                        </div>
                        <div>
                            <div class="flex flex-wrap items-center gap-3">
                                <h2 class="text-xl font-bold">{{ $agency->agency_name }}</h2>
                                <span class="rounded-full border border-amber-300/20 bg-amber-300/8 px-3 py-1 text-xs font-bold text-amber-300">
                                    {{ $agency->status }}
                                </span>
                            </div>
                            <p class="mt-2 text-sm text-slate-500">{{ $agency->office_address ?: 'Office address not provided' }}</p>
                            <div class="mt-4 grid gap-2 text-xs text-slate-400 sm:grid-cols-3">
                                <span>Trade license: {{ $agency->trade_license_doc ? 'Submitted' : 'Not submitted' }}</span>
                                <span>Owner NID: {{ $agency->owner_nid_doc ? 'Submitted' : 'Not submitted' }}</span>
                                <span>BMET / Regulatory: {{ $agency->bmet_rl_no ?: 'Not provided' }}</span>
                            </div>
                            @if($agency->trade_license_doc || $agency->owner_nid_doc || $agency->office_photo_doc || $agency->regulatory_doc)
                                <div class="mt-4 flex flex-wrap gap-3 text-xs font-bold text-cyan-300">
                                    @foreach(['trade_license_doc' => 'Trade license', 'owner_nid_doc' => 'Owner NID', 'office_photo_doc' => 'Office photo', 'regulatory_doc' => 'Regulatory record'] as $field => $label)
                                        @if($agency->{$field})
                                            <a href="{{ route('admin.documents.show', ['type' => 'agency', 'id' => $agency->id, 'field' => $field]) }}">{{ $label }} →</a>
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-start gap-2">
                        <form method="POST" action="{{ route('admin.agencies.approve', $agency) }}">
                            @csrf
                            <button type="submit" class="rounded-xl bg-emerald-500 px-5 py-2.5 text-sm font-black text-slate-950">
                                Approve
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.agencies.reject', $agency) }}">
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
                <div class="mx-auto grid size-14 place-items-center rounded-2xl border border-cyan-300/20 bg-cyan-300/8 text-2xl text-cyan-300">✓</div>
                <h2 class="mt-5 text-xl font-bold">Verification queue is clear</h2>
                <p class="mt-2 text-sm text-slate-500">No agencies are currently pending or suspended.</p>
            </div>
        @endforelse
    </div>
</main>
@endsection
