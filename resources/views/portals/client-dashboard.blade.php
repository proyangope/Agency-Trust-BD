@extends('layouts.app')
@section('title', 'Client Dashboard')
@section('content')
<main class="mx-auto max-w-7xl px-5 py-12">
    <div class="grid gap-8 lg:grid-cols-[220px_1fr]">
        <aside class="h-fit rounded-2xl bg-slate-950 p-4 text-sm text-slate-300"><a href="{{ route('dashboard') }}" class="block rounded-lg bg-white/10 px-4 py-3 font-bold text-white">Overview</a><a href="{{ route('profile') }}" class="mt-1 block rounded-lg px-4 py-3">My profile</a><a href="{{ route('my-requests') }}" class="mt-1 block rounded-lg px-4 py-3">Sent requests</a><a href="{{ route('saved') }}" class="mt-1 block rounded-lg px-4 py-3">Saved agencies</a><a href="{{ route('agencies.index') }}" class="mt-1 block rounded-lg px-4 py-3">Find agencies</a></aside>
        <section>
            <div class="grid gap-5 md:grid-cols-3"><div class="rounded-2xl border border-slate-200 bg-white p-6"><p class="text-sm text-slate-500">Profile completion</p><p class="mt-2 text-4xl font-black">{{ $completed }}%</p><div class="mt-4 h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full bg-teal-500" style="width:{{ $completed }}%"></div></div></div><div class="rounded-2xl border border-slate-200 bg-white p-6"><p class="text-sm text-slate-500">Sent requests</p><p class="mt-2 text-4xl font-black">{{ $requests->count() }}</p></div><div class="rounded-2xl border border-slate-200 bg-white p-6"><p class="text-sm text-slate-500">Saved agencies</p><p class="mt-2 text-4xl font-black">{{ $saved->count() }}</p></div></div>
            <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6"><div class="flex items-center justify-between"><h2 class="text-xl font-black">Recent requests</h2><a href="{{ route('my-requests') }}" class="text-sm font-bold text-teal-700">View all</a></div><div class="mt-5 divide-y">@forelse($requests as $request)<div class="flex items-center justify-between py-4"><div><b>{{ $request->agency->agency_name ?? 'Agency' }}</b><p class="text-sm text-slate-500">{{ $request->created_at->diffForHumans() }}</p></div><span class="rounded-full bg-sky-50 px-3 py-1 text-xs font-bold text-sky-700">{{ $request->status }}</span></div>@empty<p class="py-8 text-center text-slate-500">No consultation requests yet.</p>@endforelse</div></div>
            <div class="mt-6 rounded-2xl bg-slate-950 p-8 text-white"><h2 class="text-2xl font-black">Find the right agency</h2><p class="mt-2 text-slate-400">Search verified agencies by your preferred country.</p><a href="{{ route('agencies.index') }}" class="mt-6 inline-block rounded-xl bg-teal-500 px-5 py-3 font-bold text-slate-950">Explore agencies</a></div>
        </section>
    </div>
</main>
@endsection
