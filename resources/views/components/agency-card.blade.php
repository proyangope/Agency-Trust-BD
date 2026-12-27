@props(['agency', 'isSaved' => false])

@php
    $avgRating = $agency->approved_reviews_avg_rating ? round((float) $agency->approved_reviews_avg_rating, 1) : 0;
    $reviewCount = $agency->approved_reviews_count ?? 0;
@endphp

<div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm hover:shadow-md transition-shadow p-5 flex flex-col justify-between gap-4">
    <div class="space-y-3">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-center gap-3">
                @if($agency->logo_url)
                    <img src="{{ $agency->logo_url }}" alt="{{ $agency->agency_name }}" class="h-12 w-12 rounded-xl object-cover border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900">
                @else
                    <div class="h-12 w-12 rounded-xl bg-emerald-100 dark:bg-emerald-950/70 text-emerald-800 dark:text-emerald-300 font-bold flex items-center justify-center text-lg shrink-0">
                        {{ mb_strtoupper(mb_substr($agency->agency_name, 0, 2)) }}
                    </div>
                @endif
                <div>
                    <h3 class="font-bold text-slate-900 dark:text-slate-100 leading-snug">
                        <a href="{{ route('agencies.show', $agency) }}" class="hover:text-emerald-700 dark:hover:text-emerald-400">{{ $agency->agency_name }}</a>
                    </h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $agency->city ?? 'Bangladesh' }}</p>
                </div>
            </div>

            @if(auth()->user()?->isClient())
                <form method="POST" action="{{ route('client.bookmark.toggle', $agency) }}">
                    @csrf
                    <button type="submit" title="{{ $isSaved ? 'Remove bookmark' : 'Save agency' }}"
                        class="p-2 rounded-lg border {{ $isSaved ? 'bg-amber-50 dark:bg-amber-950/60 border-amber-300 dark:border-amber-700 text-amber-600 dark:text-amber-400' : 'border-slate-200 dark:border-slate-700 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200' }}">
                        <svg class="h-4 w-4" fill="{{ $isSaved ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                        </svg>
                    </button>
                </form>
            @endif
        </div>

        <x-trust-badge :agency="$agency" />

        <div class="flex items-center gap-2 text-xs text-slate-600 dark:text-slate-400">
            <x-star-rating :rating="$avgRating" />
            <span class="font-semibold text-slate-800 dark:text-slate-200">{{ number_format($avgRating, 1) }}</span>
            <span>({{ $reviewCount }} verified {{ \Illuminate\Support\Str::plural('review', $reviewCount) }})</span>
        </div>

        @if(!empty($agency->services))
            <div class="flex flex-wrap gap-1.5">
                @foreach($agency->services as $service)
                    <span class="px-2 py-0.5 text-[11px] font-medium rounded-md bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300">{{ $service }}</span>
                @endforeach
            </div>
        @endif

        @if(!empty($agency->target_countries))
            <p class="text-xs text-slate-600 dark:text-slate-400">
                <span class="font-semibold text-slate-700 dark:text-slate-300">Destinations:</span>
                {{ implode(', ', array_slice($agency->target_countries, 0, 5)) }}
                @if(count($agency->target_countries) > 5)
                    +{{ count($agency->target_countries) - 5 }} more
                @endif
            </p>
        @endif
    </div>

    <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center gap-2">
        <a href="{{ route('agencies.show', $agency) }}"
            class="flex-1 text-center px-3.5 py-2 rounded-xl bg-slate-900 dark:bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition-colors">
            View Profile
        </a>
        @if($agency->whatsapp_url)
            <a href="{{ $agency->whatsapp_url }}" target="_blank" rel="noopener noreferrer"
                class="px-3 py-2 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 text-xs font-semibold hover:bg-emerald-100 dark:hover:bg-emerald-900/60">
                WhatsApp
            </a>
        @endif
    </div>
</div>
