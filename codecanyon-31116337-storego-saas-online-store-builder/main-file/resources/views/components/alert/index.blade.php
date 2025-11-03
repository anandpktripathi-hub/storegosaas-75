@props([
    'variant' => 'default',
    'class' => '',
])

@php
$variants = [
    'default' => 'bg-card text-card-foreground',
    'destructive' => 'text-destructive bg-card *:data-[slot=alert-description]:text-destructive/90',
];
@endphp

<div 
    {{ $attributes->merge(['class' => 'relative w-full rounded-lg border px-4 py-3 text-sm grid has-[>svg]:grid-cols-[calc(var(--spacing)*4)_1fr] grid-cols-[0_1fr] has-[>svg]:gap-x-3 gap-y-0.5 items-start [&>svg]:size-4 [&>svg]:translate-y-0.5 [&>svg]:text-current ' . $variants[$variant] . ' ' . $class]) }}
    role="alert"
    data-slot="alert"
>
    {{ $slot }}
</div>