@props([
    'value' => 0,
    'max' => 100,
    'class' => '',
])

@php
    $percentage = min(100, max(0, ($value / $max) * 100));
@endphp

<div 
    {{ $attributes->merge(['class' => 'bg-primary/20 relative h-2 w-full overflow-hidden rounded-full ' . $class]) }}
    role="progressbar"
    aria-valuemin="0"
    aria-valuemax="{{ $max }}"
    aria-valuenow="{{ $value }}"
    data-slot="progress"
>
    <div 
        class="bg-primary h-full w-full flex-1 transition-all"
        style="transform: translateX(-{{ 100 - $percentage }}%)"
        data-slot="progress-indicator"
    ></div>
</div>