@extends('layouts.guest')

@section('title', 'Admin Gatekeeper Login — AgencyTrust BD')
@push('meta')
    <meta name="robots" content="noindex, nofollow">
@endpush
@section('body-class', 'bg-slate-900')
@section('brand-text-class', 'text-white')
@section('subtitle-class', 'text-slate-300')
@section('subtitle', 'Private Admin Control Portal • Invite-Only Access')

@section('content')
    <h1 class="text-lg font-bold text-slate-900 dark:text-slate-100 mb-3">Admin Gatekeeper Sign In</h1>
    <div class="mb-4 rounded-xl bg-slate-900 dark:bg-slate-950 border border-slate-800 text-slate-100 p-3.5 text-xs flex items-center justify-between">
        <span>Restricted Gatekeeper Access</span>
        <span class="px-2 py-0.5 rounded bg-amber-500/20 text-amber-300 font-semibold">No Public Sign-Up</span>
    </div>

    <form method="POST" action="{{ route('admin.login.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Administrator Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                class="w-full rounded-xl border-slate-300 text-sm focus:border-slate-800 focus:ring-slate-800">
        </div>

        <div>
            <label for="password" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Password</label>
            <input id="password" type="password" name="password" required
                class="w-full rounded-xl border-slate-300 text-sm focus:border-slate-800 focus:ring-slate-800">
        </div>

        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-slate-900 dark:bg-emerald-600 hover:bg-slate-800 dark:hover:bg-emerald-700 text-white font-semibold text-sm shadow transition-colors">
            Sign In to Admin Portal
        </button>
    </form>

    <p class="mt-6 pt-5 border-t border-slate-100 dark:border-slate-800 text-center text-xs text-slate-500 dark:text-slate-400">
        <a href="{{ route('home') }}" class="hover:underline">&larr; Return to Public Directory</a>
    </p>
@endsection
