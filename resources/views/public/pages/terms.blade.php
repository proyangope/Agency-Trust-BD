@extends('layouts.app')

@section('title', 'Terms of Service — AgencyTrust BD')
@section('meta_description', 'Review the Terms of Service governing agency verification, free consultation matching, immutable reviews, and anti-scam enforcement on AgencyTrust BD.')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-8 shadow-sm space-y-6">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 dark:text-slate-100">Terms of Service</h1>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Last updated: {{ date('F Y') }}</p>
            </div>

            <section class="space-y-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                <h2 class="text-base font-bold text-slate-900 dark:text-slate-100">1. Platform Role &amp; Free Matching</h2>
                <p>AgencyTrust BD is an independent verification directory and free consultation-matching platform. We do not issue visas, guarantee university admissions, or charge applicants middleman fees. Always verify official government/university invoices before making any payment to an agency.</p>
            </section>

            <section class="space-y-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                <h2 class="text-base font-bold text-slate-900 dark:text-slate-100">2. Agency Verification &amp; Conduct</h2>
                <p>Agencies must submit authentic, valid documents (Trade License, Owner NID, office details, and applicable BMET RL or MoCAT/ATAB licenses). Misrepresentation, unauthorized upfront fee demands, or fraudulent behavior may result in Trust Score penalties, suspension, or permanent blacklisting.</p>
            </section>

            <section class="space-y-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                <h2 class="text-base font-bold text-slate-900 dark:text-slate-100">3. Immutable Review Policy</h2>
                <p>New client reviews appear publicly immediately with an <strong>Unverified</strong> badge and do not affect an agency's Trust Score until an administrator verifies the submitted Proof of Service and upgrades it to <strong>Evidence Verified</strong>. Agencies may publish one official reply per approved review and cannot edit, hide, or delete client reviews. Administrators may reject and hide spam, abusive, or fraudulent submissions.</p>
            </section>

            <section class="space-y-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                <h2 class="text-base font-bold text-slate-900 dark:text-slate-100">4. Account Integrity</h2>
                <p>Users must provide accurate contact information and verify ownership of their email address. Disposable email accounts, automated scraping, or abuse of consultation/review forms may lead to account restriction.</p>
            </section>

            <section class="space-y-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                <h2 class="text-base font-bold text-slate-900 dark:text-slate-100">5. Changes &amp; Inquiries</h2>
                <p>We may update these terms as platform services evolve. For legal or compliance inquiries, email <a href="mailto:support@agencytrust.bd" class="font-semibold text-emerald-700 dark:text-emerald-400 hover:underline">support@agencytrust.bd</a>.</p>
            </section>
        </div>
    </div>
@endsection
