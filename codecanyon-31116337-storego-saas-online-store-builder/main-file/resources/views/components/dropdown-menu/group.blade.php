@props(['class' => ''])

<div {{ $attributes->merge(['class' => 'px-2 py-1.5 ' . $class]) }}>
    {{ $slot }}
</div>