@props([
    'inset' => false,
    'class' => '',
])

<div 
    class="px-2 py-1.5 text-sm font-medium {{ $inset ? 'pl-8' : '' }} {{ $class }}"
    data-slot="dropdown-menu-label"
    data-inset="{{ $inset ? 'true' : 'false' }}"
>
    {{ $slot }}
</div>