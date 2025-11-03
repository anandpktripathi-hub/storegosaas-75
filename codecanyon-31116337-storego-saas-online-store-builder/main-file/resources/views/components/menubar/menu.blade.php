@props(['class' => ''])

<div 
    {{ $attributes->merge(['class' => $class]) }}
    data-slot="menubar-menu"
>
    {{ $slot }}
</div>