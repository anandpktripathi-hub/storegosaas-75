@props(['heading' => '', 'class' => ''])

<div 
    {{ $attributes->merge(['class' => 'text-foreground overflow-hidden p-1 ' . $class]) }}
    data-slot="command-group"
>
    @if($heading)
        <div class="text-muted-foreground px-2 py-1.5 text-xs font-medium">
            {{ $heading }}
        </div>
    @endif
    {{ $slot }}
</div>