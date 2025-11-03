@props(['class' => ''])

<div 
    @click="open = !open" 
    {{ $attributes->merge(['class' => $class]) }}
    data-slot="popover-trigger"
>
    {{ $slot }}
</div>