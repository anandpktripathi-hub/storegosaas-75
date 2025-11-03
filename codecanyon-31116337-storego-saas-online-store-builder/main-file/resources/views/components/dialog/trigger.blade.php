@props(['class' => ''])

<div @click="toggle()" data-slot="dialog-trigger" {{ $attributes->merge(['class' => $class]) }}>
    {{ $slot }}
</div>