@props(['class' => ''])

<p 
    class="text-muted-foreground text-sm {{ $class }}"
    data-slot="dialog-description"
>
    {{ $slot }}
</p>