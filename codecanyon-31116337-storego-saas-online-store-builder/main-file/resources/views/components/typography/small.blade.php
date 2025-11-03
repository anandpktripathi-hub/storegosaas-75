@props([
    'class' => '',
])

<small {{ $attributes->merge(['class' => 'text-sm font-medium leading-none ' . $class]) }}>
    {{ $slot }}
</small>