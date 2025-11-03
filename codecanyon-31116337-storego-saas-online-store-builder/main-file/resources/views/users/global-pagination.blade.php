@if ($paginator->hasPages())
<div class="mt-4">
    <div class="flex items-center justify-between">
        <p class="text-sm text-muted-foreground">
            {!! __('Showing') !!} <span class="font-medium">{{ $paginator->firstItem() }}</span> {!! __('to') !!} <span class="font-medium">{{ $paginator->lastItem() }}</span> {!! __('of') !!} <span class="font-medium">{{ $paginator->total() }}</span> {!! __('results') !!}
        </p>
        <nav class="inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
            @if ($paginator->onFirstPage())
                <a href="javascript:void(0);" class="relative inline-flex items-center rounded-l-md border border-input bg-background px-2 py-2 text-sm font-medium text-muted-foreground">
                    <span class="sr-only">{{ __('Previous') }}</span>
                    <x-icons name="chevron-left" class="h-4 w-4" />
                </a>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="relative inline-flex items-center rounded-l-md border border-input bg-background px-2 py-2 text-sm font-medium text-foreground hover:bg-accent focus:z-20">
                    <span class="sr-only">{{ __('Previous') }}</span>
                    <x-icons name="chevron-left" class="h-4 w-4" />
                </a>
            @endif
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="relative inline-flex items-center border border-input bg-background px-4 py-2 text-sm font-medium text-muted-foreground page-link">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <a href="javascript:void(0);" aria-current="page" class="relative z-10 inline-flex items-center border border-primary bg-primary/10 px-4 py-2 text-sm font-medium text-primary focus:z-20"><span class="page-link">{{ $page }}</span></a>
                        @else
                            <a href="{{ $url }}" class="relative hidden md:inline-flex items-center border border-input bg-background px-4 py-2 text-sm font-medium text-foreground hover:bg-accent focus:z-20">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="relative inline-flex items-center rounded-r-md border border-input bg-background px-2 py-2 text-sm font-medium text-foreground hover:bg-accent focus:z-20">
                    <span class="sr-only">{{ __('Next') }}</span>
                    <x-icons name="chevron-right" class="h-4 w-4" />
                </a>
            @else
                <a href="javascript:void(0);" class="relative inline-flex items-center rounded-r-md border border-input bg-background px-2 py-2 text-sm font-medium text-muted-foreground">
                    <span class="sr-only">{{ __('Next') }}</span>
                    <x-icons name="chevron-right" class="h-4 w-4" />
                </a>
            @endif
        </nav>
    </div>
</div>
@endif
