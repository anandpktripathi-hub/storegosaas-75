@props([
    'name' => '',
    'class' => '',
])

<p 
    x-show="errors.{{ $name }}"
    x-text="errors.{{ $name }}"
    {{ $attributes->merge(['class' => 'text-sm font-medium text-destructive ' . $class]) }}
></p>