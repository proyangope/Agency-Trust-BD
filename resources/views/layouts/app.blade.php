<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $pageTitle = html_entity_decode(trim($__env->yieldContent('title', 'AgencyTrust BD — Verified Overseas Education & Migration Directory')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $pageDesc = html_entity_decode(trim($__env->yieldContent('meta_description', 'Find document-verified study abroad, BMET work permit, and tourist visa agencies in Bangladesh. Compare live Trust Scores, read reviews, and request free 1-click consultations.')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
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
        html.dark nav[aria-label="Pagination Navigation"] a,
        html.dark nav[aria-label="Pagination Navigation"] span[aria-disabled="true"] > span,
        html.dark nav[aria-label="Pagination Navigation"] span[aria-current="page"] > span {
            background-color: rgb(15 23 42);
            border-color: rgb(51 65 85);
            color: rgb(226 232 240);
        }
        html.dark nav[aria-label="Pagination Navigation"] span[aria-current="page"] > span {
            background-color: rgb(5 150 105);
            border-color: rgb(5 150 105);
            color: rgb(255 255 255);
        }
        html.dark nav[aria-label="Pagination Navigation"] a:hover {
            background-color: rgb(30 41 59);
            color: rgb(255 255 255);
        }
        html.dark nav[aria-label="Pagination Navigation"] p {
            color: rgb(148 163 184);
        }
        html.dark nav[aria-label="Pagination Navigation"] p span {
            color: rgb(241 245 249);
        }
    </style>
    <x-motion-styles />
    @stack('styles')
</head>
<body class="min-h-screen overflow-x-clip bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 antialiased flex flex-col">
    @php
        $user = auth()->user();
    @endphp

    <header class="site-sticky-header sticky top-0 z-40 bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 shadow-sm" x-data="{ mobileOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between gap-4">
                <div class="flex items-center gap-6">
                    <a href="{{ $user?->isAdmin() ? route('admin.dashboard') : route('home') }}" class="flex items-center gap-2.5 shrink-0">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-600 text-white font-bold text-lg shadow-sm">AT</span>
                        <div class="leading-tight">
                            <span class="block font-bold text-slate-900 dark:text-slate-100 tracking-tight">AgencyTrust <span class="text-emerald-600 dark:text-emerald-400">BD</span></span>
                            <span class="block text-[11px] text-slate-500 dark:text-slate-400">Verified Migration &amp; Study</span>
                        </div>
                    </a>

                    <nav class="hidden md:flex items-center gap-1 text-sm font-medium">
                        @guest
                            <a href="{{ route('home') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('home') ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white' }}">Home</a>
                            <a href="{{ route('agencies.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('agencies.*') ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white' }}">Find Agencies</a>
                            <a href="{{ route('reviews.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('reviews.*') ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white' }}">Reviews</a>
                        @else
                            @if($user->isClient())
                                <a href="{{ route('client.dashboard') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('client.dashboard') ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">Dashboard</a>
                                <a href="{{ route('agencies.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('agencies.*') ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white' }}">Find Agencies</a>
                                <a href="{{ route('reviews.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('reviews.*') ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white' }}">Reviews</a>
                                <a href="{{ route('client.requests.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('client.requests.*') ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">My Requests</a>
                                <a href="{{ route('client.saved.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('client.saved.*') ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">Saved</a>
                            @elseif($user->isAgency())
                                <a href="{{ route('agency.dashboard') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('agency.dashboard') ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">Agency Hub</a>
                                <a href="{{ route('agency.leads.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('agency.leads.*') ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">Leads</a>
                                <a href="{{ route('agency.reviews.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('agency.reviews.*') ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">Reviews</a>
                            @elseif($user->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-slate-900 dark:bg-emerald-600 text-white' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">Admin Overview</a>
                                <a href="{{ route('admin.verifications.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('admin.verifications.*') ? 'bg-slate-900 dark:bg-emerald-600 text-white' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">Verifications</a>
                                <a href="{{ route('admin.reviews.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('admin.reviews.*') ? 'bg-slate-900 dark:bg-emerald-600 text-white' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">Reviews Queue</a>
                                <a href="{{ route('admin.reports.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('admin.reports.*') ? 'bg-slate-900 dark:bg-emerald-600 text-white' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">Scam Reports</a>
                                <a href="{{ route('admin.audit-log.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('admin.audit-log.*') ? 'bg-slate-900 dark:bg-emerald-600 text-white' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">Audit Log</a>
                            @endif
                        @endguest
                    </nav>
                </div>

                <div class="hidden md:flex items-center gap-3">
                    <x-theme-toggle />

                    @guest
                        <a href="{{ route('login') }}" class="px-3.5 py-2 text-sm font-medium text-slate-700 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white">Sign In</a>
                        <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-semibold rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 shadow-sm">Get Started</a>
                    @else
                        @if($user->isAdmin())
                            <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                                <button type="button" @click="open = !open" :aria-expanded="open.toString()"
                                    class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold bg-slate-900 dark:bg-slate-800 text-white border border-slate-800 dark:border-slate-700 hover:bg-slate-800 dark:hover:bg-slate-700 transition-colors">
                                    <svg class="h-3.5 w-3.5 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3 5 6v5c0 4.5 2.9 8.2 7 10 4.1-1.8 7-5.5 7-10V6l-7-3Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4" />
                                    </svg>
                                    <span>Admin</span>
                                    <svg class="h-3.5 w-3.5 text-slate-300 transition-transform" :class="{ 'rotate-180': open }" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                                    </svg>
                                </button>

                                <div x-show="open" x-cloak x-transition.origin.top.right
                                    class="absolute right-0 mt-2 w-52 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-lg py-1.5 text-sm text-slate-700 dark:text-slate-200 z-50">
                                    @if(\Illuminate\Support\Facades\Route::has('admin.settings'))
                                        <a href="{{ route('admin.settings') }}" class="block px-4 py-2 font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-emerald-700 dark:hover:text-emerald-400">
                                            Platform Settings
                                        </a>
                                    @else
                                        <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-emerald-700 dark:hover:text-emerald-400">
                                            Admin Overview
                                        </a>
                                    @endif
                                    <a href="{{ route('home') }}" class="block px-4 py-2 text-xs font-medium text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-emerald-700 dark:hover:text-emerald-400">
                                        View Public Site
                                    </a>
                                    <div class="my-1 border-t border-slate-100 dark:border-slate-800"></div>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-2 font-medium text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/50">
                                            Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                                <button type="button" @click="open = !open" :aria-expanded="open.toString()"
                                    class="inline-flex items-center gap-2 pl-1.5 pr-3 py-1 rounded-full text-xs font-semibold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 hover:bg-slate-200/70 dark:hover:bg-slate-700 transition-colors">
                                    <x-avatar
                                        :src="$user->isAgency() ? $user->agency?->logo_url : $user->avatar_url"
                                        :name="$user->isAgency() ? ($user->agency?->agency_name ?? $user->full_name) : $user->full_name"
                                        size="xs"
                                        :tone="$user->isWorker() ? 'sky' : 'emerald'" />
                                    <span>{{ $user->full_name }}</span>
                                    <span class="text-emerald-700 dark:text-emerald-400">({{ $user->role->value }})</span>
                                    <svg class="h-3.5 w-3.5 text-slate-500 dark:text-slate-400 transition-transform" :class="{ 'rotate-180': open }" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                                    </svg>
                                </button>

                                <div x-show="open" x-cloak x-transition.origin.top.right
                                    class="absolute right-0 mt-2 w-52 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-lg py-1.5 text-sm text-slate-700 dark:text-slate-200 z-50">
                                    <a href="{{ $user->isAgency() ? route('agency.profile.edit') : route('client.profile.edit') }}"
                                        class="block px-4 py-2 font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-emerald-700 dark:hover:text-emerald-400">
                                        My Profile
                                    </a>
                                    <div class="my-1 border-t border-slate-100 dark:border-slate-800"></div>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-2 font-medium text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/50">
                                            Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endif
                    @endguest
                </div>

                <div class="md:hidden flex items-center gap-1.5">
                    <x-theme-toggle />
                    <button @click="mobileOpen = !mobileOpen" type="button" class="p-2 rounded-lg text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800" aria-label="Toggle Menu">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div x-show="mobileOpen" x-cloak class="md:hidden border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-4 py-3 space-y-1 text-sm">
            @guest
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('home') ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 font-semibold' : 'hover:bg-slate-100 dark:hover:bg-slate-800' }}">Home</a>
                <a href="{{ route('agencies.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('agencies.*') ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 font-semibold' : 'hover:bg-slate-100 dark:hover:bg-slate-800' }}">Find Agencies</a>
                <a href="{{ route('reviews.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('reviews.*') ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 font-semibold' : 'hover:bg-slate-100 dark:hover:bg-slate-800' }}">Reviews</a>
            @else
                @if($user->isClient())
                    <a href="{{ route('client.dashboard') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('client.dashboard') ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 font-semibold' : 'hover:bg-slate-100 dark:hover:bg-slate-800' }}">Dashboard</a>
                    <a href="{{ route('agencies.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('agencies.*') ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 font-semibold' : 'hover:bg-slate-100 dark:hover:bg-slate-800' }}">Find Agencies</a>
                    <a href="{{ route('reviews.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('reviews.*') ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 font-semibold' : 'hover:bg-slate-100 dark:hover:bg-slate-800' }}">Reviews</a>
                    <a href="{{ route('client.profile.edit') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">My Profile</a>
                    <a href="{{ route('client.requests.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">My Sent Requests</a>
                    <a href="{{ route('client.saved.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">Saved Agencies</a>
                @elseif($user->isAgency())
                    <a href="{{ route('agency.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">Agency Dashboard</a>
                    <a href="{{ route('agency.profile.edit') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">Profile &amp; Licenses</a>
                    <a href="{{ route('agency.leads.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">Incoming Leads</a>
                    <a href="{{ route('agency.reviews.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">Reviews &amp; Replies</a>
                @elseif($user->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">Admin Dashboard</a>
                    <a href="{{ route('admin.verifications.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">Agency Verifications</a>
                    <a href="{{ route('admin.reviews.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">Review Moderation</a>
                    <a href="{{ route('admin.reports.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">Scam Reports</a>
                    <a href="{{ route('admin.audit-log.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">Audit Log</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="pt-2 border-t border-slate-100 dark:border-slate-800">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-rose-600 dark:text-rose-400 font-medium hover:bg-rose-50 dark:hover:bg-rose-950/50">Logout</button>
                </form>
            @endguest
            @guest
                <div class="pt-2 border-t border-slate-100 dark:border-slate-800 flex gap-2">
                    <a href="{{ route('login') }}" class="flex-1 text-center px-3 py-2 rounded-lg border border-slate-300 dark:border-slate-700 font-medium">Sign In</a>
                    <a href="{{ route('register') }}" class="flex-1 text-center px-3 py-2 rounded-lg bg-emerald-600 text-white font-semibold">Register</a>
                </div>
            @endguest
        </div>
    </header>

    <main class="flex-1 page-enter">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
            <x-flash-messages />
        </div>
        @yield('content')
    </main>

    <footer class="bg-slate-900 dark:bg-slate-950 border-t border-slate-800 text-slate-300 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8">
                <!-- Brand & Role-Contextual Mission -->
                <div class="lg:col-span-5 space-y-3">
                    <a href="{{ $user?->isAdmin() ? route('admin.dashboard') : route('home') }}" class="inline-flex items-center gap-2.5">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-600 text-white font-bold text-base shadow-sm">AT</span>
                        <div class="leading-tight">
                            <span class="block font-bold text-white text-lg tracking-tight">AgencyTrust <span class="text-emerald-400">BD</span></span>
                            <span class="block text-[11px] text-slate-400">Verified Migration &amp; Study Abroad Platform</span>
                        </div>
                    </a>

                    @if($user?->isAgency())
                        <p class="text-sm text-slate-400 leading-relaxed max-w-md">
                            Verified Agency Partner Portal — manage incoming student and worker consultation leads, keep Trade License &amp; BMET/MoCAT credentials verified, and publish transparent replies to client reviews.
                        </p>
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-950/70 border border-emerald-800/80 text-[11px] font-semibold text-emerald-300">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                            Trade License &amp; Regulatory Verified Partner Network
                        </div>
                    @elseif($user?->isAdmin())
                        <p class="text-sm text-slate-400 leading-relaxed max-w-md">
                            Admin Gatekeeper Control — private license verification, proof-of-service review moderation, and live trust-score enforcement protecting Bangladeshi applicants.
                        </p>
                    @else
                        <p class="text-sm text-slate-400 leading-relaxed max-w-md">
                            Bangladesh's document-verified directory for Study Abroad &amp; BMET Work Permits — offering 1-click consultation matching, evidence-verified reviews, and anti-scam protection.
                        </p>
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-800 border border-slate-700 text-[11px] font-semibold text-emerald-300">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                            100% Free Consultation Matching &bull; Zero Hidden Fees
                        </div>
                    @endif
                </div>

                <!-- Role-Specific Quick Links -->
                <div class="lg:col-span-3 space-y-3">
                    @if($user?->isAgency())
                        <h3 class="text-xs font-bold uppercase tracking-wider text-white">Agency Workspace</h3>
                        <ul class="space-y-2 text-sm text-slate-400">
                            <li><a href="{{ route('agency.dashboard') }}" class="hover:text-emerald-400 transition-colors">Agency Hub &amp; Trust Meter</a></li>
                            <li><a href="{{ route('agency.profile.edit') }}" class="hover:text-emerald-400 transition-colors">Business Profile &amp; Licenses</a></li>
                            <li><a href="{{ route('agency.leads.index') }}" class="hover:text-emerald-400 transition-colors">Incoming Consultation Leads</a></li>
                            <li><a href="{{ route('agency.reviews.index') }}" class="hover:text-emerald-400 transition-colors">Verified Reviews &amp; Replies</a></li>
                        </ul>
                    @elseif($user?->isAdmin())
                        <h3 class="text-xs font-bold uppercase tracking-wider text-white">Gatekeeper Queues</h3>
                        <ul class="space-y-2 text-sm text-slate-400">
                            <li><a href="{{ route('admin.dashboard') }}" class="hover:text-emerald-400 transition-colors">Admin Overview</a></li>
                            <li><a href="{{ route('admin.verifications.index') }}" class="hover:text-emerald-400 transition-colors">Agency Verifications</a></li>
                            <li><a href="{{ route('admin.reviews.index') }}" class="hover:text-emerald-400 transition-colors">Review Evidence Queue</a></li>
                            <li><a href="{{ route('admin.reports.index') }}" class="hover:text-emerald-400 transition-colors">Scam Reports &amp; Trust Control</a></li>
                        </ul>
                    @elseif($user?->isClient())
                        <h3 class="text-xs font-bold uppercase tracking-wider text-white">My Portal</h3>
                        <ul class="space-y-2 text-sm text-slate-400">
                            <li><a href="{{ route('client.dashboard') }}" class="hover:text-emerald-400 transition-colors">Applicant Dashboard</a></li>
                            <li><a href="{{ route('client.profile.edit') }}" class="hover:text-emerald-400 transition-colors">Update My Profile</a></li>
                            <li><a href="{{ route('client.requests.index') }}" class="hover:text-emerald-400 transition-colors">My Consultation Requests</a></li>
                            <li><a href="{{ route('client.saved.index') }}" class="hover:text-emerald-400 transition-colors">Saved / Shortlisted Agencies</a></li>
                        </ul>
                    @else
                        <h3 class="text-xs font-bold uppercase tracking-wider text-white">Explore Directory</h3>
                        <ul class="space-y-2 text-sm text-slate-400">
                            <li><a href="{{ route('home') }}" class="hover:text-emerald-400 transition-colors">Home</a></li>
                            <li><a href="{{ route('agencies.index') }}" class="hover:text-emerald-400 transition-colors">Verified Agencies</a></li>
                            <li><a href="{{ route('agencies.index', ['bmet_only' => 1, 'filter_submitted' => 1]) }}" class="hover:text-emerald-400 transition-colors">BMET Licensed Agencies</a></li>
                            <li><a href="{{ route('reviews.index') }}" class="hover:text-emerald-400 transition-colors">Country-Wise Verified Reviews</a></li>
                        </ul>
                    @endif
                </div>

                <!-- Trust & Verification Standards -->
                <div class="lg:col-span-2 space-y-3">
                    @if($user?->isAgency())
                        <h3 class="text-xs font-bold uppercase tracking-wider text-white">Trust Score Criteria</h3>
                        <ul class="space-y-2 text-xs text-slate-400">
                            <li>Trade License, NID &amp; Office (+50%)</li>
                            <li>BMET RL / MoCAT License (+20%)</li>
                            <li>Verified 4–5★ Reviews (+20%)</li>
                            <li>Lead Response Activity (+10%)</li>
                        </ul>
                    @elseif($user?->isAdmin())
                        <h3 class="text-xs font-bold uppercase tracking-wider text-white">Compliance Policy</h3>
                        <ul class="space-y-2 text-xs text-slate-400">
                            <li>Mandatory Base &amp; License Audit</li>
                            <li>Private Proof-of-Service Review</li>
                            <li>Immutable Anti-Deletion Policy</li>
                            <li>Real-Time Trust Score Enforcement</li>
                        </ul>
                    @else
                        <h3 class="text-xs font-bold uppercase tracking-wider text-white">Platform Directory</h3>
                        <ul class="space-y-2 text-sm text-slate-400">
                            <li><a href="{{ route('agencies.index', ['service' => 'Study Abroad', 'filter_submitted' => 1]) }}" class="hover:text-emerald-400 transition-colors">Study Abroad Agencies</a></li>
                            <li><a href="{{ route('agencies.index', ['service' => 'Work Permit', 'filter_submitted' => 1]) }}" class="hover:text-emerald-400 transition-colors">Work Permit Agencies</a></li>
                            <li><a href="{{ route('reviews.index') }}" class="hover:text-emerald-400 transition-colors">Evidence-Verified Reviews</a></li>
                        </ul>
                    @endif
                </div>

                <!-- Support & Compliance -->
                <div class="lg:col-span-2 space-y-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-white">Support &amp; Office</h3>
                    <ul class="space-y-2 text-xs text-slate-400">
                        <li>Dhaka, Bangladesh</li>
                        <li><a href="mailto:support@agencytrust.bd" class="hover:text-emerald-400 transition-colors">support@agencytrust.bd</a></li>
                        <li>Sun–Thu, 9:00 AM – 6:00 PM BST</li>
                    </ul>

                    <div class="pt-2 space-y-1.5 text-xs">
                        @guest
                            <div><a href="{{ route('register') }}" class="font-semibold text-emerald-400 hover:underline">Create Free Account &rarr;</a></div>
                            <div><a href="{{ route('login') }}" class="text-slate-400 hover:text-white transition-colors">Partner &amp; User Sign In</a></div>
                        @else
                            <a href="{{ route('home') }}" class="inline-block text-slate-400 hover:text-emerald-400 transition-colors">
                                View Public Homepage &rarr;
                            </a>
                        @endguest
                    </div>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-slate-800/80 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} AgencyTrust BD. All rights reserved.</p>
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 text-slate-400">
                    <a href="{{ route('pages.about') }}" class="hover:text-emerald-400 transition-colors">About Us</a>
                    <a href="{{ route('pages.faq') }}" class="hover:text-emerald-400 transition-colors">FAQ</a>
                    <a href="{{ route('pages.contact') }}" class="hover:text-emerald-400 transition-colors">Contact</a>
                    <a href="{{ route('pages.privacy') }}" class="hover:text-emerald-400 transition-colors">Privacy Policy</a>
                    <a href="{{ route('pages.terms') }}" class="hover:text-emerald-400 transition-colors">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <x-password-toggle-script />
    <x-file-preview-script />
    @stack('scripts')
</body>
</html>
