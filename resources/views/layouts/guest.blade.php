<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sign In — AgencyTrust BD')</title>

    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        };
    </script>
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
<body class="min-h-screen @yield('body-class', 'bg-slate-100 dark:bg-slate-950') flex flex-col justify-center py-10 px-4 sm:px-6 lg:px-8 antialiased">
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
