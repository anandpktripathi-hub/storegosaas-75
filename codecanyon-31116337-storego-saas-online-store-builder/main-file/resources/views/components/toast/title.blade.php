@props([
    'class' => '',
])

<div {{ $attributes->merge(['class' => 'text-sm font-semibold ' . $class]) }}>
    {{ $slot }}
</div>