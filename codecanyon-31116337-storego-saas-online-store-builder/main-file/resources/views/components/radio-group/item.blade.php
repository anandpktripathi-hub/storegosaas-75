@props([
    'value' => '',
    'id' => null,
    'disabled' => false,
    'class' => '',
])

@php
    $id = $id ?? 'radio-' . $value;
@endphp

<div class="flex items-center space-x-2">
    <input
        type="radio"
        id="{{ $id }}"
        value="{{ $value }}"
        :checked="value === '{{ $value }}'"
        @change="value = '{{ $value }}'; $dispatch('input', value)"
        {{ $disabled ? 'disabled' : '' }}
        class="h-4 w-4 rounded-full border border-primary text-primary ring-offset-background focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
    />
    <label
        for="{{ $id }}"
        class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70 {{ $class }}"
    >
        {{ $slot }}
    </label>
</div>