@extends('layouts.guest')

@section('title', 'Verify Your Email — AgencyTrust BD')
@section('subtitle', 'One quick step before unlocking your AgencyTrust BD portal')

@section('content')
    <div class="space-y-5" x-data="{
        cooldown: {{ (int) $cooldownSeconds }},
        timer: null,
        init() {
            if (this.cooldown > 0) {
                this.startTimer();
            }
        },
        startTimer() {
            clearInterval(this.timer);
            this.timer = setInterval(() => {
                if (this.cooldown > 0) {
                    this.cooldown--;
                } else {
                    clearInterval(this.timer);
                }
            }, 1000);
        }
    }">
        <div class="text-center space-y-2">
            <div class="mx-auto inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 text-emerald-600 dark:text-emerald-400">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                </svg>
            </div>
            <h1 class="text-xl font-bold text-slate-900 dark:text-slate-100">Verify your email address</h1>
            <p class="text-sm text-slate-600 dark:text-slate-400">
                We sent a 6-digit verification code to
                <span class="font-semibold text-slate-900 dark:text-slate-100 break-all">{{ $email }}</span>.
                The code expires in 10 minutes.
            </p>
        </div>

        <form method="POST" action="{{ route('verification.verify') }}" class="space-y-4">
            @csrf
            <div>
                <label for="otp" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5 text-center">
                    Enter 6-Digit Verification Code
                </label>
                <input
                    id="otp"
                    type="text"
                    name="otp"
                    inputmode="numeric"
                    pattern="[0-9]{6}"
                    maxlength="6"
                    autocomplete="one-time-code"
                    autofocus
                    required
                    value="{{ old('otp') }}"
                    placeholder="••••••"
                    oninput="this.value = this.value.replace(/\D/g, '').slice(0, 6)"
                    class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-950/60 py-3 px-4 text-center font-mono text-xl sm:text-2xl font-bold tracking-[0.3em] sm:tracking-[0.45em] text-slate-900 dark:text-slate-100 focus:border-emerald-500 focus:ring-emerald-500"
                >
            </div>

            <button type="submit"
                class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm shadow transition-colors">
                Verify Email
            </button>
        </form>

        <div class="pt-2 border-t border-slate-100 dark:border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button
                    type="submit"
                    :disabled="cooldown > 0"
                    :class="cooldown > 0 ? 'opacity-60 cursor-not-allowed bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 border-slate-200 dark:border-slate-700' : 'bg-white dark:bg-slate-800 text-emerald-700 dark:text-emerald-400 border-emerald-200 dark:border-emerald-800 hover:bg-emerald-50 dark:hover:bg-emerald-950/50'"
                    class="inline-flex items-center justify-center px-3.5 py-2 rounded-xl border font-semibold transition-colors"
                >
                    <span x-show="cooldown > 0" x-cloak x-text="'Resend in ' + cooldown + 's...'"></span>
                    <span x-show="cooldown === 0">Resend Code</span>
                </button>
            </form>

            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-slate-500 dark:text-slate-400 hover:text-rose-600 dark:hover:text-rose-400 font-medium underline underline-offset-2">
                        Wrong email? Sign out &amp; register again
                    </button>
                </form>
            @else
                <a href="{{ route('register') }}" class="text-slate-500 dark:text-slate-400 hover:text-emerald-700 dark:hover:text-emerald-400 font-medium underline underline-offset-2">
                    Wrong email? Go back to registration
                </a>
            @endauth
        </div>
    </div>
@endsection
