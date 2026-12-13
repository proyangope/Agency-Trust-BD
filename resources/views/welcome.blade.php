@extends('layouts.app')
@section('title', 'AgencyTrust BD | Verified Abroad Agencies')
@section('content')
<main class="overflow-hidden">
    <section class="relative">
        <div class="absolute right-[-12rem] top-[-8rem] size-[32rem] rounded-full bg-violet-500/10 blur-3xl"></div>
        <div class="absolute left-[-10rem] bottom-[-12rem] size-[28rem] rounded-full bg-cyan-400/10 blur-3xl"></div>
        <div class="mx-auto grid max-w-7xl items-center gap-14 px-5 py-20 lg:grid-cols-[1.12fr_.88fr] lg:py-28">
            <div>
                <div class="inline-flex items-center gap-3 rounded-full border border-cyan-300/20 bg-cyan-300/5 px-4 py-2 text-xs font-bold uppercase tracking-[0.22em] text-cyan-300">
                    <span class="size-2 animate-pulse rounded-full bg-cyan-300 shadow-[0_0_16px_rgba(99,230,255,.9)]"></span>
                    Bangladesh's verified agency intelligence
                </div>
                <h1 class="mt-7 max-w-4xl text-5xl font-black leading-[.98] tracking-tight md:text-7xl">
                    Build your future abroad.<br>
                    <span class="bg-gradient-to-r from-cyan-300 via-sky-400 to-violet-400 bg-clip-text text-transparent">Verify every step.</span>
                </h1>
                <p class="mt-7 max-w-2xl text-lg leading-8 text-slate-400">Compare government-verified agencies, inspect evidence-backed reviews, and send a free consultation request to the right team in one secure flow.</p>

                <form action="{{ route('agencies.index') }}" class="mt-9 grid gap-2 rounded-2xl border border-white/10 bg-white/[0.035] p-2 shadow-[0_24px_80px_rgba(0,0,0,.28)] backdrop-blur-xl md:grid-cols-[1fr_1fr_1fr_auto]">
                    <label class="px-3 py-2 text-[10px] font-bold uppercase tracking-widest text-slate-500">Destination
                        <select name="country" class="mt-1 w-full border-0 bg-transparent p-0 text-sm font-semibold outline-none"><option value="">Any country</option>@foreach(['UK','Canada','USA','Australia','Saudi Arabia','UAE','Romania','Maldives'] as $country)<option>{{ $country }}</option>@endforeach</select>
                    </label>
                    <label class="border-l border-white/8 px-3 py-2 text-[10px] font-bold uppercase tracking-widest text-slate-500">Pathway
                        <select name="service" class="mt-1 w-full border-0 bg-transparent p-0 text-sm font-semibold outline-none"><option value="">All services</option><option>Study Abroad</option><option>Work Permit</option><option>Tourist Visa</option></select>
                    </label>
                    <label class="border-l border-white/8 px-3 py-2 text-[10px] font-bold uppercase tracking-widest text-slate-500">Agency
                        <input name="q" class="mt-1 w-full border-0 bg-transparent p-0 text-sm font-semibold outline-none" placeholder="Search name">
                    </label>
                    <button class="rounded-xl bg-gradient-to-r from-cyan-300 to-violet-400 px-6 py-4 font-black text-slate-950">Explore <span class="ml-1">→</span></button>
                </form>

                <div class="mt-8 grid max-w-xl grid-cols-3 gap-5">
                    <div><p class="text-2xl font-black text-white">100%</p><p class="mt-1 text-xs text-slate-500">Agency verification gate</p></div>
                    <div class="border-l border-white/10 pl-5"><p class="text-2xl font-black text-white">Free</p><p class="mt-1 text-xs text-slate-500">Client consultations</p></div>
                    <div class="border-l border-white/10 pl-5"><p class="text-2xl font-black text-white">2-way</p><p class="mt-1 text-xs text-slate-500">Lead status sync</p></div>
                </div>
            </div>

            <div class="relative">
                <div class="absolute inset-12 rounded-full bg-cyan-400/10 blur-3xl"></div>
                <div class="relative rounded-[2rem] border border-white/10 bg-[#0b1021]/90 p-5 shadow-[0_30px_100px_rgba(0,0,0,.38)]">
                    <div class="flex items-center justify-between border-b border-white/8 px-2 pb-4">
                        <div class="flex items-center gap-2"><span class="size-2 rounded-full bg-red-400"></span><span class="size-2 rounded-full bg-amber-400"></span><span class="size-2 rounded-full bg-emerald-400"></span></div>
                        <span class="font-mono text-[10px] uppercase tracking-widest text-cyan-300">Trust network / live</span>
                    </div>
                    <div class="mt-5 grid grid-cols-[.78fr_1.22fr] gap-4">
                        <div class="rounded-2xl border border-white/8 bg-black/10 p-4">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Profile readiness</p>
                            <div class="mx-auto mt-5 grid size-28 place-items-center rounded-full bg-[conic-gradient(#63e6ff_0_94%,rgba(148,163,184,.12)_94%)] p-2">
                                <div class="grid size-full place-items-center rounded-full bg-[#0b1021]"><div class="text-center"><strong class="text-3xl">94%</strong><small class="block text-slate-500">complete</small></div></div>
                            </div>
                            <div class="mt-5 grid gap-2 text-xs text-slate-400"><span>✓ Destination match</span><span>✓ Academic profile</span><span class="text-cyan-300">→ Ready to apply</span></div>
                        </div>
                        <div class="grid gap-3">
                            @foreach([['Gulf Career Connect','Saudi Arabia • UAE','92%','BMET'],['Global Pathway BD','UK • Canada','88%','Licensed'],['Future Minds','Australia','84%','Verified']] as $agency)
                                <div class="rounded-2xl border border-white/8 bg-white/[0.035] p-4"><div class="flex items-start justify-between"><div><p class="font-bold">{{ $agency[0] }}</p><p class="mt-1 text-xs text-slate-500">{{ $agency[1] }}</p></div><span class="rounded-full border border-cyan-300/20 px-2 py-1 text-[10px] text-cyan-300">{{ $agency[3] }}</span></div><div class="mt-4 flex items-center justify-between"><div class="h-1.5 w-24 rounded-full bg-slate-800"><div class="h-full rounded-full bg-gradient-to-r from-cyan-300 to-violet-400" style="width:{{ $agency[2] }}"></div></div><b class="text-sm text-cyan-300">{{ $agency[2] }}</b></div></div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="trust-network" class="border-y border-white/8 bg-black/10 py-20">
        <div class="mx-auto max-w-7xl px-5">
            <div class="flex flex-col justify-between gap-5 md:flex-row md:items-end"><div><p class="text-xs font-bold uppercase tracking-[.24em] text-cyan-300">Global pathways</p><h2 class="mt-3 text-3xl font-black md:text-5xl">Choose your destination</h2></div><a href="{{ route('agencies.index') }}" class="text-sm font-bold text-cyan-300">Explore the full directory →</a></div>
            <div class="mt-9 grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-6">
                @foreach(['UK'=>'🇬🇧','Canada'=>'🇨🇦','USA'=>'🇺🇸','Australia'=>'🇦🇺','Saudi Arabia'=>'🇸🇦','UAE'=>'🇦🇪'] as $country=>$flag)
                    <a href="{{ route('agencies.index', ['country' => $country]) }}" class="group rounded-2xl border border-white/8 bg-white/[0.025] p-5 transition duration-300 hover:-translate-y-2 hover:border-cyan-300/40 hover:bg-cyan-300/[0.055]">
                        <div class="text-3xl grayscale transition group-hover:grayscale-0">{{ $flag }}</div><h3 class="mt-5 font-bold">{{ $country }}</h3><p class="mt-2 text-xs text-slate-500">View verified agencies</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 py-24">
        <div class="grid gap-12 lg:grid-cols-[.75fr_1.25fr] lg:items-center">
            <div><p class="text-xs font-bold uppercase tracking-[.24em] text-violet-400">Verification protocol</p><h2 class="mt-3 text-4xl font-black leading-tight md:text-5xl">Trust is not a claim.<br><span class="text-slate-500">It is a system.</span></h2><p class="mt-6 leading-7 text-slate-400">Every agency passes a documented verification gate before appearing publicly. Reviews require evidence and remain visible under admin moderation.</p><a href="{{ route('register') }}" class="mt-8 inline-flex rounded-xl border border-cyan-300/30 bg-cyan-300/10 px-5 py-3 font-bold text-cyan-300">Create a secure profile</a></div>
            <div class="grid gap-4 md:grid-cols-2">
                @foreach([['01','Document identity','Trade license, owner NID, office photo and mandatory regulatory records.'],['02','Evidence review','Client proof is privately reviewed before an Evidence Verified badge is added.'],['03','Live lead tracking','Sent, Viewed and Contacted states stay synchronized across agency and client portals.'],['04','Enforcement control','Suspensions, penalties and blacklist actions are controlled through the private admin gate.']] as $item)
                    <article class="rounded-2xl border border-white/8 bg-white/[0.025] p-6"><span class="font-mono text-xs text-cyan-300">{{ $item[0] }}</span><h3 class="mt-5 text-lg font-bold">{{ $item[1] }}</h3><p class="mt-3 text-sm leading-6 text-slate-400">{{ $item[2] }}</p></article>
                @endforeach
            </div>
        </div>
    </section>

    <section id="how-it-works" class="border-y border-white/8 bg-[#090e1d] py-24">
        <div class="mx-auto max-w-7xl px-5">
            <div class="text-center"><p class="text-xs font-bold uppercase tracking-[.24em] text-cyan-300">Zero-cost connection</p><h2 class="mt-3 text-4xl font-black">From profile to agency in four moves</h2></div>
            <div class="mt-12 grid gap-4 md:grid-cols-4">
                @foreach([['01','Configure','Build your student or worker profile once.'],['02','Discover','Filter by country, service, city and verification.'],['03','Compare','Inspect trust score, rating and evidence.'],['04','Connect','Send your complete profile without retyping.']] as $step)
                    <article class="relative rounded-2xl border border-white/8 bg-white/[0.025] p-6"><div class="grid size-11 place-items-center rounded-full border border-cyan-300/25 bg-cyan-300/8 font-mono text-xs text-cyan-300">{{ $step[0] }}</div><h3 class="mt-6 text-xl font-bold">{{ $step[1] }}</h3><p class="mt-3 text-sm leading-6 text-slate-400">{{ $step[2] }}</p></article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 py-24">
        <div class="grid gap-6 lg:grid-cols-3">
            @forelse($agencies as $agency)
                <article class="group rounded-3xl border border-white/8 bg-white/[0.025] p-6 transition hover:-translate-y-1 hover:border-cyan-300/30">
                    <div class="flex items-start justify-between"><div class="grid size-14 place-items-center rounded-2xl border border-cyan-300/20 bg-cyan-300/8 text-lg font-black text-cyan-300">{{ strtoupper(substr($agency->agency_name, 0, 2)) }}</div><span class="rounded-full border border-emerald-300/20 bg-emerald-300/8 px-3 py-1 text-xs font-bold text-emerald-300">✓ Verified</span></div>
                    <h3 class="mt-6 text-xl font-bold">{{ $agency->agency_name }}</h3><p class="mt-2 text-sm text-slate-500">{{ $agency->office_address }}</p>
                    <div class="mt-6 grid grid-cols-2 gap-3 border-t border-white/8 pt-5"><div><p class="text-[10px] uppercase tracking-widest text-slate-500">Trust score</p><p class="mt-1 text-lg font-black text-cyan-300">{{ $agency->trust_score }}%</p></div><div><p class="text-[10px] uppercase tracking-widest text-slate-500">Rating</p><p class="mt-1 text-lg font-black text-amber-300">★ {{ number_format($agency->average_rating, 1) }}</p></div></div>
                    <a href="{{ route('agencies.show', $agency->slug) }}" class="mt-5 flex items-center justify-between border-t border-white/8 pt-5 font-bold text-cyan-300">Open agency profile <span>↗</span></a>
                </article>
            @empty
                <p class="text-slate-500">No approved agencies yet.</p>
            @endforelse
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 pb-20">
        <div class="relative overflow-hidden rounded-[2rem] border border-cyan-300/20 bg-gradient-to-r from-cyan-400/10 via-slate-900 to-violet-500/10 p-8 md:p-12">
            <div class="absolute right-[-5rem] top-[-7rem] size-64 rounded-full border border-cyan-300/10"></div>
            <p class="text-xs font-bold uppercase tracking-[.24em] text-cyan-300">Start without risk</p><h2 class="mt-3 max-w-2xl text-3xl font-black md:text-5xl">A clearer path to study and work abroad.</h2><p class="mt-5 max-w-xl text-slate-400">Create a profile, discover approved agencies, and keep every consultation request organized.</p>
            <a href="{{ route('register') }}" class="mt-8 inline-flex rounded-xl bg-gradient-to-r from-cyan-300 to-violet-400 px-6 py-3.5 font-black text-slate-950">Create your account</a>
        </div>
    </section>
</main>
@endsection
