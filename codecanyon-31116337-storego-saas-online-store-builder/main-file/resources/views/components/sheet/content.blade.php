@props([
    'side' => null,
    'class' => '',
])

@php
    $sideClasses = [
        'right' => 'data-[state=closed]:slide-out-to-right data-[state=open]:slide-in-from-right inset-y-0 right-0 h-full w-3/4 border-l sm:max-w-sm',
        'left' => 'data-[state=closed]:slide-out-to-left data-[state=open]:slide-in-from-left inset-y-0 left-0 h-full w-3/4 border-r sm:max-w-sm',
        'top' => 'data-[state=closed]:slide-out-to-top data-[state=open]:slide-in-from-top inset-x-0 top-0 h-auto border-b',
        'bottom' => 'data-[state=closed]:slide-out-to-bottom data-[state=open]:slide-in-from-bottom inset-x-0 bottom-0 h-auto border-t',
    ];
@endphp

<div 
    x-cloak 
    x-show="open" 
    class="fixed inset-0 z-50" 
    data-slot="sheet-portal"
    @click.self="close()"
>
    <x-sheet.overlay />
    
    <div 
        x-cloak
        x-show="open"
        x-transition:enter="data-[state=open]:animate-in"
        x-transition:enter-start="data-[state=closed]:duration-300"
        x-transition:enter-end="data-[state=open]:duration-500"
        x-bind:data-state="open ? 'open' : 'closed'"
        :class="sideClasses[side || 'right']"
        class="bg-background fixed z-50 flex flex-col gap-4 shadow-lg transition ease-in-out {{ $class }}"
        data-slot="sheet-content"
        @click.outside="close()"
    >
        {{ $slot }}
        
        <x-sheet.close class="ring-offset-background focus:ring-ring data-[state=open]:bg-secondary absolute top-4 right-4 rounded-xs opacity-70 transition-opacity hover:opacity-100 focus:ring-2 focus:ring-offset-2 focus:outline-hidden disabled:pointer-events-none">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                <path d="M18 6 6 18"></path>
                <path d="m6 6 12 12"></path>
            </svg>
            <span class="sr-only">Close</span>
        </x-sheet.close>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('sheetSides', () => ({
            sideClasses: {
                'right': 'data-[state=closed]:slide-out-to-right data-[state=open]:slide-in-from-right inset-y-0 right-0 h-full w-3/4 border-l sm:max-w-sm',
                'left': 'data-[state=closed]:slide-out-to-left data-[state=open]:slide-in-from-left inset-y-0 left-0 h-full w-3/4 border-r sm:max-w-sm',
                'top': 'data-[state=closed]:slide-out-to-top data-[state=open]:slide-in-from-top inset-x-0 top-0 h-auto border-b',
                'bottom': 'data-[state=closed]:slide-out-to-bottom data-[state=open]:slide-in-from-bottom inset-x-0 bottom-0 h-auto border-t'
            }
        }));
    });
</script>