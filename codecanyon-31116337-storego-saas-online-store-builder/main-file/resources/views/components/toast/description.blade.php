@props([
    'class' => '',
])

<div {{ $attributes->merge(['class' => 'text-sm opacity-90 ' . $class]) }}>
    {{ $slot }}
</div>