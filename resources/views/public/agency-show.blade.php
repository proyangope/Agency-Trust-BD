@extends('layouts.app')

@section('title', $agency->agency_name . ' — AgencyTrust BD')
@section('meta_description', 'View Trust Score breakdown, services, target countries, direct contact, and client reviews for ' . $agency->agency_name . ' on AgencyTrust BD.')

@section('content')
    @php
        $user = auth()->user();
        $avgRating = $agency->approved_reviews_avg_rating ? round((float) $agency->approved_reviews_avg_rating, 1) : 0;
        $reviewCount = $agency->approved_reviews_count ?? 0;
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{ reviewModal: {{ $errors->hasAny(['country', 'rating', 'review_text', 'proof_doc']) ? 'true' : 'false' }}, scamModal: {{ $errors->hasAny(['reason', 'evidence_doc']) ? 'true' : 'false' }} }">
        @if(! $agency->isApproved())
            <div class="mb-6 rounded-2xl bg-amber-50 dark:bg-amber-950/50 border border-amber-200 dark:border-amber-800/80 px-5 py-4 text-sm text-amber-900 dark:text-amber-200 font-medium">
                Preview Mode: This agency is currently <strong>{{ $agency->status->value }}</strong> and is hidden from public directory searches.
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Main Column -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Agency Header Card -->
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                        <div class="flex items-start gap-4">
                            @if($agency->logo_url)
                                <img src="{{ $agency->logo_url }}" alt="{{ $agency->agency_name }}" class="h-16 w-16 rounded-2xl object-cover border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900">
                            @else
                                <div class="h-16 w-16 rounded-2xl bg-emerald-100 dark:bg-emerald-950/70 text-emerald-800 dark:text-emerald-300 font-bold text-2xl flex items-center justify-center shrink-0">
                                    {{ mb_strtoupper(mb_substr($agency->agency_name, 0, 2)) }}
                                </div>
                            @endif

                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">{{ $agency->agency_name }}</h1>
                                    <x-status-pill :status="$agency->status" />
                                </div>
                                <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">{{ $agency->city ?? 'Bangladesh' }}</p>

                                <div class="flex items-center gap-2 mt-2 text-sm">
                                    <x-star-rating :rating="$avgRating" size="lg" />
                                    <span class="font-bold text-slate-900 dark:text-slate-100">{{ number_format($avgRating, 1) }}</span>
                                    <span class="text-slate-500 dark:text-slate-400">({{ $reviewCount }} evidence-verified {{ \Illuminate\Support\Str::plural('review', $reviewCount) }})</span>
                                </div>
                            </div>
                        </div>

                        @if($user?->isClient() && $agency->isApproved())
                            <form method="POST" action="{{ route('client.bookmark.toggle', $agency) }}">
                                @csrf
                                <button type="submit"
                                    class="px-3.5 py-2 rounded-xl border text-sm font-semibold {{ $isSaved ? 'bg-amber-50 dark:bg-amber-950/60 border-amber-300 dark:border-amber-700 text-amber-700 dark:text-amber-300' : 'border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                                    {{ $isSaved ? '★ Saved' : '☆ Save Agency' }}
                                </button>
                            </form>
                        @endif
                    </div>

                    @if($agency->description)
                        <p class="mt-5 text-sm text-slate-700 dark:text-slate-300 leading-relaxed">{{ $agency->description }}</p>
                    @endif

                    <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4 pt-5 border-t border-slate-100 dark:border-slate-800 text-sm">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Services Offered</p>
                            <div class="flex flex-wrap gap-1.5 mt-2">
                                @forelse($agency->services ?? [] as $service)
                                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-200 text-xs font-semibold">{{ $service }}</span>
                                @empty
                                    <span class="text-slate-400 text-xs">Not specified</span>
                                @endforelse
                            </div>
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Target Destinations</p>
                            <div class="flex flex-wrap gap-1.5 mt-2">
                                @forelse($agency->target_countries ?? [] as $country)
                                    <span class="px-2.5 py-1 rounded-lg bg-emerald-50 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 text-xs font-semibold">{{ $country }}</span>
                                @empty
                                    <span class="text-slate-400 text-xs">Not specified</span>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 pt-5 border-t border-slate-100 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sm">
                        <div>
                            <p class="font-semibold text-slate-800 dark:text-slate-200">Office Location</p>
                            <p class="text-slate-600 dark:text-slate-400">{{ $agency->office_address ?? 'Address pending update' }}</p>
                        </div>
                        @if($agency->google_maps_url)
                            <a href="{{ $agency->google_maps_url }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-semibold text-xs hover:bg-slate-50 dark:hover:bg-slate-800 shrink-0">
                                View on Google Maps &rarr;
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Client Reviews Section -->
                <div id="verified-reviews" class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h2 class="text-xl font-bold text-slate-900 dark:text-slate-100">Evidence-Verified Client Reviews</h2>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Reviews cannot be deleted or hidden by agencies. New reviews appear immediately as Unverified and earn the Evidence Verified badge once Admin verifies the Proof of Service.</p>
                        </div>
                        @if($user?->isClient() && $agency->isApproved())
                            <div class="flex gap-2">
                                <button @click="reviewModal = true" type="button"
                                    class="px-3.5 py-2 rounded-xl bg-slate-900 dark:bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700">
                                    Write a Review
                                </button>
                                <button @click="scamModal = true" type="button"
                                    class="px-3.5 py-2 rounded-xl border border-rose-300 dark:border-rose-800 text-rose-700 dark:text-rose-300 bg-rose-50 dark:bg-rose-950/50 text-xs font-semibold hover:bg-rose-100 dark:hover:bg-rose-950">
                                    Report Scam
                                </button>
                            </div>
                        @endif
                    </div>

                    <!-- Country Filter Pills -->
                    <div class="flex flex-wrap items-center gap-1.5 pt-1" role="navigation" aria-label="Filter agency reviews by country">
                        <a href="{{ route('agencies.show', $agency) }}#verified-reviews"
                            class="px-3 py-1 rounded-full text-xs font-semibold border transition-colors {{ $selectedReviewCountry === '' ? 'bg-slate-900 dark:bg-emerald-600 text-white border-slate-900 dark:border-emerald-600' : 'bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700' }}">
                            All
                        </a>
                        @foreach($reviewCountries as $countryOption)
                            <a href="{{ route('agencies.show', ['agency' => $agency, 'country' => $countryOption]) }}#verified-reviews"
                                class="px-3 py-1 rounded-full text-xs font-semibold border transition-colors {{ $selectedReviewCountry === $countryOption ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700 hover:border-emerald-400 hover:text-emerald-700 dark:hover:text-emerald-400' }}">
                                {{ $countryOption }}
                            </a>
                        @endforeach
                    </div>

                    @if($reviews->isEmpty())
                        <div class="rounded-xl border border-dashed border-slate-300 dark:border-slate-700 p-8 text-center text-sm text-slate-500 dark:text-slate-400">
                            {{ $selectedReviewCountry !== '' ? 'No verified reviews found for this country yet.' : 'No evidence-verified reviews published for this agency yet.' }}
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach($reviews as $review)
                                <div class="rounded-xl border border-slate-200 dark:border-slate-800 p-4 space-y-3">
                                    <div class="flex flex-wrap items-start justify-between gap-3">
                                        <div class="flex items-center gap-3">
                                            <x-avatar :src="$review->client?->avatar_url" :name="$review->client?->full_name ?? 'Verified Seeker'" size="sm" :tone="$review->client?->isWorker() ? 'sky' : 'emerald'" />
                                            <div>
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <p class="font-bold text-sm text-slate-900 dark:text-slate-100">{{ $review->client?->full_name ?? 'Verified Seeker' }}</p>
                                                    <span class="px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-[11px] font-semibold">
                                                        {{ $review->client?->role?->shortLabel() ?? 'Student' }}
                                                    </span>
                                                </div>
                                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                                    {{ $review->moderated_at?->format('d M Y') ?? $review->created_at->format('d M Y') }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="flex flex-wrap items-center justify-end gap-1.5 shrink-0">
                                            @php
                                                $displayCountry = $review->country ?: ($selectedReviewCountry !== '' ? $selectedReviewCountry : collect($agency->target_countries ?? [])->first());
                                            @endphp
                                            @if($displayCountry)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-sky-50 dark:bg-sky-950/60 text-sky-700 dark:text-sky-300 border border-sky-200 dark:border-sky-800">
                                                    {{ $displayCountry }}
                                                </span>
                                            @endif
                                            @if($review->isEvidenceVerified())
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                                                    ✓ Evidence Verified
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-800">
                                                    Unverified
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <x-star-rating :rating="$review->rating" />
                                    <p class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed">{{ $review->review_text }}</p>

                                    @if($review->agency_reply)
                                        <div class="bg-slate-50 dark:bg-slate-800/70 rounded-xl p-3.5 border border-slate-200 dark:border-slate-700">
                                            <p class="text-xs font-bold text-slate-900 dark:text-slate-100">Official Agency Reply</p>
                                            <p class="text-xs text-slate-700 dark:text-slate-300 mt-1">{{ $review->agency_reply }}</p>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <div>{{ $reviews->links() }}</div>
                    @endif
                </div>
            </div>

            <!-- Right Action & Trust Score Column -->
            <aside class="space-y-6">
                <!-- Direct Consultation & Contact Card -->
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-4">
                    <h2 class="font-bold text-slate-900 dark:text-slate-100 text-lg">Connect for Free</h2>

                    @if($agency->isApproved())
                        @auth
                            @if($user->isClient())
                                @if($alreadyRequested)
                                    <a href="{{ route('client.requests.index') }}"
                                        class="block w-full text-center py-3 px-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-300 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 text-sm font-bold">
                                        ✓ Consultation Sent — Track Status
                                    </a>
                                @else
                                    <form method="POST" action="{{ route('client.consult.store', $agency) }}">
                                        @csrf
                                        <button type="submit"
                                            class="w-full py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow transition-colors">
                                            Request Free Consultation / Apply
                                        </button>
                                    </form>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 text-center">1-click sends your saved profile directly—zero re-typing.</p>
                                @endif
                            @endif
                        @else
                            <a href="{{ route('login') }}"
                                class="block w-full text-center py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow">
                                Sign In to Request Free Consultation
                            </a>
                            <p class="text-xs text-slate-500 dark:text-slate-400 text-center">
                                New here? <a href="{{ route('register') }}" class="text-emerald-700 dark:text-emerald-400 font-semibold hover:underline">Create a free Student, Worker, or Tourist account</a>.
                            </p>
                        @endauth
                    @endif

                    <div class="grid grid-cols-2 gap-2.5 pt-2">
                        @if($agency->whatsapp_url)
                            <a href="{{ $agency->whatsapp_url }}" target="_blank" rel="noopener noreferrer"
                                class="flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 text-sm font-semibold hover:bg-emerald-100 dark:hover:bg-emerald-900/60">
                                WhatsApp
                            </a>
                        @endif
                        @if($agency->contact_phone)
                            <a href="tel:{{ $agency->contact_phone }}"
                                class="flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-200 text-sm font-semibold hover:bg-slate-200 dark:hover:bg-slate-700">
                                Call Now
                            </a>
                        @endif
                    </div>

                    @guest
                        <p class="text-xs text-slate-500 dark:text-slate-400 pt-2 border-t border-slate-100 dark:border-slate-800">
                            Want to leave a proof-verified review or report suspicious activity? <a href="{{ route('login') }}" class="text-emerald-700 dark:text-emerald-400 font-semibold hover:underline">Sign in</a>.
                        </p>
                    @endguest
                </div>

                <!-- Trust Score Breakdown Card -->
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-4">
                    <h2 class="font-bold text-slate-900 dark:text-slate-100 text-lg">Trust Score Breakdown</h2>
                    <x-trust-badge :agency="$agency" />

                    <dl class="space-y-2 pt-3 border-t border-slate-100 dark:border-slate-800 text-xs">
                        <div class="flex justify-between">
                            <dt class="text-slate-600 dark:text-slate-400">Base Docs (Trade License, NID, Office)</dt>
                            <dd class="font-bold text-emerald-700 dark:text-emerald-400">+{{ $scoreBreakdown['base_docs'] }}% / 50%</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-slate-600 dark:text-slate-400">Regulatory License (BMET / MoCAT)</dt>
                            <dd class="font-bold text-sky-700 dark:text-sky-400">+{{ $scoreBreakdown['regulatory'] }}% / 20%</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-slate-600 dark:text-slate-400">Verified Positive Reviews (4–5★)</dt>
                            <dd class="font-bold text-indigo-700 dark:text-indigo-400">+{{ $scoreBreakdown['positive_reviews'] }}% / 20%</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-slate-600 dark:text-slate-400">Lead Response Activity</dt>
                            <dd class="font-bold text-slate-800 dark:text-slate-200">+{{ $scoreBreakdown['lead_response'] }}% / 10%</dd>
                        </div>
                        @if($scoreBreakdown['penalty'] > 0)
                            <div class="flex justify-between text-rose-700 dark:text-rose-400">
                                <dt>Scam / Compliance Penalty</dt>
                                <dd class="font-bold">-{{ $scoreBreakdown['penalty'] }}%</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </aside>
        </div>

        @if($user?->isClient() && $agency->isApproved())
            <!-- Write a Review Modal -->
            <div x-show="reviewModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4">
                <div @click.away="reviewModal = false" class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl max-w-lg w-full p-6 shadow-xl space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-bold text-slate-900 dark:text-slate-100">Write an Evidence-Verified Review</h3>
                        <button @click="reviewModal = false" type="button" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">&times;</button>
                    </div>
                    <p class="text-xs text-slate-600 dark:text-slate-400">
                        Upload a payment receipt, visa copy, or official offer letter. Only Admins can inspect your proof privately.
                    </p>
                    <form method="POST" action="{{ route('client.reviews.store', $agency) }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="review-country" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Destination Country *</label>
                                <select id="review-country" name="country" required class="w-full rounded-xl border-slate-300 text-sm">
                                    <option value="">Select Country</option>
                                    @foreach($reviewCountries as $countryOption)
                                        <option value="{{ $countryOption }}" @selected(old('country') === $countryOption)>{{ $countryOption }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="review-rating" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Star Rating (1–5) *</label>
                                <select id="review-rating" name="rating" required class="w-full rounded-xl border-slate-300 text-sm">
                                    @for($s = 5; $s >= 1; $s--)
                                        <option value="{{ $s }}" @selected(old('rating', 5) == $s)>{{ $s }} {{ \Illuminate\Support\Str::plural('Star', $s) }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Your Review</label>
                            <textarea name="review_text" rows="4" required minlength="15" placeholder="Describe your experience transparently..."
                                class="w-full rounded-xl border-slate-300 text-sm">{{ old('review_text') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Proof of Service (PDF/JPG/PNG, max 5MB) *</label>
                            <input type="file" name="proof_doc" required accept=".pdf,.jpg,.jpeg,.png" data-file-preview
                                class="w-full text-sm text-slate-600 dark:text-slate-400 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-emerald-50 dark:file:bg-emerald-950/60 file:text-emerald-700 dark:file:text-emerald-300 file:font-semibold">
                        </div>
                        <div class="flex justify-end gap-2 pt-2">
                            <button @click="reviewModal = false" type="button" class="px-4 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-sm font-medium">Cancel</button>
                            <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">Publish Review</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Report Scam Modal -->
            <div x-show="scamModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4">
                <div @click.away="scamModal = false" class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl max-w-lg w-full p-6 shadow-xl space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-bold text-rose-700 dark:text-rose-400">Report Fraud or Misconduct</h3>
                        <button @click="scamModal = false" type="button" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">&times;</button>
                    </div>
                    <p class="text-xs text-slate-600 dark:text-slate-400">
                        Your complaint and optional evidence are reviewed privately by Admins who can deduct Trust Score, suspend, or blacklist scam agencies.
                    </p>
                    <form method="POST" action="{{ route('client.reports.store', $agency) }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Incident Details *</label>
                            <textarea name="reason" rows="4" required minlength="20" placeholder="Explain what happened, dates, and amounts..."
                                class="w-full rounded-xl border-slate-300 text-sm">{{ old('reason') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Supporting Evidence (Optional PDF/JPG/PNG, max 5MB)</label>
                            <input type="file" name="evidence_doc" accept=".pdf,.jpg,.jpeg,.png" data-file-preview
                                class="w-full text-sm text-slate-600 dark:text-slate-400 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-rose-50 dark:file:bg-rose-950/60 file:text-rose-700 dark:file:text-rose-300 file:font-semibold">
                        </div>
                        <div class="flex justify-end gap-2 pt-2">
                            <button @click="scamModal = false" type="button" class="px-4 py-2 rounded-xl border border-slate-300 dark:border-slate-700 text-sm font-medium">Cancel</button>
                            <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold">Submit Report</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
@endsection
