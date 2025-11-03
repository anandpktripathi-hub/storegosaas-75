@props([
    'name' => '',
    'value' => null,
    'class' => '',
])

<div 
    x-data="{ selectedValue: @js($value) }"
    role="radiogroup"
    {{ $attributes->merge(['class' => 'flex flex-col space-y-2 ' . $class]) }}
>
    <input type="hidden" name="{{ $name }}" x-model="selectedValue">
    {{ $slot }}
</div>