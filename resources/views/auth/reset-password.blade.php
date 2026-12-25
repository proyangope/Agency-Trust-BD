@extends('layouts.guest')

@section('title', 'Reset Password — AgencyTrust BD')
@section('subtitle', 'Choose a new password for your account')

@section('content')
    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label for="email" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required
                class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
        </div>

        <div>
            <label for="password" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">New Password</label>
            <input id="password" type="password" name="password" required
                class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Confirm New Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required
                class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            <x-password-match-indicator id="password-match-feedback" />
        </div>

        <x-password-strength-meter password-id="password" confirm-id="password_confirmation" match-id="password-match-feedback" />

        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm shadow">
            Reset Password
        </button>
    </form>
@endsection
