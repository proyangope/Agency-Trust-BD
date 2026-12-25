<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AgencyTrust BD — Verified Overseas Education & Migration Directory')</title>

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
<body class="min-h-screen bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 antialiased flex flex-col">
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
                        @if(! $user?->isAdmin())
                            <a href="{{ route('home') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('home') ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white' }}">Home</a>
                        @endif
                        @if(! ($user?->isAgency() || $user?->isAdmin()))
                            <a href="{{ route('agencies.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('agencies.*') ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white' }}">Find Agencies</a>
                            <a href="{{ route('reviews.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('reviews.*') ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white' }}">Reviews</a>
                        @endif

                        @auth
                            @if($user->isClient())
                                <a href="{{ route('client.dashboard') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('client.dashboard') ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">Dashboard</a>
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
                            @endif
                        @endauth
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
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 hover:bg-slate-200/70 dark:hover:bg-slate-700 transition-colors">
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
            @if(! $user?->isAdmin())
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">Home</a>
            @endif
            @if(! ($user?->isAgency() || $user?->isAdmin()))
                <a href="{{ route('agencies.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">Find Agencies</a>
                <a href="{{ route('reviews.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('reviews.*') ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 font-semibold' : 'hover:bg-slate-100 dark:hover:bg-slate-800' }}">Reviews</a>
            @endif
            @auth
                @if($user->isClient())
                    <a href="{{ route('client.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">Dashboard</a>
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
                @endif
                <form method="POST" action="{{ route('logout') }}" class="pt-2 border-t border-slate-100 dark:border-slate-800">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-rose-600 dark:text-rose-400 font-medium hover:bg-rose-50 dark:hover:bg-rose-950/50">Logout</button>
                </form>
            @else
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

    <footer class="bg-slate-900 text-slate-300 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
            <div>
                <p class="font-bold text-white text-lg">AgencyTrust BD</p>
                <p class="text-sm text-slate-400 mt-1">Verified Directory, 1-Click Consultation Matching &amp; Anti-Scam Platform for Bangladeshi Students &amp; Migrant Workers.</p>
            </div>
            <div class="flex flex-wrap gap-5 text-sm">
                <a href="{{ route('agencies.index') }}" class="hover:text-white">Verified Directory</a>
                <a href="{{ route('agencies.index', ['bmet_only' => 1, 'filter_submitted' => 1]) }}" class="hover:text-white">BMET Licensed Agencies</a>
                <a href="{{ route('register') }}" class="hover:text-white">Create Free Account</a>
                <a href="{{ route('admin.login') }}" class="text-slate-500 hover:text-slate-300">Admin Gatekeeper</a>
            </div>
        </div>
    </footer>

    <x-password-toggle-script />
    @stack('scripts')
</body>
</html>
