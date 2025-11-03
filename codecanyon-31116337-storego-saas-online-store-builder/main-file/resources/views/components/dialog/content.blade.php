@props(['class' => '', 'size' => 'default'])

<div 
    x-cloak 
    x-show="open" 
    class="fixed inset-0 z-[10000] flex items-center justify-center" 
    data-slot="dialog-portal"
    @click.self="close()"
    x-init="$watch('open', value => { if (value) { $dispatch('dialog-change', { open: true }) } else { $dispatch('dialog-change', { open: false }) } })"
>
    <x-dialog.overlay />
    
    <div 
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="bg-background fixed top-[50%] left-[50%] z-[10001] grid w-full translate-x-[-50%] translate-y-[-50%] gap-4 rounded-lg border p-6 shadow-lg duration-200 
        {{ $size === 'xs' ? 'max-w-[calc(100%-2rem)] sm:max-w-xs' : '' }}
        {{ $size === 'sm' ? 'max-w-[calc(100%-2rem)] sm:max-w-sm' : '' }}
        {{ $size === 'default' ? 'max-w-[calc(100%-2rem)] sm:max-w-lg' : '' }}
        {{ $size === 'md' ? 'max-w-[calc(100%-2rem)] sm:max-w-xl' : '' }}
        {{ $size === 'lg' ? 'max-w-[calc(100%-2rem)] sm:max-w-3xl' : '' }}
        {{ $size === 'xl' ? 'max-w-[calc(100%-2rem)] sm:max-w-5xl' : '' }}
        {{ $size === '2xl' ? 'max-w-[calc(100%-2rem)] sm:max-w-7xl' : '' }}
        {{ $size === 'full' ? 'max-w-[95%] w-[95%] max-h-[90vh] overflow-auto' : '' }}
        {{ $class }}"
        data-slot="dialog-content"
        role="dialog"
        aria-modal="true"
        @click.outside="close()"
    >
        {{ $slot }}
        
        <button 
            @click="close()" 
            class="ring-offset-background focus:ring-ring data-[state=open]:bg-accent data-[state=open]:text-muted-foreground absolute top-4 right-4 rounded-xs opacity-70 transition-opacity hover:opacity-100 focus:ring-2 focus:ring-offset-2 focus:outline-hidden disabled:pointer-events-none"
            data-slot="dialog-close"
        >
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                <path d="M18 6 6 18"></path>
                <path d="m6 6 12 12"></path>
            </svg>
            <span class="sr-only">Close</span>
        </button>
    </div>
</div>