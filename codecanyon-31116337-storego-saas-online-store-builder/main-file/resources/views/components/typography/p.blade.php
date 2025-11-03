@props([
    'class' => '',
])

<p {{ $attributes->merge(['class' => 'leading-7 [&:not(:first-child)]:mt-6 ' . $class]) }}>
    {{ $slot }}
</p>