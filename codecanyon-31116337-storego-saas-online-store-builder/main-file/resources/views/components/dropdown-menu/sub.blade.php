@props([
    'open' => false,
])

<div 
    x-data="{ subOpen: {{ $open ? 'true' : 'false' }} }"
    data-slot="dropdown-menu-sub"
    class="relative"
>
    {{ $slot }}
</div>