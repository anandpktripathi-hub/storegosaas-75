@props([
    'class' => '',
])

<h2 {{ $attributes->merge(['class' => 'scroll-m-20 border-b pb-2 text-3xl font-semibold tracking-tight first:mt-0 ' . $class]) }}>
    {{ $slot }}
</h2>