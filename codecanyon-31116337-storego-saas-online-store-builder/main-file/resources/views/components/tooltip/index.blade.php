@props([
    'delayDuration' => 0,
    'class' => '',
])

<div 
    x-data="{ open: false }"
    @mouseenter="open = true"
    @mouseleave="open = false"
    @focus="open = true"
    @blur="open = false"
    class="relative inline-block {{ $class }}"
    data-slot="tooltip"
>
    {{ $slot }}
</div>