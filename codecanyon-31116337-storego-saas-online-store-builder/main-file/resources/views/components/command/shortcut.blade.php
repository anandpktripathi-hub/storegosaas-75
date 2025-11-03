@props(['class' => ''])

<span 
    {{ $attributes->merge(['class' => 'text-muted-foreground ml-auto text-xs tracking-widest ' . $class]) }}
    data-slot="command-shortcut"
>
    {{ $slot }}
</span>