@props(['class' => ''])

<button 
    @click="close()" 
    data-slot="sheet-close"
    {{ $attributes->merge(['class' => $class]) }}
>
    {{ $slot }}
</button>