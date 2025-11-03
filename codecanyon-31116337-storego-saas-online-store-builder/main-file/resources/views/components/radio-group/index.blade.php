@props([
    'name' => '',
    'value' => null,
    'class' => '',
])

<div 
    x-data="{ value: @js($value) }"
    role="radiogroup"
    {{ $attributes->merge(['class' => 'grid gap-2 ' . $class]) }}
>
    <input type="hidden" name="{{ $name }}" x-model="value">
    {{ $slot }}
</div>