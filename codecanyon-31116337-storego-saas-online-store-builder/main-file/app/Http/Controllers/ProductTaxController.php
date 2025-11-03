<?php

namespace App\Http\Controllers;

use App\Models\ProductTax;
use Illuminate\Http\Request;

class ProductTaxController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if(\Auth::user() && \Auth::user()->can('Manage Product Tax')){
            $user         = \Auth::user()->current_store;
            $product_taxs = ProductTax::where('store_id', $user)->where('created_by', \Auth::user()->creatorId())->get();
    
            $perPage = $request->get('per_page', 10);
            $currentPage = $request->get('page', 1);
            $offset = ($currentPage - 1) * $perPage;
            $search = $request->get('search_all');

            if ($request->ajax() && $search) {
                $filtered = $product_taxs->filter(function ($product_tax) use ($search) {
                    return str_contains(strtolower($product_tax->name), strtolower($search)) ||
                        str_contains(strtolower($product_tax->rate), strtolower($search));
                });

                $columns = $this->getProductTaxColumns();
                return view('components.table', [
                    'data' => $filtered,
                    'columns' => $columns,
                    'pagination' => null,
                ])->render();
            }

            $product_taxs = new \Illuminate\Pagination\LengthAwarePaginator(
                $product_taxs->slice($offset, $perPage),
                $product_taxs->count(),
                $perPage,
                $currentPage,
                ['path' => $request->url(), 'query' => $request->query()]
            );
            $columns = $this->getProductTaxColumns();

            return view('producttax.index', compact('product_taxs', 'columns'));
        }
        else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }
        
    }

    private function getProductTaxColumns(): array
    {
        return [
            'name' => [
                'label' => __('Tax Name'),
                'render' => fn($product_tax) => $product_tax->name,
            ],
            'rate' => [
                'label' => __('Rate %'),
                'render' => fn($product_tax) => $product_tax->rate,
            ],
            'action' => [
                'label' => __('Action'),
                'render' => function ($product_tax) {
                    return view('producttax.action', compact('product_tax'))->render();
                },
            ],
        ];
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if(\Auth::user()->can('Create Product Tax')){
            return view('producttax.create');
        }
        else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if(\Auth::user()->can('Create Product Tax')){
            $validator = \Validator::make(
                $request->all(), [
                                'tax_name' => 'required|max:120',

                            ]
            );
            if($validator->fails())
            {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }
            $name                     = $request['tax_name'];
            $producttax               = new ProductTax();
            $producttax->name         = $name;
            $producttax->rate         = $request['rate'];
            $producttax['store_id']   = \Auth::user()->current_store;
            $producttax['created_by'] = \Auth::user()->creatorId();
            $producttax->save();

            return redirect()->back()->with('success', __('Product Tax added!'));
        }
        else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    /**
     * Display the specified resource.
     *
     * @param \App\ProductTax $productTax
     *
     * @return \Illuminate\Http\Response
     */
    public function show(ProductTax $productTax)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\ProductTax $productTax
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(ProductTax $productTax)
    {
        if(\Auth::user()->can('Edit Product Tax')){
            return view('producttax.edit', compact('productTax'));
        }
        else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\ProductTax $productTax
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ProductTax $productTax)
    {
        if(\Auth::user()->can('Edit Product Tax')){
            $validator = \Validator::make(
                $request->all(), [
                                'name' => 'required|max:120',
                            ]
            );
            if($validator->fails())
            {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }
            $productTax['name']       = $request->name;
            $productTax['rate']       = $request->rate;
            $producttax['created_by'] = \Auth::user()->creatorId();
            $productTax->update();

            return redirect()->back()->with(
                'success', __('Product Tax updated!')
            );
        }
        else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\ProductTax $productTax
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy(ProductTax $productTax)
    {
        if(\Auth::user()->can('Delete Product Tax')){
            $productTax->delete();

            return redirect()->back()->with(
                'success', __('Product Tax Deleted!')
            );
        }
        else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
}
