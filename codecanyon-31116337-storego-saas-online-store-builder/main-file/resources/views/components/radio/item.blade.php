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
    <button 
        type="button"
        id="{{ $id }}"
        @click="!{{ $disabled ? 'true' : 'false' }} && (selectedValue = '{{ $value }}')"
        :class="{ 'border-primary': selectedValue === '{{ $value }}' }"
        class="h-4 w-4 rounded-full border border-primary text-primary ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus:outline-none flex items-center justify-center {{ $disabled ? 'opacity-50 cursor-not-allowed' : '' }} {{ $class }}"
        {{ $disabled ? 'disabled' : '' }}
    >
        <div 
            class="h-2.5 w-2.5 rounded-full bg-primary"
            x-show="selectedValue === '{{ $value }}'"
        ></div>
    </button>
    <label 
        for="{{ $id }}"
        @click.prevent="!{{ $disabled ? 'true' : 'false' }} && (selectedValue = '{{ $value }}')"
        class="text-sm font-medium leading-none {{ $disabled ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer' }} {{ $class }}"
    >
        {{ $slot }}
    </label>
</div>