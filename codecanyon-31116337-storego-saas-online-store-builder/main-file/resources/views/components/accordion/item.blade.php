@props([
    'value' => '',
    'disabled' => false,
    'class' => '',
])

<div 
    class="border-b last:border-b-0 {{ $class }}"
    data-slot="accordion-item"
    data-value="{{ $value }}"
    {{ $disabled ? 'data-disabled' : '' }}
>
    {{ $slot }}
</div>