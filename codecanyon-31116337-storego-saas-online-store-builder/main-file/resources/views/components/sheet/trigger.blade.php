@props(['class' => ''])

<div 
    @click="toggle()" 
    data-slot="sheet-trigger"
    {{ $attributes->merge(['class' => $class]) }}
>
    {{ $slot }}
</div>