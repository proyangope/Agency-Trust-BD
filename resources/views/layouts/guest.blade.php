<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sign In — AgencyTrust BD')</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('styles')
</head>
<body class="min-h-screen @yield('body-class', 'bg-slate-100') flex flex-col justify-center py-10 px-4 sm:px-6 lg:px-8 antialiased">
    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center mb-6">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-600 text-white font-bold text-lg shadow">AT</span>
            <span class="text-2xl font-bold @yield('brand-text-class', 'text-slate-900')">AgencyTrust <span class="text-emerald-500">BD</span></span>
        </a>
        <p class="mt-2 text-sm @yield('subtitle-class', 'text-slate-600')">@yield('subtitle', 'Verified Study Abroad & Migration Discovery Platform')</p>
    </div>

    <div class="sm:mx-auto sm:w-full sm:max-w-lg">
        <div class="bg-white py-8 px-6 shadow-lg rounded-2xl border border-slate-200 sm:px-8">
            <x-flash-messages />
            @yield('content')
        </div>
    </div>

    @stack('scripts')
</body>
</html>
