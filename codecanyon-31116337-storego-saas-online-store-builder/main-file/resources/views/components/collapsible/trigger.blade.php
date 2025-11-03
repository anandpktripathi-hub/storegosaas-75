@props([
    'class' => '',
])

<button 
    type="button"
    @click="open = !open"
    :aria-expanded="open"
    {{ $attributes->merge(['class' => 'flex items-center justify-between w-full font-medium transition-all ' . $class]) }}
>
    {{ $slot }}
</button>