<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $pageTitle = html_entity_decode(trim($__env->yieldContent('title', 'Sign In — AgencyTrust BD')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $pageDesc = html_entity_decode(trim($__env->yieldContent('meta_description', 'Sign in or create a free AgencyTrust BD account to connect with document-verified study abroad, BMET work permit, and tourist visa agencies in Bangladesh.')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    @endphp
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDesc }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:site_name" content="AgencyTrust BD">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDesc }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDesc }}">
    @stack('meta')

    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        html.dark input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        html.dark select,
        html.dark textarea {
            background-color: rgb(15 23 42);
            border-color: rgb(51 65 85);
            color: rgb(241 245 249);
        }
        html.dark input::placeholder,
        html.dark textarea::placeholder {
            color: rgb(148 163 184);
        }
    </style>
    <x-motion-styles />
    @stack('styles')
</head>
<body class="min-h-screen overflow-x-clip @yield('body-class', 'bg-slate-100 dark:bg-slate-950') text-slate-900 dark:text-slate-100 flex flex-col justify-center pt-16 pb-10 sm:py-10 px-4 sm:px-6 lg:px-8 antialiased">
    <div class="fixed top-4 left-4 z-50">
        <a href="{{ route('home') }}"
            class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold bg-white/90 dark:bg-slate-900/90 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-800 hover:bg-white dark:hover:bg-slate-800 hover:text-emerald-700 dark:hover:text-emerald-400 shadow-sm transition-colors">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            <span>Back to Home</span>
        </a>
    </div>
    <div class="fixed top-4 right-4 z-50">
        <x-theme-toggle class="bg-white/90 dark:bg-slate-900/90 border border-slate-200 dark:border-slate-800 shadow-sm" />
    </div>
    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center mb-6">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-600 text-white font-bold text-lg shadow">AT</span>
            <span class="text-2xl font-bold @yield('brand-text-class', 'text-slate-900 dark:text-slate-100')">AgencyTrust <span class="text-emerald-500">BD</span></span>
        </a>
        <p class="mt-2 text-sm @yield('subtitle-class', 'text-slate-600 dark:text-slate-400')">@yield('subtitle', 'Verified Study Abroad & Migration Discovery Platform')</p>
    </div>

    <div class="sm:mx-auto sm:w-full sm:max-w-lg auth-card-enter">
        <div class="bg-white dark:bg-slate-900 py-8 px-6 shadow-lg rounded-2xl border border-slate-200 dark:border-slate-800 sm:px-8">
            <x-flash-messages />
            @yield('content')
        </div>
    </div>

    <x-password-toggle-script />
    @stack('scripts')
</body>
</html>
