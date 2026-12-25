@extends('layouts.guest')

@section('title', 'Sign In — AgencyTrust BD')
@section('subtitle', 'Sign in as a Student, Migrant Worker, or Agency')

@section('content')
    <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
        </div>

        <div>
            <div class="flex items-center justify-between mb-1">
                <label for="password" class="block text-xs font-semibold text-slate-700 dark:text-slate-300">Password</label>
                <a href="{{ route('password.request') }}" class="text-xs text-emerald-700 dark:text-emerald-400 hover:underline">Forgot password?</a>
            </div>
            <input id="password" type="password" name="password" required
                class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
        </div>

        <label class="flex items-center gap-2 text-xs text-slate-600 dark:text-slate-400">
            <input type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
            <span>Keep me signed in</span>
        </label>

        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm shadow">
            Sign In
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-slate-100 dark:border-slate-800 text-center text-xs text-slate-600 dark:text-slate-400 space-y-2">
        <p>Don't have an account? <a href="{{ route('register') }}" class="text-emerald-700 dark:text-emerald-400 font-semibold hover:underline">Register for free</a></p>
        <p class="text-slate-400">Are you a platform gatekeeper? <a href="{{ route('admin.login') }}" class="text-slate-600 dark:text-slate-300 hover:underline">Private Admin Login</a></p>
    </div>
@endsection
