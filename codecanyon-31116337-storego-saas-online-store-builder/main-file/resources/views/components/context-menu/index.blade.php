@props([
    'class' => '',
])

<div 
    x-data="{ 
        open: false,
        x: 0,
        y: 0,
        
        init() {
            const menu = this.$refs.menu;
            
            this.$el.addEventListener('contextmenu', (e) => {
                e.preventDefault();
                this.open = true;
                this.$nextTick(() => {
                    this.x = e.clientX;
                    this.y = e.clientY;
                    
                    // Adjust position if menu would go off screen
                    const menuRect = menu.getBoundingClientRect();
                    const rightEdge = window.innerWidth - menuRect.width;
                    const bottomEdge = window.innerHeight - menuRect.height;
                    
                    this.x = Math.min(this.x, rightEdge);
                    this.y = Math.min(this.y, bottomEdge);
                    
                    menu.style.left = `${this.x}px`;
                    menu.style.top = `${this.y}px`;
                });
            });
            
            document.addEventListener('click', () => {
                this.open = false;
            });
            
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    this.open = false;
                }
            });
        }
    }"
    {{ $attributes->merge(['class' => $class]) }}
>
    {{ $trigger }}
    
    <div 
        x-ref="menu"
        x-show="open"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        @click.stop
        class="fixed z-50 min-w-[8rem] overflow-hidden rounded-md border bg-popover p-1 text-popover-foreground shadow-md"
        style="display: none;"
    >
        {{ $content }}
    </div>
</div>