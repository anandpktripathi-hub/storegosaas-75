@props([
    'class' => '',
])

<div 
    {{ $attributes->merge(['class' => 'min-w-full shrink-0 ' . $class]) }}
    role="group"
    aria-roledescription="slide"
>
    {{ $slot }}
</div>