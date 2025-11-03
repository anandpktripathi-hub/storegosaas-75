@props(['class' => ''])

<div 
    x-show="open"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-[9999] bg-black/50 {{ $class }}"
    style="position: fixed !important; top: 0 !important; right: 0 !important; bottom: 0 !important; left: 0 !important;"
    data-slot="dialog-overlay"
    aria-hidden="true"
></div>