@props([
    'class' => '',
])

<div {{ $attributes->merge(['class' => 'text-lg font-semibold ' . $class]) }}>
    {{ $slot }}
</div>