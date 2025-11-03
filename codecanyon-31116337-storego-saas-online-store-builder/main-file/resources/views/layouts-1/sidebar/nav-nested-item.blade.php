@props(['item', 'config' => null])

@php
    $isActive = $item['isActive'] ?? false;
    $hasSubItems = isset($item['subItems']) && count($item['subItems']) > 0;
@endphp

<div x-data="{ nestedOpen: false }" class="relative">
    <button 
        @click="nestedOpen = !nestedOpen"
        class="flex w-full items-center gap-2 rounded-md px-2 py-1.5 text-sm font-medium text-muted-foreground transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
        :class="{ 
            'bg-accent/50 text-accent-foreground': {{ $isActive ? 'true' : 'false' }}
        }"
    >
        <span>{{ $item['title'] }}</span>
        <i class="fa-solid fa-chevron-right ml-auto transition-transform duration-200" :class="{'rotate-90': nestedOpen}"></i>
    </button>
    <div x-show="nestedOpen" x-cloak class="ml-4 space-y-1 mt-1">
        @foreach($item['subItems'] as $deepItem)
            <a 
                href="{{ $deepItem['url'] }}"
                @click.stop
                class="flex w-full items-center gap-2 rounded-md px-2 py-1.5 text-sm font-medium text-muted-foreground transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
                :class="{ 
                    'bg-accent/50 text-accent-foreground': {{ isset($deepItem['isActive']) && $deepItem['isActive'] ? 'true' : 'false' }}
                }"
            >
                <span>{{ $deepItem['title'] }}</span>
            </a>
        @endforeach
    </div>
</div>