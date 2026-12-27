@extends('layouts.app')

@section('title', 'Privacy Policy — AgencyTrust BD')
@section('meta_description', 'Read the AgencyTrust BD Privacy Policy detailing how we protect applicant profiles, agency verification documents, and Proof of Service files.')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-8 shadow-sm space-y-6">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 dark:text-slate-100">Privacy Policy</h1>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Last updated: {{ date('F Y') }}</p>
            </div>

            <section class="space-y-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                <h2 class="text-base font-bold text-slate-900 dark:text-slate-100">1. Information We Collect</h2>
                <p>When you register on AgencyTrust BD as a Student, Migrant Worker, Tourist, or Agency, we collect account credentials (name, verified email address, phone number, and hashed password), optional profile photos, and the text-based preference details you choose to enter in your profile.</p>
            </section>

            <section class="space-y-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                <h2 class="text-base font-bold text-slate-900 dark:text-slate-100">2. Confidential Storage of Verification &amp; Proof Files</h2>
                <p>Agency verification documents (Trade License, Owner NID, office signboard photo, BMET RL, MoCAT/ATAB certificates), review Proof of Service files, and scam report evidence are stored strictly in private, non-public storage and are accessible exclusively to authorized platform administrators. Reviewer emails, phone numbers, and proof files are never displayed on public pages.</p>
            </section>

            <section class="space-y-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                <h2 class="text-base font-bold text-slate-900 dark:text-slate-100">3. How Your Information Is Shared</h2>
                <p>Your consultation profile snapshot is shared with an agency <strong>only</strong> when you explicitly click to request a consultation with that specific agency. We never sell or rent user personal data to third-party brokers or advertisers.</p>
            </section>

            <section class="space-y-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                <h2 class="text-base font-bold text-slate-900 dark:text-slate-100">4. Security &amp; Cookies</h2>
                <p>Passwords are stored with strong one-way hashing, sessions use encrypted HTTP-only cookies, and email ownership is verified via time-limited 6-digit OTP codes. We use lightweight local storage solely to remember your Light/Dark mode theme preference.</p>
            </section>

            <section class="space-y-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                <h2 class="text-base font-bold text-slate-900 dark:text-slate-100">5. Your Rights &amp; Contact</h2>
                <p>You may update your profile details at any time from your dashboard. For data correction, account closure, or privacy questions, contact <a href="mailto:support@agencytrust.bd" class="font-semibold text-emerald-700 dark:text-emerald-400 hover:underline">support@agencytrust.bd</a>.</p>
            </section>
        </div>
    </div>
@endsection
