@props(['items' => [], 'collapsed' => false, 'config' => null])
@php
    // Convert string 'collapsed' to boolean if needed
    if (is_string($collapsed)) {
        $collapsed = $collapsed === 'collapsed';
    }
@endphp

@php
    // SVG icon mapping
    $icons = [
        'terminal-square' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="M8 9h8"/><path d="M8 13h6"/><path d="M11 17h5"/><rect width="18" height="18" x="3" y="3" rx="2"/></svg>',
        'bot' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><rect width="18" height="10" x="3" y="11" rx="2"/><circle cx="12" cy="5" r="2"/><path d="M12 7v4"/><line x1="8" x2="8" y1="16" y2="16"/><line x1="16" x2="16" y1="16" y2="16"/></svg>',
        'book-open' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>',
        'settings-2' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="M20 7h-9"/><path d="M14 17H5"/><circle cx="17" cy="17" r="3"/><circle cx="7" cy="7" r="3"/></svg>',
    ];
@endphp

<div class="px-1 py-1">
    <div class="space-y-1">
        @foreach($items as $item)
        @include('layouts.sidebar.nav-item', ['item' => $item, 'collapsed' => $collapsed, 'config' => $config])
        @endforeach
    </div>
</div>