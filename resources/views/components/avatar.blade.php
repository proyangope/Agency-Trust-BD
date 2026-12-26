@props([
    'src' => null,
    'name' => 'User',
    'size' => 'md',
    'shape' => 'circle',
    'tone' => 'emerald',
])

@php
    $sizeClasses = match ($size) {
        'xs' => 'h-6 w-6 text-[10px]',
        'sm' => 'h-8 w-8 text-xs',
        'md' => 'h-10 w-10 text-sm',
        'lg' => 'h-12 w-12 text-base',
        'xl' => 'h-16 w-16 text-lg',
        default => 'h-10 w-10 text-sm',
    };

    $shapeClass = $shape === 'square' ? 'rounded-xl' : 'rounded-full';

    $toneClasses = match ($tone) {
        'sky' => 'bg-sky-100 dark:bg-sky-950/70 text-sky-800 dark:text-sky-300 border-sky-200 dark:border-sky-800',
        'slate' => 'bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-200 border-slate-300 dark:border-slate-700',
        default => 'bg-emerald-100 dark:bg-emerald-950/70 text-emerald-800 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800',
    };

    $parts = preg_split('/\s+/u', trim((string) $name), -1, PREG_SPLIT_NO_EMPTY) ?: [];
    if (count($parts) >= 2) {
        $initials = mb_strtoupper(mb_substr($parts[0], 0, 1) . mb_substr($parts[1], 0, 1));
    } else {
        $initials = mb_strtoupper(mb_substr(trim((string) $name) ?: 'U', 0, 2));
    }
@endphp

@if($src)
    <img src="{{ $src }}" alt="{{ $name }}"
        {{ $attributes->merge(['class' => "{$sizeClasses} {$shapeClass} object-cover border border-slate-200 dark:border-slate-700 shrink-0 bg-white dark:bg-slate-900"]) }}>
@else
    <span aria-hidden="true"
        {{ $attributes->merge(['class' => "{$sizeClasses} {$shapeClass} {$toneClasses} inline-flex items-center justify-center font-bold border shrink-0 select-none"]) }}>
        {{ $initials }}
    </span>
@endif
