@props(['class' => ''])

<span 
    class="text-muted-foreground ml-auto text-xs tracking-widest {{ $class }}"
    data-slot="dropdown-menu-shortcut"
>
    {{ $slot }}
</span>