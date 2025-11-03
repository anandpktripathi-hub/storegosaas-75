@props([
    'type' => 'text',
    'variant' => 'default',
    'size' => 'default',
    'disabled' => false,
    'error' => false,
])

@php
    $baseClasses = 'flex w-full rounded-md border border-input bg-background ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50';
    
    $variantClasses = [
        'default' => 'border-input',
        'error' => 'border-destructive focus-visible:ring-destructive',
    ];
    
    $sizeClasses = [
        'sm' => 'h-8 px-3 text-xs',
        'default' => 'h-10 px-3 py-2 text-sm',
        'lg' => 'h-12 px-4 py-3 text-base',
    ];
    
    $classes = $baseClasses . ' ' . $variantClasses[$error ? 'error' : $variant] . ' ' . $sizeClasses[$size];
@endphp

<input
    type="{{ $type }}"
    {{ $disabled ? 'disabled' : '' }}
    {!! $attributes->merge(['class' => $classes]) !!}
> 