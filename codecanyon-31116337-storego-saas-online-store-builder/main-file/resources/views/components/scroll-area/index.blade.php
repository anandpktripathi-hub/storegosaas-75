@props([
    'class' => '',
    'viewportClass' => '',
    'orientation' => 'vertical', // 'vertical', 'horizontal', or 'both'
])

<div 
    x-data="{
        scrolling: false,
        scrollTimeout: null,
        
        handleScroll() {
            this.scrolling = true;
            
            if (this.scrollTimeout) {
                clearTimeout(this.scrollTimeout);
            }
            
            this.scrollTimeout = setTimeout(() => {
                this.scrolling = false;
            }, 100);
        }
    }"
    {{ $attributes->merge(['class' => 'relative overflow-hidden ' . $class]) }}
>
    <div 
        class="h-full w-full rounded-[inherit] {{ $viewportClass }}"
        style="--scrollbar-size: 10px;"
        x-on:scroll="handleScroll"
        @if($orientation === 'vertical' || $orientation === 'both')
            x-on:scroll.passive="$refs.scrollbarY.style.top = ($event.target.scrollTop / ($event.target.scrollHeight - $event.target.clientHeight)) * ($event.target.clientHeight - $refs.scrollbarY.clientHeight) + 'px'"
        @endif
        @if($orientation === 'horizontal' || $orientation === 'both')
            x-on:scroll.passive="$refs.scrollbarX.style.left = ($event.target.scrollLeft / ($event.target.scrollWidth - $event.target.clientWidth)) * ($event.target.clientWidth - $refs.scrollbarX.clientWidth) + 'px'"
        @endif
    >
        {{ $slot }}
    </div>
    
    @if($orientation === 'vertical' || $orientation === 'both')
        <div 
            class="pointer-events-none absolute right-0.5 top-0.5 z-10 h-[calc(100%-1rem)] w-2.5 select-none transition-opacity duration-100"
            :class="{ 'opacity-0': !scrolling }"
        >
            <div 
                x-ref="scrollbarY"
                class="relative h-full w-full rounded-full bg-border opacity-50"
                style="height: 30%;"
            ></div>
        </div>
    @endif
    
    @if($orientation === 'horizontal' || $orientation === 'both')
        <div 
            class="pointer-events-none absolute bottom-0.5 left-0.5 z-10 h-2.5 w-[calc(100%-1rem)] select-none transition-opacity duration-100"
            :class="{ 'opacity-0': !scrolling }"
        >
            <div 
                x-ref="scrollbarX"
                class="relative h-full w-full rounded-full bg-border opacity-50"
                style="width: 30%;"
            ></div>
        </div>
    @endif
</div>