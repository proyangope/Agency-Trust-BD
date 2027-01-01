@extends('layouts.guest')

@section('title', 'Forgot Password — AgencyTrust BD')
@section('subtitle', 'Enter your email to receive a password reset link')

@section('content')
    <h1 class="text-lg font-bold text-slate-900 dark:text-slate-100 mb-4">Reset Your Password</h1>
    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
        </div>

        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm shadow">
            Send Password Reset Link
        </button>
    </form>

    <p class="mt-6 pt-5 border-t border-slate-100 dark:border-slate-800 text-center text-xs text-slate-600 dark:text-slate-400">
        <a href="{{ route('login') }}" class="text-emerald-700 dark:text-emerald-400 font-semibold hover:underline">&larr; Back to Sign In</a>
    </p>
@endsection
