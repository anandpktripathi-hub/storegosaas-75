@props([
    'value' => '',
    'disabled' => false,
    'class' => '',
])

<div 
    @click="!{{ $disabled ? 'true' : 'false' }} && (value = '{{ $value }}') && (open = false)"
    :class="{ 'bg-accent text-accent-foreground': value === '{{ $value }}' }"
    class="focus:bg-accent focus:text-accent-foreground relative flex cursor-default items-center gap-2 rounded-sm py-1.5 pr-2 pl-8 text-sm outline-hidden select-none {{ $disabled ? 'pointer-events-none opacity-50' : '' }} {{ $class }}"
    role="menuitemradio"
    :aria-checked="value === '{{ $value }}'"
    tabindex="-1"
    data-slot="dropdown-menu-radio-item"
>
    <span class="pointer-events-none absolute left-2 flex size-3.5 items-center justify-center">
        <svg 
            x-show="value === '{{ $value }}'"
            xmlns="http://www.w3.org/2000/svg" 
            width="24" 
            height="24" 
            viewBox="0 0 24 24" 
            fill="none" 
            stroke="currentColor" 
            stroke-width="2" 
            stroke-linecap="round" 
            stroke-linejoin="round" 
            class="size-2 fill-current"
        >
            <circle cx="12" cy="12" r="12"></circle>
        </svg>
    </span>
    {{ $slot }}
</div>