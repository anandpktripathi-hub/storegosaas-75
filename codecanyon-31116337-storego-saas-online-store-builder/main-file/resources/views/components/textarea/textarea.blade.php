@props([
    'variant' => 'default',
    'size' => 'default',
    'disabled' => false,
    'error' => false,
    'rows' => 3,
    'value' => '',
])

@php
    $baseClasses = 'flex w-full rounded-md border border-input bg-background ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50';
    
    $variantClasses = [
        'default' => 'border-input',
        'error' => 'border-destructive focus-visible:ring-destructive',
    ];
    
    $sizeClasses = [
        'sm' => 'px-3 py-2 text-xs',
        'default' => 'px-3 py-2 text-sm',
        'lg' => 'px-4 py-3 text-base',
    ];
    
    $classes = $baseClasses . ' ' . $variantClasses[$error ? 'error' : $variant] . ' ' . $sizeClasses[$size];
@endphp

<textarea
    rows="{{ $rows }}"
    {{ $disabled ? 'disabled' : '' }}
    {!! $attributes->merge(['class' => $classes]) !!}
>{{ $value }}</textarea> 