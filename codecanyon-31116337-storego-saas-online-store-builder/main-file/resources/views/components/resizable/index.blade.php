@props([
    'direction' => 'horizontal', // 'horizontal', 'vertical', or 'both'
    'class' => '',
])

<div 
    x-data="{
        direction: '{{ $direction }}',
        resizing: false,
        startX: 0,
        startY: 0,
        startWidth: 0,
        startHeight: 0,
        
        init() {
            this.$nextTick(() => {
                // Store initial sizes
                const panels = this.$el.querySelectorAll('[data-panel]');
                panels.forEach(panel => {
                    panel.dataset.initialWidth = panel.offsetWidth;
                    panel.dataset.initialHeight = panel.offsetHeight;
                });
            });
        },
        
        startResize(e, handle) {
            this.resizing = true;
            this.startX = e.pageX;
            this.startY = e.pageY;
            
            const panel = handle.previousElementSibling;
            this.startWidth = panel.offsetWidth;
            this.startHeight = panel.offsetHeight;
            
            document.addEventListener('mousemove', this.resize);
            document.addEventListener('mouseup', this.stopResize);
            
            e.preventDefault();
        },
        
        resize(e) {
            if (!this.resizing) return;
            
            const handles = this.$el.querySelectorAll('[data-handle]');
            
            handles.forEach(handle => {
                const panel = handle.previousElementSibling;
                const nextPanel = handle.nextElementSibling;
                
                if (['horizontal', 'both'].includes(this.direction)) {
                    const deltaX = e.pageX - this.startX;
                    panel.style.width = `${this.startWidth + deltaX}px`;
                    
                    if (nextPanel && nextPanel.hasAttribute('data-panel')) {
                        const nextPanelInitialWidth = parseInt(nextPanel.dataset.initialWidth);
                        nextPanel.style.width = `${nextPanelInitialWidth - deltaX}px`;
                    }
                }
                
                if (['vertical', 'both'].includes(this.direction)) {
                    const deltaY = e.pageY - this.startY;
                    panel.style.height = `${this.startHeight + deltaY}px`;
                    
                    if (nextPanel && nextPanel.hasAttribute('data-panel')) {
                        const nextPanelInitialHeight = parseInt(nextPanel.dataset.initialHeight);
                        nextPanel.style.height = `${nextPanelInitialHeight - deltaY}px`;
                    }
                }
            });
        },
        
        stopResize() {
            this.resizing = false;
            document.removeEventListener('mousemove', this.resize);
            document.removeEventListener('mouseup', this.stopResize);
        }
    }"
    {{ $attributes->merge(['class' => 'flex ' . ($direction === 'vertical' || $direction === 'both' ? 'flex-col' : '') . ' ' . $class]) }}
>
    {{ $slot }}
</div>