@props([
    'class' => '',
])

<div 
    x-data="{ open: false }"
    {{ $attributes->merge(['class' => $class]) }}
>
    {{ $slot }}
</div>