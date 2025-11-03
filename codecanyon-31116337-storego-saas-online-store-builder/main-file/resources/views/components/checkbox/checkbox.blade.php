@props([
    'checked' => false,
    'disabled' => false,
    'name' => null,
    'value' => null,
])

@php
    $baseClasses = 'peer h-4 w-4 shrink-0 rounded-sm border border-primary ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 data-[state=checked]:bg-primary data-[state=checked]:text-primary-foreground';
    $state = $checked ? 'checked' : 'unchecked';
@endphp

<div class="relative" x-data="{ checked: {{ $checked ? 'true' : 'false' }} }" x-init="$watch('checked', value => { if($refs.hiddenInput) $refs.hiddenInput.disabled = !value; })">
    <button
        type="button"
        role="checkbox"
        :aria-checked="checked"
        :data-state="checked ? 'checked' : 'unchecked'"
        {{ $disabled ? 'disabled' : '' }}
        @click="!{{ $disabled ? 'true' : 'false' }} && (checked = !checked); $dispatch('input', checked)"
        @external-toggle="checked = $event.detail"
        {!! $attributes->merge(['class' => $baseClasses]) !!}
    >
        <span class="absolute inset-0 flex items-center justify-center">
            <svg
                class="h-4 w-4 opacity-0 transition-opacity"
                :class="{ 'opacity-100': checked }"
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
            >
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
        </span>
    </button>
    <input type="hidden" name="{{ $name }}" :value="checked ? '{{ $value ?? 'on' }}' : null" x-ref="hiddenInput" x-bind:disabled="!checked" />
</div>