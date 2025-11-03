@props(['item', 'collapsed' => false, 'config' => null])

@php
    $isActive = $item['isActive'] ?? false;
    $hasSubItems = isset($item['subItems']) && count($item['subItems']) > 0;
@endphp

@if($hasSubItems)
    <div x-data="{ subOpen: {{ $isActive ? 'true' : 'false' }} }" class="relative">
        <button 
            @click="subOpen = !subOpen"
            class="flex w-full items-center gap-2 rounded-md px-2 py-1.5 text-sm font-medium text-muted-foreground transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
            :class="{ 
                'bg-accent/50 text-accent-foreground': {{ $isActive ? 'true' : 'false' }}
            }"
        >
            <span>{{ $item['title'] }}</span>
            <i class="fa-solid fa-chevron-right ml-auto transition-transform duration-200" :class="{'rotate-90': subOpen}"></i>
        </button>
        <div x-show="subOpen" x-cloak class="{{ $collapsed ? 'pl-2' : 'ml-4' }} space-y-1 mt-1">
            @foreach($item['subItems'] as $nestedItem)
                @if(isset($nestedItem['subItems']))
                @include('layouts.sidebar.nav-nested-item', ['item' => $nestedItem,'config' => $config])
                @else
                    <a 
                        href="{{ $nestedItem['url'] }}"
                        @click.stop
                        class="flex w-full items-center gap-2 rounded-md px-2 py-1.5 text-sm font-medium text-muted-foreground transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
                        :class="{ 
                            'bg-accent/50 text-accent-foreground': {{ isset($nestedItem['isActive']) && $nestedItem['isActive'] ? 'true' : 'false' }}
                        }"
                    >
                        <span>{{ $nestedItem['title'] }}</span>
                    </a>
                @endif
            @endforeach
        </div>
    </div>
@else
    <a 
        href="{{ $item['url'] }}"
        @click.stop
        class="flex w-full items-center gap-2 rounded-md px-2 py-1.5 text-sm font-medium text-muted-foreground transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
        :class="{ 
            'bg-accent/50 text-accent-foreground': {{ $isActive ? 'true' : 'false' }}
        }"
    >
        <span>{{ $item['title'] }}</span>
    </a>
@endif