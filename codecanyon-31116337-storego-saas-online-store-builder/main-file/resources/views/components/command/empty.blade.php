@props(['class' => ''])

<div 
    {{ $attributes->merge(['class' => 'py-6 text-center text-sm ' . $class]) }}
    data-slot="command-empty"
>
    {{ $slot }}
</div>