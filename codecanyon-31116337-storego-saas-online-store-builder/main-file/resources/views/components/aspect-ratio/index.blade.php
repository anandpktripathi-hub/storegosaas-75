@props([
    'ratio' => '16/9',
    'class' => '',
])

@php
$ratio = str_replace('/', ':', $ratio);
@endphp

<div
    {{ $attributes->merge([
        'class' => 'relative w-full ' . $class,
        'style' => "aspect-ratio: {$ratio}",
    ]) }}
>
    {{ $slot }}
</div> 