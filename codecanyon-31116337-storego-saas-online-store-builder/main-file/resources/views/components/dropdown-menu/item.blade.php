@props([
    'inset' => false,
    'variant' => 'default',
    'disabled' => false,
    'class' => '',
])

<div 
    {{ $attributes->merge(['class' => 'focus:bg-accent focus:text-accent-foreground relative flex cursor-default items-center gap-2 rounded-sm px-2 py-1.5 text-sm outline-hidden select-none ' . 
        ($disabled ? 'pointer-events-none opacity-50' : '') . ' ' . 
        ($inset ? 'pl-8' : '') . ' ' . 
        ($variant === 'destructive' ? 'text-destructive focus:bg-destructive/10 dark:focus:bg-destructive/20 focus:text-destructive' : '') . ' ' . 
        $class
    ]) }}
    role="menuitem"
    tabindex="{{ $disabled ? '-1' : '0' }}"
    data-slot="dropdown-menu-item"
    data-inset="{{ $inset ? 'true' : 'false' }}"
    data-variant="{{ $variant }}"
    @click="!{{ $disabled ? 'true' : 'false' }} && close()"
    @keydown.enter.prevent="!{{ $disabled ? 'true' : 'false' }} && close()"
    @keydown.space.prevent="!{{ $disabled ? 'true' : 'false' }} && close()"
>
    {{ $slot }}
</div>