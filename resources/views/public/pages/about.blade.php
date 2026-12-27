@extends('layouts.app')

@section('title', 'About Us — AgencyTrust BD')
@section('meta_description', 'Learn how AgencyTrust BD protects Bangladeshi students, migrant workers, and tourists with document-verified agencies, live Trust Scores, and immutable reviews.')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-8 shadow-sm space-y-4">
            <span class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 text-xs font-semibold">
                Anti-Scam Verification Platform
            </span>
            <h1 class="text-3xl font-extrabold text-slate-900 dark:text-slate-100">About AgencyTrust BD</h1>
            <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400 leading-relaxed">
                AgencyTrust BD is a document-verified discovery and consultation-matching directory built to protect Bangladeshi students, migrant workers, and tourists from unlicensed intermediaries and hidden fees.
            </p>
            <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400 leading-relaxed">
                Every agency listed in our public directory must pass mandatory Admin verification of its Trade License, Owner NID, and physical office records before it becomes searchable. Consultation matching is 100% free for applicants.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-2">
                <h2 class="text-lg font-bold text-slate-900 dark:text-slate-100">Live Trust Score Formula</h2>
                <ul class="text-sm text-slate-600 dark:text-slate-400 space-y-1.5 list-disc list-inside">
                    <li>Base Documents (Trade License, NID, Office): <strong>+50%</strong></li>
                    <li>Regulatory License (BMET RL or MoCAT/ATAB): <strong>+20%</strong></li>
                    <li>Evidence-Verified 4–5★ Reviews: <strong>+20%</strong></li>
                    <li>Lead Response Activity: <strong>+10%</strong></li>
                    <li>Confirmed Scam / Compliance Penalties: <strong>deducted live</strong></li>
                </ul>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-2">
                <h2 class="text-lg font-bold text-slate-900 dark:text-slate-100">Who We Serve</h2>
                <ul class="text-sm text-slate-600 dark:text-slate-400 space-y-1.5 list-disc list-inside">
                    <li><strong>Students</strong> applying for Study Abroad programs worldwide</li>
                    <li><strong>Migrant Workers</strong> seeking BMET-verified work permits</li>
                    <li><strong>Tourists</strong> planning visit &amp; travel visa applications</li>
                    <li><strong>Verified Agencies</strong> earning trust through transparent service</li>
                </ul>
            </div>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('agencies.index') }}" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm">
                Browse Verified Agencies
            </a>
            <a href="{{ route('pages.contact') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-sm font-semibold hover:bg-slate-50 dark:hover:bg-slate-800">
                Contact Our Team
            </a>
        </div>
    </div>
@endsection
