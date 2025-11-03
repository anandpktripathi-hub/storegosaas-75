@props(['class' => ''])

<div 
    class="text-muted-foreground px-2 py-1.5 text-xs {{ $class }}"
    data-slot="select-label"
>
    {{ $slot }}
</div>