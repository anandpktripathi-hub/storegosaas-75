@props([
    'inset' => false,
    'class' => '',
])

<div 
    {{ $attributes->merge(['class' => 'px-2 py-1.5 text-sm font-medium ' . ($inset ? 'pl-8 ' : '') . $class]) }}
    data-inset="{{ $inset ? 'true' : 'false' }}"
    data-slot="menubar-label"
>
    {{ $slot }}
</div>