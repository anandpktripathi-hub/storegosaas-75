@props([
    'position' => 'bottom-right',
    'class' => '',
    'expandOnHover' => false,
])

@php
    $positions = [
        'top-left' => 'top-0 left-0',
        'top-center' => 'top-0 left-1/2 -translate-x-1/2',
        'top-right' => 'top-0 right-0',
        'bottom-left' => 'bottom-0 left-0',
        'bottom-center' => 'bottom-0 left-1/2 -translate-x-1/2',
        'bottom-right' => 'bottom-0 right-0',
    ];
    
    $positionClass = $positions[$position] ?? $positions['bottom-right'];
@endphp

<div 
    x-data="{ 
        toasts: [],
        idCounter: 0,
        
        add(toast) {
            const id = this.idCounter++;
            const newToast = { ...toast, id };
            
            this.toasts.push(newToast);
            
            if (newToast.duration !== Infinity) {
                setTimeout(() => {
                    this.remove(id);
                }, newToast.duration || 5000);
            }
        },
        
        remove(id) {
            const index = this.toasts.findIndex(t => t.id === id);
            if (index !== -1) {
                this.toasts[index].removing = true;
                
                setTimeout(() => {
                    this.toasts = this.toasts.filter(t => t.id !== id);
                }, 300);
            }
        }
    }"
    x-on:sonner-add.window="add($event.detail)"
    {{ $attributes->merge(['class' => 'fixed z-50 flex flex-col gap-2 w-full sm:max-w-sm p-4 ' . $positionClass . ' ' . $class]) }}
    role="region"
    aria-label="Notifications"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div 
            x-show="!toast.removing"
            x-transition:enter="transform transition ease-out duration-300"
            x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
            x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            :class="{
                'bg-background border text-foreground': toast.variant === 'default',
                'bg-destructive text-destructive-foreground': toast.variant === 'destructive',
                'bg-primary text-primary-foreground': toast.variant === 'primary',
                'bg-secondary text-secondary-foreground': toast.variant === 'secondary',
                'hover:scale-105 hover:shadow-lg': {{ $expandOnHover ? 'true' : 'false' }}
            }"
            class="group pointer-events-auto relative flex w-full items-center justify-between space-x-4 overflow-hidden rounded-md border p-6 pr-8 shadow-lg transition-all"
            role="alert"
        >
            <div class="flex items-center gap-2">
                <div x-show="toast.icon" x-html="toast.icon"></div>
                <div class="grid gap-1">
                    <div x-show="toast.title" x-text="toast.title" class="text-sm font-semibold"></div>
                    <div x-show="toast.description" x-text="toast.description" class="text-sm opacity-90"></div>
                </div>
            </div>
            <button 
                type="button" 
                @click="remove(toast.id)"
                class="absolute right-2 top-2 rounded-md p-1 text-foreground/50 opacity-0 transition-opacity hover:text-foreground focus:opacity-100 focus:outline-none focus:ring-2 group-hover:opacity-100"
            >
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
                <span class="sr-only">Close</span>
            </button>
        </div>
    </template>
</div>

<script>
    window.toast = function(options) {
        if (typeof options === 'string') {
            options = { description: options };
        }
        
        const toast = {
            title: options.title || null,
            description: options.description || null,
            variant: options.variant || 'default',
            duration: options.duration || 5000,
            icon: options.icon || null,
        };
        
        window.dispatchEvent(new CustomEvent('sonner-add', { detail: toast }));
        
        // Return an object with a dismiss method
        return {
            dismiss: function() {
                // This is a placeholder - we can't actually dismiss by ID yet
                // but this maintains API compatibility
            }
        };
    };
    
    window.toast.success = function(options) {
        if (typeof options === 'string') {
            options = { description: options };
        }
        
        options.variant = 'primary';
        options.icon = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><polyline points="20 6 9 17 4 12"></polyline></svg>';
        
        return window.toast(options);
    };
    
    window.toast.error = function(options) {
        if (typeof options === 'string') {
            options = { description: options };
        }
        
        options.variant = 'destructive';
        options.icon = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>';
        
        return window.toast(options);
    };
    
    window.toast.info = function(options) {
        if (typeof options === 'string') {
            options = { description: options };
        }
        
        options.variant = 'default';
        options.icon = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>';
        
        return window.toast(options);
    };
    
    window.toast.warning = function(options) {
        if (typeof options === 'string') {
            options = { description: options };
        }
        
        options.variant = 'secondary';
        options.icon = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>';
        
        return window.toast(options);
    };
    
    window.toast.promise = function(promise, options = {}) {
        const id = Date.now();
        
        // Show loading toast
        const loadingToast = {
            id,
            title: options.loading?.title || 'Loading',
            description: options.loading?.description || 'Please wait...',
            variant: 'default',
            duration: Infinity,
            icon: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 animate-spin"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>'
        };
        
        window.dispatchEvent(new CustomEvent('sonner-add', { detail: loadingToast }));
        
        promise
            .then(result => {
                // Remove loading toast and show success toast
                const successToast = {
                    id,
                    title: options.success?.title || 'Success',
                    description: options.success?.description || 'Operation completed successfully',
                    variant: 'primary',
                    duration: options.success?.duration || 5000,
                    icon: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><polyline points="20 6 9 17 4 12"></polyline></svg>'
                };
                
                window.dispatchEvent(new CustomEvent('sonner-add', { detail: successToast }));
                return result;
            })
            .catch(error => {
                // Remove loading toast and show error toast
                const errorToast = {
                    id,
                    title: options.error?.title || 'Error',
                    description: options.error?.description || error.message || 'Something went wrong',
                    variant: 'destructive',
                    duration: options.error?.duration || 5000,
                    icon: '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>'
                };
                
                window.dispatchEvent(new CustomEvent('sonner-add', { detail: errorToast }));
                throw error;
            });
        
        return promise;
    };
</script>