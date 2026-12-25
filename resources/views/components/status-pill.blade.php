@props(['status'])

<span {{ $attributes->merge(['class' => 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border ' . $status->badgeClasses()]) }}>
    {{ method_exists($status, 'label') ? $status->label() : $status->agencyLabel() }}
</span>
