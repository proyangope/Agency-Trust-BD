<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#080b17">
    <title>@yield('title', $siteSettings['site_name'] ?? config('app.name'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen text-slate-100">
    <header class="sticky top-0 z-50 border-b border-white/8 bg-[#080b17]/88 backdrop-blur-xl">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3 text-lg font-black tracking-[0.08em]">
                <span class="grid size-9 place-items-center rounded-xl border border-cyan-300/30 bg-cyan-300/10 text-sm text-cyan-300">AT</span>
                <span>{{ $siteSettings['site_name'] ?? 'AgencyTrust BD' }}</span>
            </a>
            <div class="hidden items-center gap-7 text-sm font-semibold md:flex">
                <a href="{{ route('agencies.index') }}" class="text-slate-300 transition hover:text-cyan-300">Agency Directory</a>
                <a href="{{ route('home') }}#how-it-works" class="text-slate-300 transition hover:text-cyan-300">How It Works</a>
                <a href="{{ route('home') }}#trust-network" class="text-slate-300 transition hover:text-cyan-300">Verified Network</a>
                @auth
                    @if(auth()->user()->role === 'AGENCY')
                        <a href="{{ route('agency.dashboard') }}" class="text-slate-300">Agency Portal</a>
                    @elseif(auth()->user()->role === 'ADMIN')
                        <a href="{{ route('admin.dashboard') }}" class="text-slate-300">Admin Portal</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="text-slate-300">Dashboard</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">@csrf <button class="rounded-xl border border-white/10 px-4 py-2 text-slate-300">Logout</button></form>
                @else
                    <a href="{{ route('login') }}" class="text-slate-300">Sign in</a>
                    <a href="{{ route('register') }}" class="rounded-xl bg-gradient-to-r from-cyan-300 to-violet-400 px-5 py-2.5 font-bold text-slate-950">Create account</a>
                @endauth
            </div>
        </nav>
    </header>
    @if(session('success'))
        <div class="mx-auto mt-4 max-w-7xl px-5"><div class="rounded-xl border border-emerald-300/20 bg-emerald-300/8 px-4 py-3 text-sm text-emerald-300">{{ session('success') }}</div></div>
    @endif
    @yield('content')

    <footer class="mt-24 border-t border-white/8 text-slate-400">
        <div class="mx-auto max-w-7xl px-5 py-14">
            <div class="grid gap-10 lg:grid-cols-[1.35fr_.7fr_.7fr_1fr]">
                <div>
                    <a href="{{ route('home') }}" class="flex items-center gap-3 font-black tracking-[0.08em] text-white">
                        <span class="grid size-10 place-items-center rounded-xl border border-cyan-300/30 bg-cyan-300/10 text-xs text-cyan-300">AT</span>
                        <span>{{ $siteSettings['site_name'] ?? 'AgencyTrust BD' }}</span>
                    </a>
                    <p class="mt-5 max-w-sm text-sm leading-7">{{ $siteSettings['footer_description'] }}</p>
                    <div class="mt-6 flex flex-wrap gap-2">
                        @foreach([
                            'facebook_url' => 'FB',
                            'instagram_url' => 'IG',
                            'linkedin_url' => 'IN',
                            'youtube_url' => 'YT',
                            'whatsapp_url' => 'WA',
                        ] as $key => $label)
                            @if(!empty($siteSettings[$key]))
                                <a href="{{ $siteSettings[$key] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $label }}" class="grid size-10 place-items-center rounded-xl border border-white/10 bg-white/[0.035] text-xs font-black text-slate-300 transition hover:border-cyan-300/40 hover:text-cyan-300">{{ $label }}</a>
                            @endif
                        @endforeach
                    </div>
                </div>

                <div>
                    <p class="mb-5 text-xs font-bold uppercase tracking-[0.22em] text-cyan-300">Explore</p>
                    <div class="grid gap-3 text-sm">
                        <a href="{{ route('agencies.index') }}" class="transition hover:text-cyan-300">Agency directory</a>
                        <a href="{{ route('register') }}" class="transition hover:text-cyan-300">Create account</a>
                        <a href="{{ route('login') }}" class="transition hover:text-cyan-300">Member sign in</a>
                        <a href="{{ route('home') }}#how-it-works" class="transition hover:text-cyan-300">How it works</a>
                    </div>
                </div>

                <div>
                    <p class="mb-5 text-xs font-bold uppercase tracking-[0.22em] text-cyan-300">Safety</p>
                    <div class="grid gap-3 text-sm">
                        <span>Document verification</span>
                        <span>Evidence reviews</span>
                        <span>Lead tracking</span>
                        <span>Admin trust control</span>
                    </div>
                </div>

                <div>
                    <p class="mb-5 text-xs font-bold uppercase tracking-[0.22em] text-cyan-300">Contact</p>
                    <div class="grid gap-4 text-sm">
                        @if(!empty($siteSettings['support_email']))
                            <a href="mailto:{{ $siteSettings['support_email'] }}" class="break-all transition hover:text-cyan-300">
                                <span class="mb-1 block text-[10px] uppercase tracking-widest text-slate-600">Email</span>{{ $siteSettings['support_email'] }}
                            </a>
                        @endif
                        @if(!empty($siteSettings['support_phone']))
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings['support_phone']) }}" class="transition hover:text-cyan-300">
                                <span class="mb-1 block text-[10px] uppercase tracking-widest text-slate-600">Phone</span>{{ $siteSettings['support_phone'] }}
                            </a>
                        @endif
                        @if(!empty($siteSettings['address']))
                            <p><span class="mb-1 block text-[10px] uppercase tracking-widest text-slate-600">Office</span>{{ $siteSettings['address'] }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="mt-12 flex flex-col gap-4 border-t border-white/8 pt-6 text-xs text-slate-600 md:flex-row md:items-center md:justify-between">
                <p>© {{ date('Y') }} {{ $siteSettings['copyright_text'] }}</p>
                <div class="flex flex-wrap gap-5"><a href="{{ route('privacy') }}" class="hover:text-cyan-300">{{ $siteSettings['privacy_title'] ?? 'Privacy policy' }}</a><a href="{{ route('terms') }}" class="hover:text-cyan-300">{{ $siteSettings['terms_title'] ?? 'Terms of service' }}</a><a href="{{ route('scam-reporting') }}" class="hover:text-cyan-300">{{ $siteSettings['scam_title'] ?? 'Scam reporting' }}</a></div>
            </div>
        </div>
    </footer>
</body>
</html>
