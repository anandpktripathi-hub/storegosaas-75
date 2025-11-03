@props(['class' => ''])

<div 
    {{ $attributes->merge(['class' => 'bg-muted flex size-full items-center justify-center rounded-full ' . $class]) }}
    data-slot="avatar-fallback"
    x-show="$el.previousElementSibling?.complete === false || $el.previousElementSibling?.naturalHeight === 0 || !$el.previousElementSibling"
    x-cloak
>
    {{ $slot }}
</div>