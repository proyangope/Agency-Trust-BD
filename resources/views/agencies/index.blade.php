@extends('layouts.app')
@section('title', 'Verified Agency Directory')
@section('content')
<main class="mx-auto max-w-7xl px-5 py-12">
    <div class="relative overflow-hidden rounded-[2rem] border border-white/8 bg-white/[0.025] px-6 py-10 md:px-10">
        <div class="absolute right-0 top-0 size-64 rounded-full bg-cyan-300/5 blur-3xl"></div>
        <p class="text-xs font-bold uppercase tracking-[.24em] text-cyan-300">Verified agency intelligence</p>
        <h1 class="mt-3 text-4xl font-black md:text-6xl">Find the right agency</h1>
        <p class="mt-4 max-w-2xl text-slate-400">Filter approved agencies by destination, service, location and regulatory verification.</p>
    </div>
    <div class="mt-8 grid gap-8 lg:grid-cols-[260px_1fr]">
        <aside class="h-fit rounded-2xl border border-slate-200 bg-white p-5">
            <form method="GET" class="grid gap-4">
                <label class="text-sm font-bold">Preferred country<select name="country" class="mt-2 w-full rounded-lg border-slate-200 px-3 py-2"><option value="">All countries</option>@foreach(['UK','Canada','USA','Australia','Saudi Arabia','UAE','Romania','Maldives'] as $country)<option {{ request('country') === $country ? 'selected' : '' }}>{{ $country }}</option>@endforeach</select></label>
                <label class="text-sm font-bold">Service<select name="service" class="mt-2 w-full rounded-lg border-slate-200 px-3 py-2"><option value="">All services</option>@foreach(['Study Abroad','Work Permit','Tourist Visa'] as $service)<option {{ request('service') === $service ? 'selected' : '' }}>{{ $service }}</option>@endforeach</select></label>
                <label class="text-sm font-bold">City<input name="city" value="{{ request('city') }}" class="mt-2 w-full rounded-lg border-slate-200 px-3 py-2" placeholder="e.g. Dhaka"></label>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="bmet" value="1" {{ request('bmet') ? 'checked' : '' }} class="rounded"> BMET verified only</label>
                <button class="rounded-lg bg-slate-950 px-4 py-3 font-bold text-white">Apply filters</button>
            </form>
        </aside>
        <section class="grid gap-5 md:grid-cols-2">
            @forelse($agencies as $agency)
                <article class="rounded-2xl border border-slate-200 bg-white p-6">
                    <div class="flex items-start justify-between gap-3"><div class="grid size-14 place-items-center rounded-xl bg-slate-950 font-black text-teal-300">{{ strtoupper(substr($agency->agency_name, 0, 2)) }}</div><span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">Verified</span></div>
                    <h2 class="mt-5 text-xl font-bold">{{ $agency->agency_name }}</h2>
                    <p class="mt-2 text-sm text-slate-500">{{ $agency->office_address }}</p>
                    <div class="mt-4 flex flex-wrap gap-2">@foreach($agency->target_countries ?? [] as $country)<span class="rounded-full bg-slate-100 px-3 py-1 text-xs">{{ $country }}</span>@endforeach</div>
                    <div class="mt-6 flex items-center justify-between border-t pt-5"><span><b class="text-amber-500">★ {{ number_format($agency->average_rating, 1) }}</b> <small>{{ $agency->trust_score }}% trust</small></span><a href="{{ route('agencies.show', $agency->slug) }}" class="font-bold text-teal-700">View profile</a></div>
                </article>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed p-10 text-center text-slate-500">No agencies match these filters.</div>
            @endforelse
        </section>
    </div>
    <div class="mt-8">{{ $agencies->links() }}</div>
</main>
@endsection
