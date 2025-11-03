@props(['class' => ''])

<div 
    {{ $attributes->merge(['class' => 'text-muted-foreground col-start-2 grid justify-items-start gap-1 text-sm [&_p]:leading-relaxed ' . $class]) }}
    data-slot="alert-description"
>
    {{ $slot }}
</div>