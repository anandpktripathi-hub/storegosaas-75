<?php

namespace App\DataTables;

use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\Html\Column;

class ProductDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param mixed $query Results from query() method.
     * @return \Yajra\DataTables\DataTableAbstract
     */
    public function dataTable($query)
    {
        $rawColumns = ['status', 'action'];
        
        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('status', function ($row) {
                return $this->getStatusBadge($row['status']);
            })
            ->addColumn('action', function ($row) {
                return view('components.table-actions', ['id' => $row['id']])->render();
            })
            ->rawColumns($rawColumns);
    }

    /**
     * Get the query source of dataTable.
     *
     * @param Request $request
     * @return \Illuminate\Support\Collection
     */
    public function query(Request $request)
    {
        return collect($this->generateDummyData());
    }

    /**
     * Optional method if you want to use the html builder.
     *
     * @return HtmlBuilder
     */
    public function html(): HtmlBuilder
    {
        $builder = $this->builder()
            ->columns($this->getColumns())
            ->ajax([
                'data' => 'function(d) {
                    var name = $("input[name=name]").val();
                    d.name = name

                    var role = $("select[name=role]").val();
                    d.role = role
                }',
            ]);
            
        return $this->configureDataTable($builder, 'users-table', [0, 1, 3]);
    }
    
    use \App\Traits\DataTableTrait;

    /**
     * Get the dataTable columns definition.
     *
     * @return array
     */
    public function getColumns(): array
    {
        $column =  [
            Column::make('id')->searchable(false)->visible(false)->exportable(false)->printable(false),
            Column::make('No')->title(__('No'))->data('DT_RowIndex')->name('DT_RowIndex')->searchable(false)->orderable(false),
            Column::make('name')->title(__('Name')),
            Column::make('email')->title(__('Email')),
            Column::make('status')->title(__('Status')),
            Column::make('role')->title(__('Role')),
            Column::make('created_at')->title(__('Created At')),
        ];
        $action = [
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(60)
        ];
        $column = array_merge($column, $action);
        return $column;
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename(): string
    {
        return 'Table_' . date('YmdHis');
    }

    /**
     * Generate status badge HTML.
     *
     * @param string $status
     * @return string
     */
    protected function getStatusBadge(string $status): string
    {
        $classes = [
            'active' => 'bg-green-500/10 text-green-500 hover:bg-green-500/80 hover:text-green-foreground',
            'pending' => 'bg-yellow-500/10 text-yellow-500 hover:bg-yellow-500/80 hover:text-yellow-foreground',
            'completed' => 'bg-blue-500/10 text-blue-500 hover:bg-blue-500/80 hover:text-blue-foreground',
            'cancelled' => 'bg-red-500/10 text-red-500 hover:bg-red-500/80 hover:text-red-foreground',
        ];
        
        $statusClass = $classes[$status] ?? $classes['cancelled'];
        $label = ucfirst($status);
        
        return '<span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent ' . $statusClass . '">' . $label . '</span>';
    }

    /**
     * Generate dummy data for the table.
     *
     * @return array
     */
    protected function generateDummyData(): array
    {
        $statuses = ['active', 'pending', 'completed', 'cancelled'];
        $data = [];
        
        for ($i = 1; $i <= 100; $i++) {
            $data[] = [
                'id' => $i,
                'name' => 'User ' . $i,
                'email' => 'user' . $i . '@example.com',
                'status' => $statuses[array_rand($statuses)],
                'role' => rand(0, 1) ? 'Admin' : 'User',
                'created_at' => now()->subDays(rand(1, 30))->format('Y-m-d H:i:s'),
            ];
        }
        
        return $data;
    }
}