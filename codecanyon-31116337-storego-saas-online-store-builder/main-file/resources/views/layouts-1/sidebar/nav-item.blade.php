@props(['item', 'collapsed' => false, 'config' => null])

@php
    $isActive = $item['isActive'] ?? false;
    $hasSubItems = isset($item['items']) && count($item['items']) > 0;
    $icons = [
        'terminal-square' => '<i class="fa-solid fa-terminal"></i>',
        'bot' => '<i class="fa-solid fa-robot"></i>',
        'book-open' => '<i class="fa-solid fa-book-open"></i>',
        'settings-2' => '<i class="fa-solid fa-gear"></i>',
    ];
    
    // Convert string 'collapsed' to boolean if needed
    if (is_string($collapsed)) {
        $collapsed = $collapsed === 'collapsed';
    }
@endphp

<div 
    x-data="{ open: {{ $isActive ? 'true' : 'false' }} }" 
    class="group/collapsible relative" 
    x-id="['dropdown-menu']"
    @close-all-submenus.window="open = false">
    <button 
        x-ref="button"
        @click="collapsed ? (open = !open, $root.activeSubmenu = open ? $id('dropdown-menu') : null) : (open = !open)"
        type="button"
        class="group flex w-full items-center rounded-md px-2 py-1.5 text-sm font-medium transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring h-9 relative"
        :class="{ 
            'justify-center': collapsed, 
            'justify-start': !collapsed,
            'bg-accent/50 text-accent-foreground': {{ $isActive ? 'true' : 'false' }}
        }"
    >
        @if(isset($item['icon']))
            {!! $icons[$item['icon']] ?? '' !!}
        @endif
        <span x-show="!collapsed" class="ml-2">{{ $item['title'] }}</span>
        <i x-show="!collapsed" class="fa-solid fa-chevron-right ml-auto transition-transform duration-200" :class="{'rotate-90': open}"></i>
        
        <!-- Tooltip for collapsed state -->
        <div
            x-show="collapsed && !open"
            x-transition:enter="transition ease-out duration-100"
            x-transition:enter-start="opacity-0 -translate-x-2"
            x-transition:enter-end="opacity-100 translate-x-0"
            class="absolute left-full top-1/2 z-50 ml-2 -translate-y-1/2 rounded-md bg-popover px-2 py-1 text-xs text-popover-foreground shadow-md"
        >
            {{ $item['title'] }}
        </div>
    </button>
    
    <!-- Submenu for expanded sidebar -->
    <div x-show="open && !collapsed" x-cloak>
        <div class="ml-6 space-y-1">
            @foreach($item['items'] ?? [] as $subItem)
            @include('layouts.sidebar.nav-subitem', ['item' => $subItem,'config' => $config])
            @endforeach
        </div>
    </div>
    
    <!-- Submenu for collapsed sidebar -->
    <div 
        x-show="open && collapsed && $root.activeSubmenu === $id('dropdown-menu')" 
        x-cloak 
        x-transition
        class="fixed left-[80px] z-[9999] ml-2 w-56 rounded-md border bg-popover p-1 shadow-md sidebar-submenu"
        :data-id="$id('dropdown-menu')"
        style="position: fixed !important;"
        x-init="$watch('open', value => {
            if (value && collapsed) {
                $nextTick(() => {
                    $el.style.top = $refs.button.getBoundingClientRect().top + 'px';
                });
            }
        })"
        @click.outside="open = false; $root.activeSubmenu = null;"
    >
        <div class="py-1 px-1">
            <div class="px-2 py-1.5 text-xs font-medium text-muted-foreground">
                {{ $item['title'] }}
            </div>
            <div class="space-y-1">
                @foreach($item['items'] ?? [] as $subItem)
                @include('layouts.sidebar.nav-subitem', ['item' => $subItem, 'collapsed' => true, 'config' => $config])
                @endforeach
            </div>
        </div>
    </div>
</div>