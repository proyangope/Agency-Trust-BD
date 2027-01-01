@extends('layouts.guest')

@section('title', 'Create Account — AgencyTrust BD')
@section('subtitle', 'Choose your role: Student, Migrant Worker, Tourist, or Agency')

@section('content')
    <h1 class="text-lg font-bold text-slate-900 dark:text-slate-100 mb-4">Create Your Free Account</h1>
    <form method="POST" action="{{ route('register.store') }}" class="space-y-4" x-data="{ role: '{{ old('role', 'STUDENT') }}' }">
        @csrf

        <div>
            <label for="role" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Account Type *</label>
            <select id="role" name="role" x-model="role" required
                class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                @foreach($roles as $roleOption)
                    <option value="{{ $roleOption->value }}" @selected(old('role', 'STUDENT') === $roleOption->value)>
                        {{ $roleOption->label() }}
                    </option>
                @endforeach
            </select>
        </div>

        <div x-show="role === 'AGENCY'" x-cloak>
            <label for="agency_name" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Official Agency Name *</label>
            <input id="agency_name" type="text" name="agency_name" value="{{ old('agency_name') }}"
                :required="role === 'AGENCY'" placeholder="e.g., Horizon Global Education BD"
                class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
        </div>

        <div>
            <label for="full_name" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Full Name *</label>
            <input id="full_name" type="text" name="full_name" value="{{ old('full_name') }}" required
                class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Email *</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                    class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>
            <div>
                <label for="phone" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Phone Number *</label>
                <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required placeholder="017XXXXXXXX or +88017..."
                    class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>
        </div>

        <div class="space-y-4">
            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Password *</label>
                <input id="password" type="password" name="password" required
                    class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>
            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Confirm Password *</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                    class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                <x-password-match-indicator id="password-match-feedback" />
            </div>
            <x-password-strength-meter password-id="password" confirm-id="password_confirmation" match-id="password-match-feedback" />
        </div>

        <p x-show="role === 'AGENCY'" x-cloak class="text-xs bg-amber-50 dark:bg-amber-950/50 border border-amber-200 dark:border-amber-800/80 text-amber-800 dark:text-amber-200 rounded-xl p-3">
            Agencies start as <strong>PENDING</strong> and remain hidden from public search until an Admin verifies your Trade License, NID &amp; office documents.
        </p>

        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm shadow">
            Create Free Account
        </button>
    </form>

    <p class="mt-6 pt-5 border-t border-slate-100 dark:border-slate-800 text-center text-xs text-slate-600 dark:text-slate-400">
        Already registered? <a href="{{ route('login') }}" class="text-emerald-700 dark:text-emerald-400 font-semibold hover:underline">Sign In</a>
    </p>
@endsection
