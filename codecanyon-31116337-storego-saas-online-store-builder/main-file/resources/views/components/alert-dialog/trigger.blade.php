@props([
    'class' => '',
])

<button 
    type="button"
    @click="open = true"
    {{ $attributes->merge(['class' => $class]) }}
>
    {{ $slot }}
</button>