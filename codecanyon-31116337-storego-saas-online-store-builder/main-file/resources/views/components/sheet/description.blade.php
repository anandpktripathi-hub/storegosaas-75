@props(['class' => ''])

<p 
    class="text-muted-foreground text-sm {{ $class }}"
    data-slot="sheet-description"
>
    {{ $slot }}
</p>