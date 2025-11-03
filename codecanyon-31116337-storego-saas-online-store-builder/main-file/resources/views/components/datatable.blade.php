@props(['dataTable'])

<div class="rounded-md border shadow-sm bg-card">
    <div class="py-4 px-6 flex flex-col sm:flex-row items-start sm:items-center justify-between border-b">
        <div>
            <div class="inline-flex items-center">
                <label for="table-length" class="mr-2 text-sm font-medium text-muted-foreground">Show</label>
                <select id="table-length" class="h-9 rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
                <span class="ml-2 text-sm font-medium text-muted-foreground">entries</span>
            </div>
        </div>
        <div class="flex flex-col sm:flex-row items-end sm:items-center gap-4">
            <div class="flex items-center gap-2">
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="inline-flex items-center justify-center h-9 w-9 rounded-md border bg-background shadow-xs hover:bg-accent hover:text-accent-foreground">
                        <x-icons name="export" class="h-4 w-4" />
                        <span class="sr-only">Export</span>
                    </button>
                    
                    <div x-show="open" 
                         @click.away="open = false"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 divide-y divide-gray-100 focus:outline-none z-10"
                         style="display: none;">
                        <div class="py-1">
                            <a href="#" id="btn-print" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <x-icons name="print" class="h-4 w-4 mr-2" />
                                Print
                            </a>
                            <a href="#" id="btn-csv" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <x-icons name="file-csv" class="h-4 w-4 mr-2" />
                                CSV
                            </a>
                            <a href="#" id="btn-excel" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <x-icons name="file-excel" class="h-4 w-4 mr-2" />
                                Excel
                            </a>
                        </div>
                    </div>
                </div>
                
                <x-tooltip.index>
                    <x-tooltip.trigger>
                        <x-button.index id="reset-filters" variant="outline" size="icon" class="h-9 w-9">
                            <x-icons name="reset" class="h-4 w-4" />
                            <span class="sr-only">Reset</span>
                        </x-button.index>
                    </x-tooltip.trigger>
                    <x-tooltip.content>
                        Reset Filters
                    </x-tooltip.content>
                </x-tooltip.index>
                
                <x-tooltip.index>
                    <x-tooltip.trigger>
                        <x-button.index id="reload-data" variant="outline" size="icon" class="h-9 w-9">
                            <x-icons name="reload" class="h-4 w-4" />
                            <span class="sr-only">Reload</span>
                        </x-button.index>
                    </x-tooltip.trigger>
                    <x-tooltip.content>
                        Reload Data
                    </x-tooltip.content>
                </x-tooltip.index>
                
                <div class="relative">
                    <x-icons name="search" class="absolute left-2.5 top-2.5 h-4 w-4 text-muted-foreground" />
                    <input type="search" id="table-search" placeholder="Search..." class="pl-8 h-9 w-full sm:w-[200px] rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring">
                </div>
            </div>
        </div>
    </div>
    
    <div class="relative w-full overflow-hidden">
        {!! $dataTable->table(['class' => 'w-full caption-bottom text-sm']) !!}
    </div>
    
    <div class="flex items-center justify-between px-6 py-4 border-t">
        <div class="text-sm text-muted-foreground" id="table-info">
            Showing <span id="table-start">0</span> to <span id="table-end">0</span> of <span id="table-total">0</span> results
        </div>
        <div class="flex items-center space-x-4" id="table-pagination">
            <!-- Pagination will be inserted here by DataTables -->
        </div>
    </div>
    
    <style>
        /* Shadcn UI styling */
        .dataTables_wrapper {
            font-family: var(--font-sans);
        }
        
        .dataTables_wrapper .dataTables_processing {
            background: hsl(var(--background));
            border-radius: 0.5rem;
            box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
            border: 1px solid hsl(var(--border));
            margin-top: 0;
            padding: 1rem;
        }
        
        table.dataTable {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
            table-layout: fixed;
        }
        
        /* Ensure proper column sizing */
        table.dataTable th,
        table.dataTable td {
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        table.dataTable thead th {
            font-weight: 500;
            color: hsl(var(--muted-foreground));
            border-bottom: 1px solid hsl(var(--border));
            padding: 0.5rem 1rem;
            text-align: left;
            font-size: 0.875rem;
            line-height: 1.25rem;
            background-color: hsl(var(--secondary) / 0.2);
            height: 2.5rem;
        }
        
        table.dataTable tbody td {
            padding: 0.5rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid hsl(var(--border));
            font-size: 0.875rem;
            height: 2.75rem;
        }
        
        table.dataTable tbody tr {
            transition: background-color 0.2s ease;
        }
        
        table.dataTable tbody tr:hover {
            background-color: hsl(var(--muted) / 0.3);
        }
        
        /* Pagination styling */
        .dataTables_wrapper .dataTables_paginate {
            padding: 0.5rem 0;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.375rem;
            border: 1px solid hsl(var(--border));
            background-color: hsl(var(--background));
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
            font-weight: 500;
            height: 2rem;
            min-width: 2rem;
            margin: 0 0.125rem;
            color: hsl(var(--foreground)) !important;
            box-shadow: none;
            transition: all 0.15s ease;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: hsl(var(--primary));
            color: hsl(var(--primary-foreground)) !important;
            border-color: hsl(var(--primary));
            font-weight: 500;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover:not(.current):not(.disabled) {
            background: hsl(var(--accent));
            color: hsl(var(--accent-foreground)) !important;
            border-color: hsl(var(--accent));
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
            background: hsl(var(--background));
            color: hsl(var(--foreground)) !important;
            border-color: hsl(var(--border));
        }
        
        /* Info text styling */
        .dataTables_wrapper .dataTables_info {
            color: hsl(var(--muted-foreground));
            font-size: 0.875rem;
            padding: 0.5rem 0;
        }
        
        /* Remove default DataTables styling */
        table.dataTable.no-footer {
            border-bottom: none;
        }
        
        .dataTables_wrapper.no-footer .dataTables_scrollBody {
            border-bottom: none;
        }
        
        /* Fix button styling */
        .dataTables_wrapper .dt-buttons {
            display: none;
        }
        
        /* Pagination buttons styling - match with other buttons */
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.375rem;
            border: 1px solid hsl(var(--border));
            background-color: hsl(var(--background));
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
            font-weight: 500;
            height: 2.25rem;
            min-width: 2.25rem;
            margin: 0 0.125rem;
            color: hsl(var(--foreground)) !important;
            transition: all 0.15s ease;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover:not(.current):not(.disabled) {
            background-color: hsl(var(--accent));
            color: hsl(var(--accent-foreground)) !important;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background-color: hsl(var(--primary));
            color: hsl(var(--primary-foreground)) !important;
            border-color: hsl(var(--primary));
        }
        
        /* Override default DataTable styling */
        .dataTable-top, .dataTable-dropdown, .dataTable-search, .dataTable-bottom {
            display: none !important;
        }
        
        /* Hide default info and pagination */
        .dataTables_info, .dataTables_paginate {
            display: none !important;
        }
    </style>
</div>

<script>
    $(document).ready(function() {
        // Get the DataTable instance
        var dataTable = window.LaravelDataTables[Object.keys(window.LaravelDataTables)[0]];
        

        
        // Custom search functionality
        $('#table-search').on('keyup', function() {
            dataTable.search(this.value).draw();
        });
        
        // Reset filters button
        $('#reset-filters').on('click', function() {
            $('#table-search').val('');
            dataTable.search('').draw();
        });
        
        // Reload data button
        $('#reload-data').on('click', function() {
            dataTable.ajax.reload();
        });
        
        // Page length dropdown
        $('#table-length').on('change', function() {
            dataTable.page.len($(this).val()).draw();
        });
        
        // Export buttons
        $('#btn-print').on('click', function(e) {
            e.preventDefault();
            
            // Set page length to -1 to get all records
            var originalLength = dataTable.page.len();
            dataTable.page.len(-1).draw(false);
            
            // Wait for the draw to complete
            setTimeout(function() {
                var table = dataTable.table().node();
                var printWindow = window.open('', '_blank');
                printWindow.document.write('<html><head><title>Print</title>');
                printWindow.document.write('<style>table{border-collapse:collapse;width:100%}th,td{border:1px solid #ddd;padding:8px;text-align:left}</style>');
                printWindow.document.write('</head><body>');
                
                // Clone table and find Action column index
                var $tableClone = $(table).clone();
                var actionColumnIndex = -1;
                $tableClone.find('thead th').each(function(index) {
                    if ($(this).text().trim() === 'Action') {
                        actionColumnIndex = index;
                        return false;
                    }
                });
                
                // Remove Action column if found
                if (actionColumnIndex !== -1) {
                    $tableClone.find('thead th').eq(actionColumnIndex).remove();
                    $tableClone.find('tbody tr').each(function() {
                        $(this).find('td').eq(actionColumnIndex).remove();
                    });
                }
                
                printWindow.document.write($tableClone.prop('outerHTML'));
                printWindow.document.write('</body></html>');
                printWindow.document.close();
                
                // Restore original page length
                dataTable.page.len(originalLength).draw(false);
            }, 100);
            // Removed automatic print dialog
        });
        
        $('#btn-csv').on('click', function(e) {
            e.preventDefault();
            
            // Set page length to -1 to get all records
            var originalLength = dataTable.page.len();
            dataTable.page.len(-1).draw(false);
            
            // Wait for the draw to complete
            setTimeout(function() {
                var csvData = [];
                var table = dataTable.table().node();
                
                // Get headers (excluding Action column)
                var headers = [];
                var actionColumnIndex = -1;
                $(table).find('thead th').each(function(index) {
                    var text = $(this).text().trim();
                    if (text === 'Action') {
                        actionColumnIndex = index;
                    } else {
                        headers.push('"' + text + '"');
                    }
                });
                csvData.push(headers.join(','));
                
                // Get all data (excluding Action column)
                $(table).find('tbody tr').each(function() {
                    var row = [];
                    $(this).find('td').each(function(index) {
                        if (index !== actionColumnIndex) {
                            var text = $(this).text().trim();
                            row.push('"' + text.replace(/"/g, '""') + '"');
                        }
                    });
                    csvData.push(row.join(','));
                });
                
                // Download
                var blob = new Blob([csvData.join('\n')], {type: 'text/csv;charset=utf-8;'});
                var link = document.createElement('a');
                var url = URL.createObjectURL(blob);
                link.setAttribute('href', url);
                link.setAttribute('download', 'export.csv');
                link.style.visibility = 'hidden';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                
                // Restore original page length
                dataTable.page.len(originalLength).draw(false);
            }, 100);
        });
        
        $('#btn-excel').on('click', function(e) {
            e.preventDefault();
            
            // Set page length to -1 to get all records
            var originalLength = dataTable.page.len();
            dataTable.page.len(-1).draw(false);
            
            // Wait for the draw to complete
            setTimeout(function() {
                var excelData = [];
                var table = dataTable.table().node();
                
                // Get headers (excluding Action column)
                var headers = [];
                var actionColumnIndex = -1;
                $(table).find('thead th').each(function(index) {
                    var text = $(this).text().trim();
                    if (text === 'Action') {
                        actionColumnIndex = index;
                    } else {
                        headers.push('"' + text + '"');
                    }
                });
                excelData.push(headers.join('\t'));
                
                // Get all data (excluding Action column)
                $(table).find('tbody tr').each(function() {
                    var row = [];
                    $(this).find('td').each(function(index) {
                        if (index !== actionColumnIndex) {
                            var text = $(this).text().trim();
                            row.push('"' + text.replace(/"/g, '""') + '"');
                        }
                    });
                    excelData.push(row.join('\t'));
                });
                
                // Download
                var blob = new Blob([excelData.join('\n')], {type: 'application/vnd.ms-excel;charset=utf-8;'});
                var link = document.createElement('a');
                var url = URL.createObjectURL(blob);
                link.setAttribute('href', url);
                link.setAttribute('download', 'export.xls');
                link.style.visibility = 'hidden';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                
                // Restore original page length
                dataTable.page.len(originalLength).draw(false);
            }, 100);
        });
        
        // Update custom pagination and info
        dataTable.on('draw.dt', function() {
            var info = dataTable.page.info();
            $('#table-start').text(info.start + 1);
            $('#table-end').text(info.end);
            $('#table-total').text(info.recordsDisplay);
            
            // Create custom pagination
            var $pagination = $('#table-pagination');
            $pagination.empty();
            
            // Previous button
            var prevDisabled = !info.page ? 'disabled' : '';
            var $prev = $('<button class="inline-flex items-center justify-center rounded-md border border-input bg-background h-9 px-3 text-sm font-medium shadow-sm transition-colors hover:bg-accent hover:text-accent-foreground ' + prevDisabled + '">' +
                '<span class="sr-only">Previous</span>' +
                '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="m15 18-6-6 6-6"></path></svg>' +
                '</button>');
            
            if (!prevDisabled) {
                $prev.on('click', function() {
                    dataTable.page('previous').draw('page');
                });
            }
            
            $pagination.append($prev);
            
            // Page buttons
            var pages = [];
            var totalPages = info.pages;
            var currentPage = info.page;
            
            // Always show first page
            if (totalPages > 1) {
                pages.push(0);
            }
            
            // Current page and neighbors
            for (var i = Math.max(1, currentPage - 1); i <= Math.min(currentPage + 1, totalPages - 2); i++) {
                if (pages.indexOf(i) === -1) {
                    pages.push(i);
                }
            }
            
            // Always show last page if more than one page
            if (totalPages > 1) {
                pages.push(totalPages - 1);
            }
            
            // Sort and add ellipsis
            pages.sort(function(a, b) { return a - b; });
            for (var i = 0; i < pages.length - 1; i++) {
                if (pages[i + 1] - pages[i] > 1) {
                    pages.splice(i + 1, 0, '...');
                }
            }
            
            // Add page buttons
            $.each(pages, function(i, page) {
                if (page === '...') {
                    $pagination.append('<span class="px-2">...</span>');
                } else {
                    var isActive = page === currentPage;
                    var buttonClass = isActive ? 
                        'inline-flex items-center justify-center rounded-md bg-primary text-primary-foreground h-9 min-w-9 px-3 text-sm font-medium shadow-sm' : 
                        'inline-flex items-center justify-center rounded-md border border-input bg-background h-9 min-w-9 px-3 text-sm font-medium shadow-sm transition-colors hover:bg-accent hover:text-accent-foreground';
                    
                    var $button = $('<button class="' + buttonClass + '">' + (page + 1) + '</button>');
                    
                    if (!isActive) {
                        $button.on('click', function() {
                            dataTable.page(page).draw('page');
                        });
                    }
                    
                    $pagination.append($button);
                }
            });
            
            // Next button
            var nextDisabled = info.page === info.pages - 1 ? 'disabled' : '';
            var $next = $('<button class="inline-flex items-center justify-center rounded-md border border-input bg-background h-9 px-3 text-sm font-medium shadow-sm transition-colors hover:bg-accent hover:text-accent-foreground ' + nextDisabled + '">' +
                '<span class="sr-only">Next</span>' +
                '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="m9 18 6-6-6-6"></path></svg>' +
                '</button>');
            
            if (!nextDisabled) {
                $next.on('click', function() {
                    dataTable.page('next').draw('page');
                });
            }
            
            $pagination.append($next);
        });
        
        // Trigger initial draw to set up pagination
        dataTable.draw();
    });
</script>
