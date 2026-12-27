@props(['agency', 'compact' => false])

@php
    $score = (int) $agency->trust_score;
    $barColor = $score >= 75 ? 'bg-emerald-500' : ($score >= 50 ? 'bg-amber-500' : 'bg-rose-500');
    $textColor = $score >= 75 ? 'text-emerald-700 dark:text-emerald-400' : ($score >= 50 ? 'text-amber-700 dark:text-amber-400' : 'text-rose-700 dark:text-rose-400');
@endphp

<div {{ $attributes->merge(['class' => 'space-y-2']) }}>
    <div>
        <div class="flex items-center justify-between text-xs font-semibold mb-1">
            <span class="text-slate-600 dark:text-slate-400">Trust Score</span>
            <span class="{{ $textColor }}">{{ $score }}%</span>
        </div>
        <div class="w-full h-2 bg-slate-200 dark:bg-slate-800 rounded-full overflow-hidden">
            <div class="h-full {{ $barColor }} rounded-full transition-all" style="width: {{ $score }}%"></div>
        </div>
    </div>

    @unless($compact)
        <div class="flex flex-wrap gap-1.5">
            @if($agency->base_docs_verified)
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                    ✓ Docs Verified
                </span>
            @endif
            @if($agency->isBmetVerified())
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-semibold bg-sky-50 dark:bg-sky-950/60 text-sky-700 dark:text-sky-300 border border-sky-200 dark:border-sky-800">
                    ✓ BMET {{ $agency->bmet_rl_no }}
                </span>
            @endif
            @if($agency->isMocatVerified())
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-semibold bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-800">
                    ✓ MoCAT/ATAB {{ $agency->mocat_atab_no }}
                </span>
            @endif
        </div>
    @endunless
</div>
