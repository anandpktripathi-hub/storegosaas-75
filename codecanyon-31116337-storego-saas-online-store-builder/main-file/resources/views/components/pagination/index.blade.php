@props([
    'currentPage' => 1,
    'totalPages' => 1,
    'class' => '',
])

<nav 
    role="navigation" 
    aria-label="Pagination Navigation"
    {{ $attributes->merge(['class' => 'flex items-center justify-center space-x-1 ' . $class]) }}
>
    {{-- Previous button --}}
    <a 
        href="{{ $currentPage > 1 ? '?page=' . ($currentPage - 1) : '#' }}"
        class="inline-flex h-9 w-9 items-center justify-center rounded-md border {{ $currentPage > 1 ? 'hover:bg-accent hover:text-accent-foreground' : 'opacity-50 cursor-not-allowed' }}"
        {{ $currentPage <= 1 ? 'aria-disabled="true"' : '' }}
    >
        <span class="sr-only">Previous Page</span>
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
            <path d="m15 18-6-6 6-6"/>
        </svg>
    </a>
    
    {{-- Page numbers --}}
    @php
        $visiblePages = min(5, $totalPages);
        $startPage = max(1, min($currentPage - floor($visiblePages / 2), $totalPages - $visiblePages + 1));
        $endPage = min($startPage + $visiblePages - 1, $totalPages);
    @endphp
    
    @if ($startPage > 1)
        <a href="?page=1" class="inline-flex h-9 w-9 items-center justify-center rounded-md border hover:bg-accent hover:text-accent-foreground">1</a>
        @if ($startPage > 2)
            <span class="inline-flex h-9 w-9 items-center justify-center">...</span>
        @endif
    @endif
    
    @for ($i = $startPage; $i <= $endPage; $i++)
        <a 
            href="?page={{ $i }}"
            class="inline-flex h-9 w-9 items-center justify-center rounded-md {{ $i === $currentPage ? 'bg-primary text-primary-foreground' : 'border hover:bg-accent hover:text-accent-foreground' }}"
            {{ $i === $currentPage ? 'aria-current="page"' : '' }}
        >
            {{ $i }}
        </a>
    @endfor
    
    @if ($endPage < $totalPages)
        @if ($endPage < $totalPages - 1)
            <span class="inline-flex h-9 w-9 items-center justify-center">...</span>
        @endif
        <a href="?page={{ $totalPages }}" class="inline-flex h-9 w-9 items-center justify-center rounded-md border hover:bg-accent hover:text-accent-foreground">{{ $totalPages }}</a>
    @endif
    
    {{-- Next button --}}
    <a 
        href="{{ $currentPage < $totalPages ? '?page=' . ($currentPage + 1) : '#' }}"
        class="inline-flex h-9 w-9 items-center justify-center rounded-md border {{ $currentPage < $totalPages ? 'hover:bg-accent hover:text-accent-foreground' : 'opacity-50 cursor-not-allowed' }}"
        {{ $currentPage >= $totalPages ? 'aria-disabled="true"' : '' }}
    >
        <span class="sr-only">Next Page</span>
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
            <path d="m9 18 6-6-6-6"/>
        </svg>
    </a>
</nav>