@props([
    'pressed' => false,
    'variant' => 'default',
    'size' => 'default',
    'class' => '',
])

@php
$variants = [
    'default' => 'bg-transparent hover:bg-muted hover:text-muted-foreground',
    'outline' => 'border border-input bg-transparent hover:bg-accent hover:text-accent-foreground',
];

$sizes = [
    'default' => 'h-10 px-3',
    'sm' => 'h-9 px-2.5',
    'lg' => 'h-11 px-5',
];
@endphp

<button 
    type="button"
    x-data="{ pressed: {{ $pressed ? 'true' : 'false' }} }"
    @click="pressed = !pressed"
    :aria-pressed="pressed"
    {{ $attributes->merge(['class' => 'inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 data-[state=on]:bg-accent data-[state=on]:text-accent-foreground ' . $variants[$variant] . ' ' . $sizes[$size] . ' ' . $class]) }}
    x-bind:data-state="pressed ? 'on' : 'off'"
>
    {{ $slot }}
</button>