@extends('layouts.app')
@section('title', 'My Sent Requests')
@section('content')
<main class="mx-auto max-w-5xl px-5 py-12">
    <a href="{{ route('dashboard') }}" class="text-sm font-bold text-cyan-300">← Dashboard</a>
    <h1 class="mt-4 text-3xl font-black">My sent requests</h1>
    <div class="mt-6 overflow-hidden rounded-2xl border border-white/8 bg-white/[0.025]">
        <table class="w-full text-left">
            <thead class="border-b border-white/8 text-sm text-slate-400">
                <tr><th class="px-5 py-4">Agency</th><th class="px-5 py-4">Type</th><th class="px-5 py-4">Status</th><th class="px-5 py-4">Sent</th></tr>
            </thead>
            <tbody>
                @foreach($requests as $lead)
                    <tr class="border-t border-white/8">
                        <td class="px-5 py-4 font-bold">{{ $lead->agency->agency_name }}</td>
                        <td class="px-5 py-4">{{ $lead->client_type }}</td>
                        <td class="px-5 py-4"><span class="rounded-full border border-cyan-300/20 px-3 py-1 text-xs font-bold text-cyan-300">{{ $lead->status }}</span></td>
                        <td class="px-5 py-4 text-sm text-slate-500">{{ $lead->created_at->diffForHumans() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @if($requests->isEmpty())
            <p class="p-10 text-center text-slate-500">You have not sent any requests.</p>
        @endif
    </div>
</main>
@endsection
