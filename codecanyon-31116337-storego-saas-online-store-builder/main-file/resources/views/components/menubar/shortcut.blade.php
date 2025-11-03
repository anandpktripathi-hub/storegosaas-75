@props(['class' => ''])

<span 
    {{ $attributes->merge(['class' => 'text-muted-foreground ml-auto text-xs tracking-widest ' . $class]) }}
    data-slot="menubar-shortcut"
>
    {{ $slot }}
</span>