@props(['data' => [], 'columns' => [], 'pagination' => null])

<div class="rounded-md border shadow-sm bg-card" id="data-table-container">
    <div class="py-4 px-6 flex flex-col sm:flex-row items-start sm:items-center justify-between border-b">
        <div>
            <div class="inline-flex items-center">
                <label for="table-length" class="mr-2 text-sm font-medium text-muted-foreground">{{ __('Show') }}</label>
                <select id="table-length" class="h-9 rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
                <span class="ml-2 text-sm font-medium text-muted-foreground">{{ __('entries') }}</span>
            </div>
        </div>
        <div class="flex flex-col sm:flex-row items-end sm:items-center gap-4">
            <div class="flex items-center gap-2">
                <div class="relative">
                    <x-icons name="search" class="absolute left-2.5 top-2.5 h-4 w-4 text-muted-foreground" />
                    <input type="search" id="table-search" placeholder="{{ __('Search...') }}" class="pl-8 h-9 w-full sm:w-[200px] rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring">
                </div>
            </div>
        </div>
    </div>
    
    <div class="relative w-full overflow-auto">
        <table class="w-full caption-bottom text-sm">
            <thead>
                <tr>
                    @foreach($columns as $column)
                    <th class="h-10 px-4 text-left align-middle font-medium text-muted-foreground bg-secondary/20 border-b">
                        {{ $column['label'] ?? $column }}
                    </th>
                    @endforeach
                </tr>
            </thead>
            <tbody id="table-body">
                @forelse($data as $row)
                <tr class="hover:bg-muted/30 transition-colors table-row">
                    @foreach($columns as $key => $column)
                    <td class="p-4 align-middle border-b h-11">
                        @if(is_array($column) && isset($column['render']))
                            {!! $column['render']($row) !!}
                        @else
                            {{ $row[is_array($column) ? ($column['field'] ?? $key) : $key] ?? '' }}
                        @endif
                    </td>
                    @endforeach
                </tr>
                @empty
                <tr>
                    <td colspan="{{ count($columns) }}" class="p-4 text-center text-muted-foreground">
                        {{ __('No records found') }}
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="flex flex-wrap items-center justify-between px-6 py-4 border-t">
        <div class="text-sm text-muted-foreground" id="table-info">
            @if($pagination)
            <span id="showing-text">
                {{ __('Showing') }} {{ $pagination->firstItem() ?? 0 }} {{ __('to') }} {{ $pagination->lastItem() ?? 0 }} {{ __('of') }} {{ $pagination->total() ?? 0 }} {{ __('results') }}
            </span>
            @else
            <span id="showing-text" style="display: none;">
                {{ __('Showing 0 to 0 of 0 results') }}
            </span>
            @endif
            <span id="filtered-text" style="display: none;">
                {{ __('Showing') }} <span id="filtered-count">{{ count($data) }}</span> {{ __('results') }}
            </span>
        </div>
        <div class="flex items-center space-x-4" id="pagination-container">
            @if($pagination)
                {{ $pagination->links('components.table-pagination') }}
            @endif
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        initTableSearch();
    });
    
    function initTableSearch() {
        const searchInput = document.getElementById('table-search');
        const tableRows = document.querySelectorAll('#table-body tr.table-row');
        const lengthSelect = document.getElementById('table-length');
        const paginationContainer = document.getElementById('pagination-container');
        const showingText = document.getElementById('showing-text');
        const filteredText = document.getElementById('filtered-text');
        const filteredCount = document.getElementById('filtered-count');
        
        // Search functionality
        if (searchInput) {
            let debounceTimer;
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                
                // Clear previous timeout
                clearTimeout(debounceTimer);
                
                // If search is empty, restore normal view
                if (!searchTerm) {
                    // Reload the original page data
                    fetch(window.location.pathname, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.text())
                    .then(html => {
                        // Create a temporary element to parse the HTML
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');
                        
                        // Update table body
                        const newTableBody = doc.getElementById('table-body');
                        const currentTableBody = document.getElementById('table-body');
                        if (newTableBody && currentTableBody) {
                            currentTableBody.innerHTML = newTableBody.innerHTML;
                        }
                        
                        // Update info text
                        const newShowingText = doc.getElementById('showing-text');
                        if (newShowingText && showingText) {
                            showingText.style.display = 'inline';
                            showingText.innerHTML = newShowingText.innerHTML;
                        }
                        
                        // Update pagination
                        const newPaginationContainer = doc.getElementById('pagination-container');
                        if (newPaginationContainer && paginationContainer) {
                            paginationContainer.style.display = '';
                            paginationContainer.innerHTML = newPaginationContainer.innerHTML;
                        }
                        
                        filteredText.style.display = 'none';
                        
                        // Re-initialize search after content update
                        initTableSearch();
                    })
                    .catch(error => {
                        console.error('Error fetching original data:', error);
                    });
                    return;
                }
                
                // Debounce search to avoid too many requests
                debounceTimer = setTimeout(() => {
                    // Show loading state
                    filteredText.innerHTML = "Searching...";
                    showingText.style.display = 'none';
                    filteredText.style.display = 'inline';
                    paginationContainer.style.display = 'none';
                    
                    // Fetch all records with search term
                    fetch(window.location.pathname + '?per_page=1000&search_all=' + searchTerm, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.text())
                    .then(html => {
                        // Create a temporary element to parse the HTML
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');
                        
                        // Update table body with search results
                        const newTableBody = doc.getElementById('table-body');
                        const currentTableBody = document.getElementById('table-body');
                        if (newTableBody && currentTableBody) {
                            currentTableBody.innerHTML = newTableBody.innerHTML;
                        }
                        
                        // Get the filtered count from the new HTML
                        const newFilteredCount = doc.getElementById('filtered-count');
                        if (newFilteredCount && filteredCount) {
                            filteredText.innerHTML = 'Showing <span id="filtered-count">' + newFilteredCount.textContent + '</span> results';
                        } else {
                            // Count visible rows as fallback
                            const visibleRows = currentTableBody.querySelectorAll('tr.table-row');
                            filteredText.innerHTML = 'Showing <span id="filtered-count">' + visibleRows.length + '</span> results';
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching search results:', error);
                        filteredText.innerHTML = 'Error searching';
                    });
                }, 300); // 300ms debounce
            });
        }
        
        // Handle pagination clicks
        document.addEventListener('click', function(e) {
            const pageLink = e.target.closest('.pagination-link');
            if (pageLink) {
                e.preventDefault();
                const page = pageLink.dataset.page;
                
                // Clear search when paginating
                if (searchInput && searchInput.value) {
                    searchInput.value = '';
                    // Reset visibility of all rows
                    tableRows.forEach(row => {
                        row.style.display = '';
                    });
                    showingText.style.display = 'inline';
                    filteredText.style.display = 'none';
                }
                
                // Fetch the new page content without adding query parameters
                fetch(window.location.pathname + '?page=' + page, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.text())
                .then(html => {
                    // Create a temporary element to parse the HTML
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    
                    // Update table body
                    const newTableBody = doc.getElementById('table-body');
                    const currentTableBody = document.getElementById('table-body');
                    if (newTableBody && currentTableBody) {
                        currentTableBody.innerHTML = newTableBody.innerHTML;
                    }
                    
                    // Update info text
                    const newShowingText = doc.getElementById('showing-text');
                    if (newShowingText && showingText) {
                        showingText.innerHTML = newShowingText.innerHTML;
                    }
                    
                    // Update pagination
                    const newPaginationContainer = doc.getElementById('pagination-container');
                    if (newPaginationContainer && paginationContainer) {
                        paginationContainer.innerHTML = newPaginationContainer.innerHTML;
                    }
                    
                    // Re-initialize search after content update
                    initTableSearch();
                })
                .catch(error => {
                    console.error('Error fetching page:', error);
                });
            }
        });
        
        // Handle length change
        if (lengthSelect) {
            lengthSelect.addEventListener('change', function() {
                const perPage = this.value;
                
                // Fetch the new page content with per_page parameter but don't update URL
                fetch(window.location.pathname + '?per_page=' + perPage, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.text())
                .then(html => {
                    // Create a temporary element to parse the HTML
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    
                    // Update table body
                    const newTableBody = doc.getElementById('table-body');
                    const currentTableBody = document.getElementById('table-body');
                    if (newTableBody && currentTableBody) {
                        currentTableBody.innerHTML = newTableBody.innerHTML;
                    }
                    
                    // Update info text
                    const newShowingText = doc.getElementById('showing-text');
                    if (newShowingText && showingText) {
                        showingText.innerHTML = newShowingText.innerHTML;
                    }
                    
                    // Update pagination
                    const newPaginationContainer = doc.getElementById('pagination-container');
                    if (newPaginationContainer && paginationContainer) {
                        paginationContainer.innerHTML = newPaginationContainer.innerHTML;
                    }
                    
                    // Re-initialize search after content update
                    initTableSearch();
                })
                .catch(error => {
                    console.error('Error fetching page:', error);
                });
            });
        }
    }
</script>