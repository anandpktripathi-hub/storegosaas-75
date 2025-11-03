@props(['class' => ''])

<div 
    {{ $attributes->merge(['class' => 'bg-border -mx-1 h-px ' . $class]) }}
    data-slot="command-separator"
></div>