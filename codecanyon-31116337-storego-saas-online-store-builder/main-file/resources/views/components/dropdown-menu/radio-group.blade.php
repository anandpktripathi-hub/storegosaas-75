@props([
    'value' => null,
    'class' => '',
])

<div 
    x-data="{ value: '{{ $value }}' }"
    data-slot="dropdown-menu-radio-group"
    class="{{ $class }}"
>
    {{ $slot }}
</div>