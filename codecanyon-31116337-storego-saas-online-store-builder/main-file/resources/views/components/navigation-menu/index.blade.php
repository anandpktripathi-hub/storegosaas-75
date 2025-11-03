@props([
    'class' => '',
])

<nav 
    x-data="{ 
        activeItem: null,
        isAnyOpen: false,
        
        onMouseEnter(index) {
            if (window.innerWidth < 768) return;
            this.activeItem = index;
            this.isAnyOpen = true;
        },
        
        onMouseLeave() {
            if (window.innerWidth < 768) return;
            this.activeItem = null;
            this.isAnyOpen = false;
        },
        
        onToggle(index) {
            if (window.innerWidth >= 768) return;
            this.activeItem = this.activeItem === index ? null : index;
            this.isAnyOpen = this.activeItem !== null;
        }
    }"
    {{ $attributes->merge(['class' => 'relative z-10 flex max-w-max flex-1 items-center justify-center ' . $class]) }}
>
    <ul class="group flex flex-1 list-none items-center justify-center space-x-1">
        {{ $slot }}
    </ul>
</nav>