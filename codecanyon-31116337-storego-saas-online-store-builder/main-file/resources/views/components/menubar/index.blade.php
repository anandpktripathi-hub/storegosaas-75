@props(['class' => ''])

<div 
    {{ $attributes->merge(['class' => 'bg-background flex h-9 items-center gap-1 rounded-md border p-1 shadow-xs ' . $class]) }}
    data-slot="menubar"
>
    {{ $slot }}
</div>