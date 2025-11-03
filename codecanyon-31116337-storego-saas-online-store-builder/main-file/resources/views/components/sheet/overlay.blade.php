@props(['class' => ''])

<div 
    x-cloak
    x-show="open"
    x-transition:enter="data-[state=open]:animate-in"
    x-transition:enter-start="data-[state=closed]:fade-out-0"
    x-transition:enter-end="data-[state=open]:fade-in-0"
    @click="open = false"
    class="fixed inset-0 z-50 bg-black/50 {{ $class }}"
    data-slot="sheet-overlay"
></div>