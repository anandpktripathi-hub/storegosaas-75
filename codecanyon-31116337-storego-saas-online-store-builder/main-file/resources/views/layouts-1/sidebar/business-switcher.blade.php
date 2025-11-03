@props(['businesses' => []])

<div 
    x-data="{ 
        activeBusiness: {{ $businesses[0]['id'] ?? 1 }},
        businessName: '{{ $businesses[0]['name'] ?? 'Main Business' }}',
        open: false
    }" 
    class="relative px-1 py-1"
>
    <button 
        @click="open = !open" 
        class="flex w-full items-center justify-between rounded-md px-1 py-1.5 text-sm font-medium hover:bg-accent hover:text-accent-foreground transition-colors h-9"
        :class="{ 'bg-accent text-accent-foreground': open }"
    >
        <div class="flex items-center gap-2">
            <div class="flex h-4 w-4 shrink-0 items-center justify-center">
                <i class="fa-solid fa-briefcase"></i>
            </div>
            <span class="truncate" x-text="businessName"></span>
        </div>
        <i class="fa-solid fa-chevron-down ml-auto transition-transform" :class="{ 'rotate-180': open }"></i>
    </button>
    
    <div 
        x-cloak 
        x-show="open" 
        @click.away="open = false"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95"
        x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute left-0 z-10 mt-1 w-full rounded-md border bg-popover p-1 shadow-md"
    >
        @foreach($businesses as $business)
        <button 
            @click="activeBusiness = {{ $business['id'] ?? 1 }}; businessName = '{{ $business['name'] }}'; open = false" 
            class="flex w-full items-center justify-between rounded-sm px-2 py-1.5 text-sm hover:bg-accent hover:text-accent-foreground transition-colors"
        >
            <div class="flex items-center gap-2">
                <div class="flex h-4 w-4 shrink-0 items-center justify-center">
                    <i class="fa-solid fa-briefcase"></i>
                </div>
                <span class="truncate text-left">{{ $business['name'] }}</span>
            </div>
            <template x-if="activeBusiness === {{ $business['id'] ?? 1 }}">
                <i class="fa-solid fa-check"></i>
            </template>
        </button>
        @endforeach
        
        <div class="my-1 h-px bg-muted"></div>
        
        <button 
            class="flex w-full items-center gap-2 rounded-sm px-2 py-1.5 text-sm hover:bg-accent hover:text-accent-foreground transition-colors"
        >
            <div class="flex h-4 w-4 shrink-0 items-center justify-center">
                <i class="fa-solid fa-plus"></i>
            </div>
            <div class="font-medium text-muted-foreground text-left">Add business</div>
        </button>
    </div>
</div>