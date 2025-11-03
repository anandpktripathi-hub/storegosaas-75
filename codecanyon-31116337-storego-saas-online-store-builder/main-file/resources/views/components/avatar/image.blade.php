@props(['src' => '', 'alt' => '', 'class' => ''])

<img 
    src="{{ $src }}"
    alt="{{ $alt }}"
    {{ $attributes->merge(['class' => 'aspect-square size-full ' . $class]) }}
    data-slot="avatar-image"
    x-on:error="$dispatch('avatar-error')"
/>