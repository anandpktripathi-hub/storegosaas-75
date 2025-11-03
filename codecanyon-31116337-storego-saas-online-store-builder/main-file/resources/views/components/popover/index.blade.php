@props([
    'open' => false,
])

<div 
    x-data="{ open: {{ $open ? 'true' : 'false' }} }"
    @keydown.escape.window="open = false"
    class="relative inline-block"
    data-slot="popover"
>
    {{ $slot }}
</div>