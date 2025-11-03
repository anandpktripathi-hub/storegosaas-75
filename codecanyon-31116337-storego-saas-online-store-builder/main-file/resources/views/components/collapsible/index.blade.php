@props([
    'open' => false,
    'class' => '',
])

<div 
    x-data="{ open: {{ $open ? 'true' : 'false' }} }"
    {{ $attributes->merge(['class' => 'w-full space-y-2 ' . $class]) }}
>
    {{ $slot }}
</div>