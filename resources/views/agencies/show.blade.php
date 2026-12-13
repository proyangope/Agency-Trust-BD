@extends('layouts.app')
@section('title', $agency->agency_name.' | AgencyTrust BD')
@section('content')
<main class="mx-auto max-w-7xl px-5 py-12">
    <div class="grid gap-8 lg:grid-cols-[1fr_340px]">
        <section>
            <div class="rounded-3xl border border-slate-200 bg-white p-8"><div class="flex flex-col justify-between gap-6 sm:flex-row"><div><span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">✓ Government documents verified</span><h1 class="mt-5 text-4xl font-black">{{ $agency->agency_name }}</h1><p class="mt-3 text-slate-500">{{ $agency->office_address }}</p></div><div class="text-right"><p class="text-4xl font-black text-teal-600">{{ $agency->trust_score }}%</p><p class="text-sm text-slate-500">Trust score</p></div></div></div>
            <div class="mt-6 grid gap-5 md:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 bg-white p-5">
                    <p class="text-sm font-bold text-slate-500">Services</p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach($agency->services ?? [] as $service)
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs">{{ $service }}</span>
                        @endforeach
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5">
                    <p class="text-sm font-bold text-slate-500">Destinations</p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach($agency->target_countries ?? [] as $country)
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs">{{ $country }}</span>
                        @endforeach
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5">
                    <p class="text-sm font-bold text-slate-500">Rating</p>
                    <p class="mt-3 font-bold text-amber-500">{{ number_format($agency->average_rating, 1) }} / 5</p>
                </div>
            </div>
            <section class="mt-8"><h2 class="text-2xl font-black">Verified reviews</h2><div class="mt-5 grid gap-4">@forelse($agency->reviews as $review)<article class="rounded-2xl border border-slate-200 bg-white p-6"><div class="flex items-center justify-between"><b>{{ $review->client->name }}</b><span class="text-amber-500">★ {{ $review->rating }}/5</span></div><p class="mt-3 text-slate-600">{{ $review->review_text }}</p>@if($review->agency_reply)<div class="mt-4 rounded-lg border-l-4 border-teal-500 bg-teal-50 p-4 text-sm"><b>Agency reply:</b> {{ $review->agency_reply }}</div>@endif</article>@empty<p class="text-slate-500">No verified reviews yet.</p>@endforelse</div></section>
        </section>
        <aside class="h-fit rounded-3xl border border-slate-200 bg-white p-6 shadow-xl">
            <h2 class="text-xl font-black">Direct connection</h2>
            @auth
                @if(in_array(auth()->user()->role, ['STUDENT','WORKER']))
                    <form method="POST" action="{{ route('consultation.request',$agency) }}" class="mt-5">@csrf<button class="w-full rounded-xl bg-teal-600 px-4 py-3 font-bold text-white">Request free consultation</button></form>
                    <form method="POST" action="{{ route('agency.save',$agency) }}" class="mt-3">@csrf<button class="w-full rounded-xl border px-4 py-3 font-bold">Save / shortlist</button></form>
                @endif
            @else
                <a href="{{ route('login') }}" class="mt-5 block rounded-xl bg-teal-600 px-4 py-3 text-center font-bold text-white">Login to request</a>
            @endauth
            @if($agency->whatsapp_no)<a href="https://wa.me/{{ preg_replace('/\D/', '', $agency->whatsapp_no) }}" target="_blank" class="mt-3 block rounded-xl bg-emerald-500 px-4 py-3 text-center font-bold text-white">WhatsApp</a>@endif
            @if($agency->phone)<a href="tel:{{ $agency->phone }}" class="mt-3 block rounded-xl border px-4 py-3 text-center font-bold">Call agency</a>@endif
            @auth
                <details class="mt-6 border-t pt-5"><summary class="cursor-pointer font-bold">Write a review</summary><form method="POST" action="{{ route('agency.review',$agency) }}" enctype="multipart/form-data" class="mt-4">@csrf<select name="rating" class="w-full rounded-lg border-slate-200 px-3 py-2"><option value="5">5 stars</option><option value="4">4 stars</option><option value="3">3 stars</option><option value="2">2 stars</option><option value="1">1 star</option></select><textarea name="review_text" required placeholder="Share your experience" class="mt-3 w-full rounded-lg border-slate-200 px-3 py-2"></textarea><label class="mt-3 block text-xs font-bold text-slate-500">Proof of service (private)<input type="file" name="proof_doc" accept=".jpg,.jpeg,.png,.pdf" class="mt-2 w-full rounded-lg border-slate-200 px-3 py-2"></label><button class="mt-3 w-full rounded-lg bg-slate-950 px-3 py-2 text-sm font-bold text-white">Submit for review</button></form></details>
                <details class="mt-4"><summary class="cursor-pointer text-sm font-bold text-red-700">Report scam</summary><form method="POST" action="{{ route('agency.report',$agency) }}" enctype="multipart/form-data" class="mt-3">@csrf<textarea name="reason" required class="w-full rounded-lg border-slate-200 px-3 py-2" placeholder="Describe the concern"></textarea><label class="mt-3 block text-xs font-bold text-slate-500">Evidence (private)<input type="file" name="evidence_doc" accept=".jpg,.jpeg,.png,.pdf" class="mt-2 w-full rounded-lg border-slate-200 px-3 py-2"></label><button class="mt-2 w-full rounded-lg border border-red-300 px-3 py-2 text-sm font-bold text-red-700">Submit report</button></form></details>
            @endauth
        </aside>
    </div>
</main>
@endsection
