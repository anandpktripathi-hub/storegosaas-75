@props([
    'class' => '',
])

<h4 {{ $attributes->merge(['class' => 'scroll-m-20 text-xl font-semibold tracking-tight ' . $class]) }}>
    {{ $slot }}
</h4>