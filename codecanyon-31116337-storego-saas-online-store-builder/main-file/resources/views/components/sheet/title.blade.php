@props(['class' => ''])

<h3 
    class="text-foreground font-semibold {{ $class }}"
    data-slot="sheet-title"
>
    {{ $slot }}
</h3>