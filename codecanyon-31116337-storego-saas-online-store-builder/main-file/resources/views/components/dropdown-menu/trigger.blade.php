@props(['class' => ''])

<div 
    @click="toggle()" 
    data-slot="dropdown-menu-trigger"
    {{ $attributes->merge(['class' => 'inline-flex ' . $class]) }}
>
    {{ $slot }}
</div>