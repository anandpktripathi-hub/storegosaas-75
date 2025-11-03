@props([
    'index',
    'href' => '#',
    'active' => false,
    'class' => '',
])

<li 
    @mouseenter="onMouseEnter({{ $index }})" 
    @mouseleave="onMouseLeave"
    {{ $attributes->merge(['class' => 'relative ' . $class]) }}
>
    <a 
        href="{{ $href }}"
        @click.prevent="onToggle({{ $index }})"
        :aria-expanded="activeItem === {{ $index }}"
        class="group inline-flex h-10 w-max items-center justify-center rounded-md bg-background px-4 py-2 text-sm font-medium transition-colors hover:bg-accent hover:text-accent-foreground focus:bg-accent focus:text-accent-foreground focus:outline-none disabled:pointer-events-none disabled:opacity-50 data-[active]:bg-accent/50 data-[state=open]:bg-accent/50"
        :data-active="{{ $active ? 'true' : 'false' }}"
        :data-state="activeItem === {{ $index }} ? 'open' : 'closed'"
    >
        {{ $slot }}
    </a>
    
    @isset($content)
        <div 
            x-show="activeItem === {{ $index }}"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-1"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-1"
            class="absolute left-0 top-0 mt-10 w-auto"
        >
            <div class="w-full rounded-md border bg-popover p-2 text-popover-foreground shadow-md outline-none data-[state=open]:animate-in data-[state=closed]:animate-out data-[state=closed]:fade-out-0 data-[state=open]:fade-in-0 data-[state=closed]:zoom-out-95 data-[state=open]:zoom-in-95 md:w-[var(--radix-navigation-menu-viewport-width)]">
                {{ $content }}
            </div>
        </div>
    @endisset
</li>