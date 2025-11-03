@props(['class' => ''])

<button 
    {{ $attributes->merge(['class' => 'focus:bg-accent focus:text-accent-foreground data-[state=open]:bg-accent data-[state=open]:text-accent-foreground flex items-center rounded-sm px-2 py-1 text-sm font-medium outline-hidden select-none ' . $class]) }}
    data-slot="menubar-trigger"
    @click="open = !open"
    x-bind:data-state="open ? 'open' : 'closed'"
>
    {{ $slot }}
</button>