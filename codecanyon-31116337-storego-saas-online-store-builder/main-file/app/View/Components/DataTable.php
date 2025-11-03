<?php

namespace App\View\Components;

use Illuminate\View\Component;

class DataTable extends Component
{
    /**
     * The DataTable instance.
     *
     * @var mixed
     */
    public $dataTable;

    /**
     * Create a new component instance.
     *
     * @param mixed $dataTable
     * @return void
     */
    public function __construct($dataTable)
    {
        $this->dataTable = $dataTable;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.datatable');
    }
}