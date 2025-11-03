@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center gap-1">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="inline-flex items-center justify-center rounded-md border border-input bg-background h-9 px-3 text-sm font-medium shadow-sm opacity-50 cursor-not-allowed">
                <span class="sr-only">Previous</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="m15 18-6-6 6-6"></path></svg>
            </span>
        @else
            <a href="javascript:void(0)" data-page="{{ $paginator->currentPage() - 1 }}" class="pagination-link inline-flex items-center justify-center rounded-md border border-input bg-background h-9 px-3 text-sm font-medium shadow-sm transition-colors hover:bg-accent hover:text-accent-foreground">
                <span class="sr-only">Previous</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="m15 18-6-6 6-6"></path></svg>
            </a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <span class="px-2">{{ $element }}</span>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="inline-flex items-center justify-center rounded-md bg-primary text-primary-foreground h-9 min-w-9 px-3 text-sm font-medium shadow-sm">
                            {{ $page }}
                        </span>
                    @else
                        <a href="javascript:void(0)" data-page="{{ $page }}" class="pagination-link inline-flex items-center justify-center rounded-md border border-input bg-background h-9 min-w-9 px-3 text-sm font-medium shadow-sm transition-colors hover:bg-accent hover:text-accent-foreground">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="javascript:void(0)" data-page="{{ $paginator->currentPage() + 1 }}" class="pagination-link inline-flex items-center justify-center rounded-md border border-input bg-background h-9 px-3 text-sm font-medium shadow-sm transition-colors hover:bg-accent hover:text-accent-foreground">
                <span class="sr-only">Next</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="m9 18 6-6-6-6"></path></svg>
            </a>
        @else
            <span class="inline-flex items-center justify-center rounded-md border border-input bg-background h-9 px-3 text-sm font-medium shadow-sm opacity-50 cursor-not-allowed">
                <span class="sr-only">Next</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="m9 18 6-6-6-6"></path></svg>
            </span>
        @endif
    </nav>
@endif