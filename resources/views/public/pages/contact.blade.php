@extends('layouts.app')

@section('title', 'Contact Us — AgencyTrust BD')
@section('meta_description', 'Reach the AgencyTrust BD support team in Dhaka for agency verification inquiries, account help, or anti-scam report assistance.')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-8 shadow-sm space-y-4">
            <h1 class="text-3xl font-extrabold text-slate-900 dark:text-slate-100">Contact AgencyTrust BD</h1>
            <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400 leading-relaxed">
                Have a question about agency verification, your applicant profile, or a suspicious migration offer? Our Dhaka team is here to help.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-3">
                <h2 class="text-lg font-bold text-slate-900 dark:text-slate-100">Support &amp; Office Details</h2>
                <dl class="space-y-3 text-sm text-slate-600 dark:text-slate-400">
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Office Location</dt>
                        <dd class="font-medium text-slate-900 dark:text-slate-100 mt-0.5">Dhaka, Bangladesh</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Email Support</dt>
                        <dd class="mt-0.5">
                            <a href="mailto:support@agencytrust.bd" class="font-semibold text-emerald-700 dark:text-emerald-400 hover:underline">support@agencytrust.bd</a>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Support Hours</dt>
                        <dd class="font-medium text-slate-900 dark:text-slate-100 mt-0.5">Sunday – Thursday, 9:00 AM – 6:00 PM (BST)</dd>
                    </div>
                </dl>
            </div>

            <div class="bg-rose-50/70 dark:bg-rose-950/40 rounded-2xl border border-rose-200 dark:border-rose-800/80 p-6 shadow-sm space-y-3">
                <h2 class="text-lg font-bold text-rose-900 dark:text-rose-200">Report Fraud or Misconduct</h2>
                <p class="text-sm text-rose-800/90 dark:text-rose-200/90 leading-relaxed">
                    To protect applicants, please submit fraud complaints directly through the agency's profile page using the <strong>Report Scam</strong> button with your supporting receipt or chat screenshot. All evidence is kept private and reviewed solely by our Gatekeeper team.
                </p>
                <a href="{{ route('agencies.index') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold">
                    Find Agency to Report &rarr;
                </a>
            </div>
        </div>
    </div>
@endsection
