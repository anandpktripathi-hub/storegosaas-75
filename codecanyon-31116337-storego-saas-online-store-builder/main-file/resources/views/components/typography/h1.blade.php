@props([
    'class' => '',
])

<h1 {{ $attributes->merge(['class' => 'scroll-m-20 text-4xl font-extrabold tracking-tight lg:text-5xl ' . $class]) }}>
    {{ $slot }}
</h1>