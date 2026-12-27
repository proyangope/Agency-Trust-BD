@extends('layouts.app')

@section('title', 'Frequently Asked Questions — AgencyTrust BD')
@section('meta_description', 'Answers to common questions about verified agencies, Trust Scores, Evidence Verified vs Unverified reviews, and free consultation matching on AgencyTrust BD.')

@section('content')
    @php
        $faqs = [
            [
                'q' => 'Is AgencyTrust BD free for Students, Workers, and Tourists?',
                'a' => 'Yes. Creating an account, browsing verified agencies, reading country-wise reviews, and sending 1-click consultation requests are 100% free with zero hidden fees.',
            ],
            [
                'q' => 'What is the difference between Unverified and Evidence Verified reviews?',
                'a' => 'Newly submitted reviews publish immediately with an amber Unverified badge so users see feedback right away, without affecting the agency Trust Score. Once an Admin verifies the private Proof of Service receipt or visa copy, the review earns the green Evidence Verified badge and counts toward the Trust Score.',
            ],
            [
                'q' => 'Can an agency delete or hide a negative review?',
                'a' => 'No. Under our immutable review policy, agencies can post one official public reply per verified review, but cannot delete, edit, or hide client reviews. Only Admins can reject and hide spam or abusive content.',
            ],
            [
                'q' => 'Are my documents and Proof of Service files visible to the public?',
                'a' => 'Never. Agency verification papers, review proof receipts, and scam report evidence are stored privately outside the public webroot and viewed exclusively by authorized Admins.',
            ],
            [
                'q' => 'How is an agency Trust Score calculated?',
                'a' => 'Base Documents (Trade License, Owner NID & Office) contribute +50%, Regulatory Licenses (BMET RL or MoCAT/ATAB) +20%, Evidence-Verified 4–5★ Reviews +20%, and Lead Response Activity +10%, minus any confirmed compliance or scam penalties.',
            ],
            [
                'q' => 'How can an agency get verified and listed?',
                'a' => 'Register an Agency account, verify your email via 6-digit OTP, complete your public business details, and upload your Trade License, Owner NID, office photo, and optional BMET/MoCAT license. Your agency stays hidden until an Admin approves your submission.',
            ],
        ];
    @endphp

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 dark:text-slate-100">Frequently Asked Questions</h1>
            <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400 mt-1">Everything you need to know about safe study abroad, work permit, and tourist visa matching.</p>
        </div>

        <div class="space-y-3" x-data="{ openIndex: 0 }">
            @foreach($faqs as $idx => $faq)
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
                    <button type="button" @click="openIndex = openIndex === {{ $idx }} ? null : {{ $idx }}"
                        :aria-expanded="(openIndex === {{ $idx }}).toString()"
                        class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 font-semibold text-sm sm:text-base text-slate-900 dark:text-slate-100 hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors">
                        <span>{{ $faq['q'] }}</span>
                        <svg class="h-4 w-4 shrink-0 text-slate-500 dark:text-slate-400 transition-transform" :class="{ 'rotate-180': openIndex === {{ $idx }} }" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <div x-show="openIndex === {{ $idx }}" x-cloak class="px-6 pb-5 text-sm text-slate-600 dark:text-slate-400 leading-relaxed border-t border-slate-100 dark:border-slate-800 pt-3">
                        {{ $faq['a'] }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
