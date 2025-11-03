@props(['class' => ''])

<div 
    {{ $attributes->merge(['class' => 'relative flex size-8 shrink-0 overflow-hidden rounded-full ' . $class]) }}
    data-slot="avatar"
>
    {{ $slot }}
</div>