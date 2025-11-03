@props(['type' => 'success', 'message' => ''])

<div 
    x-data="{ show: true }" 
    x-show="show" 
    x-init="setTimeout(() => show = false, 5000)"
    x-transition:enter="transform ease-out duration-300 transition"
    x-transition:enter-start="translate-y-2 opacity-0"
    x-transition:enter-end="translate-y-0 opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed top-4 right-4 z-11000 w-full max-w-sm overflow-hidden rounded-lg border shadow-lg pointer-events-auto"
    :class="{
        'bg-background text-foreground border-border': true,
    }"
    role="alert"
>
    <div class="relative flex items-center p-4">
        <div class="flex-shrink-0 mr-3" :class="{
            'text-green-500': '{{ $type }}' === 'success',
            'text-red-500': '{{ $type }}' === 'error',
            'text-blue-500': '{{ $type }}' === 'info',
            'text-yellow-500': '{{ $type }}' === 'warning'
        }">
            @if($type === 'success')
                <x-icons name="check-circle" class="size-5" />
            @elseif($type === 'error')
                <x-icons name="alert-circle" class="size-5" />
            @elseif($type === 'info')
                <x-icons name="info" class="size-5" />
            @elseif($type === 'warning')
                <x-icons name="alert-triangle" class="size-5" />
            @endif
        </div>
        @php
            $message = html_entity_decode($message);
        @endphp
        <div class="flex-1">
            <p class="text-sm font-medium">{!! $message !!}</p>
        </div>
        <button 
            type="button" 
            @click="show = false" 
            class="ml-4 flex-shrink-0 flex items-center justify-center h-6 w-6 rounded-md text-muted-foreground hover:text-foreground hover:bg-muted focus:outline-none"
        >
            <span class="sr-only">Close</span>
            <x-icons name="x" class="size-4" />
        </button>
    </div>
</div>