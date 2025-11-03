@props(['class' => ''])

<div 
    {{ $attributes->merge(['class' => 'bg-border -mx-1 my-1 h-px ' . $class]) }}
    data-slot="menubar-separator"
></div>