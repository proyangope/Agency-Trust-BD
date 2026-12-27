@props(['status'])

@php
    $rawClasses = $status->badgeClasses();
    $darkMap = [
        'bg-emerald-100 text-emerald-800 border-emerald-200' => 'dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800',
        'bg-amber-100 text-amber-800 border-amber-200' => 'dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-800',
        'bg-sky-100 text-sky-800 border-sky-200' => 'dark:bg-sky-950/60 dark:text-sky-300 dark:border-sky-800',
        'bg-rose-100 text-rose-800 border-rose-200' => 'dark:bg-rose-950/60 dark:text-rose-300 dark:border-rose-800',
        'bg-slate-100 text-slate-700 border-slate-200' => 'dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700',
        'bg-indigo-100 text-indigo-800 border-indigo-200' => 'dark:bg-indigo-950/60 dark:text-indigo-300 dark:border-indigo-800',
    ];
    $darkClasses = $darkMap[$rawClasses] ?? '';
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border ' . $rawClasses . ' ' . $darkClasses]) }}>
    {{ method_exists($status, 'label') ? $status->label() : $status->agencyLabel() }}
</span>
