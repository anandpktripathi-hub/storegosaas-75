@props([
    'class' => '',
])

<p {{ $attributes->merge(['class' => 'text-xl text-muted-foreground ' . $class]) }}>
    {{ $slot }}
</p>