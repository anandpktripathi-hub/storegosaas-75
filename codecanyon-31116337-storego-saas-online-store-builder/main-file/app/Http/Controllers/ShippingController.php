<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Shipping;
use App\Models\Store;
use App\Models\Plan;
use App\Imports\ShippingImport;
use App\Exports\ShippingExport;
use App\Models\Template;
use App\Models\Utility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;

class ShippingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if(\Auth::user() && \Auth::user()->can('Manage Shipping')){
            $plan = Plan::find(\Auth::user()->plan);
            if($plan->shipping_method == 'on'){
                $user = \Auth::user()->current_store;

                $shippings = Shipping::where('store_id', $user)->where('created_by', \Auth::user()->creatorId())->get();
                $locations = Location::where('store_id', $user)->where('created_by', \Auth::user()->creatorId())->get();
        
                $templateName = Template::where('module', 'shipping')->get();
                $currantLang = \Auth::user()->lang;

                $perPage = $request->get('per_page', 10);
                $currentPage = $request->get('page', 1);
                $offset = ($currentPage - 1) * $perPage;
                $search = $request->get('search_all');

                if ($request->ajax() && $search) {
                    $filtered = $shippings->filter(function ($shipping) use ($search) {
                        return str_contains(strtolower($shipping->name), strtolower($search)) ||
                            str_contains(strtolower($shipping->price), strtolower($search)) ||
                            str_contains(strtolower($shipping->locationName()), strtolower($search)) ||
                            str_contains(strtolower(Utility::dateFormat($shipping->created_at)), strtolower($search));
                    });

                    $columns = $this->getShippingColumns($locations, $plan, $templateName, $currantLang);
                    return view('components.table', [
                        'data' => $filtered,
                        'columns' => $columns,
                        'pagination' => null,
                    ])->render();
                }

                $shippings = new \Illuminate\Pagination\LengthAwarePaginator(
                    $shippings->slice($offset, $perPage),
                    $shippings->count(),
                    $perPage,
                    $currentPage,
                    ['path' => $request->url(), 'query' => $request->query()]
                );
                $columns = $this->getShippingColumns($locations, $plan, $templateName, $currantLang);

                // if ($request->ajax() && $search) {
                //     $filtered2 = $locations->filter(function ($location) use ($search) {
                //         return str_contains(strtolower($location->name), strtolower($search)) ||
                //             str_contains(strtolower(Utility::dateFormat($location->created_at)), strtolower($search));
                //     });

                //     $columns2 = $this->getLocationColumns();
                //     return view('components.table', [
                //         'data' => $filtered2,
                //         'columns' => $columns2,
                //         'pagination' => null,
                //     ])->render();
                // }
                // $locations = new \Illuminate\Pagination\LengthAwarePaginator(
                //     $locations->slice($offset, $perPage),
                //     $locations->count(),
                //     $perPage,
                //     $currentPage,
                //     ['path' => $request->url(), 'query' => $request->query()]
                // );
                // $columns2 = $this->getLocationColumns();
                
                return view('shipping.index', compact('shippings', 'locations', 'columns', 'plan', 'templateName', 'currantLang'));
            }else{
                return redirect()->back()->with('error', __('Permission denied.'));
            }
        }else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    private function getShippingColumns($locations, $plan, $templateName, $currantLang): array
    {
        return [
            'name' => [
                'label' => __('Name'),
                'render' => fn($shipping) => $shipping->name,
            ],
            'price' => [
                'label' => __('Price'),
                'render' => fn($shipping) => Utility::priceFormat($shipping->price),
            ],
            'location' => [
                'label' => __('Location'),
                'render' => fn($shipping) => $shipping->locationName(),
            ],
            'created_at' => [
                'label' => __('Created At'),
                'render' => fn($shipping) => Utility::dateFormat($shipping->created_at),
            ],
            'action' => [
                'label' => __('Action'),
                'render' => function ($shipping) use ($locations, $plan, $templateName, $currantLang) {
                    return view('shipping.action', compact('shipping', 'locations', 'plan', 'templateName', 'currantLang'))->render();
                },
            ],
        ];
    }

    // private function getLocationColumns(): array
    // {
    //     return [
    //         'name' => [
    //             'label' => __('Name'),
    //             'render' => fn($location) => $location->name,
    //         ],
    //         'created_at' => [
    //             'label' => __('Created At'),
    //             'render' => fn($location) => Utility::dateFormat($location->created_at),
    //         ],
    //         'action' => [
    //             'label' => __('Action'),
    //             'render' => function ($location) {
    //                 return view('location.action', compact('location'))->render();
    //             },
    //         ],
    //     ];
    // }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if(\Auth::user()->can('Create Shipping')){
            $user      = \Auth::user()->current_store;
            $locations = Location::where('store_id', $user)->get()->pluck('name', 'id');

            return view('shipping.create', compact('locations'));
        }else{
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
        if(\Auth::user()->can('Create Shipping')){
            $validator = Validator::make($request->all(), [
                'name' => 'required|max:40',
                'price' => 'required|numeric',
            ]);
            
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->back()->with('error', $messages->first());
            }

            $shipping              = new Shipping();
            $shipping->name        = $request->name;
            $shipping->price       = $request->price;
            $shipping->location_id = implode(',', $request->location);
            $shipping->store_id    = \Auth::user()->current_store;
            $shipping->created_by  = \Auth::user()->creatorId();
            $shipping->save();

            return redirect()->back()->with('success', __('Shipping added!'));
        }
        else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Shipping $shipping
     *
     * @return \Illuminate\Http\Response
     */
    public function show(Shipping $shipping)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Shipping $shipping
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(Shipping $shipping)
    {
        if(\Auth::user()->can('Edit Shipping')){
            $store_id = Auth::user()->current_store;

            $locations = Location::where('store_id', $store_id)->where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
            
            return view('shipping.edit', compact('shipping', 'locations'));
        }
        else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Shipping $shipping
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Shipping $shipping)
    {
        if(\Auth::user()->can('Edit Shipping')){
            $validator = Validator::make($request->all(), [
                'name' => 'required|max:40',
                'price' => 'required|numeric',
            ]);
            
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->back()->with('error', $messages->first());
            }

            $shipping->name        = $request->name;
            $shipping->price       = $request->price;
            $shipping->location_id = implode(',', $request->location);
            $shipping->created_by  = \Auth::user()->creatorId();
            $shipping->save();

            return redirect()->back()->with('success', __('Shipping Updated!'));
        }
        else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Shipping $shipping
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy(Shipping $shipping)
    {
        if(\Auth::user()->can('Delete Shipping')){
            $shipping->delete();

            return redirect()->back()->with('success', __('Shipping Deleted!'));
        }
        else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

     public function fileExport()
    {

        $name = 'Shipping_' . date('Y-m-d i:h:s');
        $data = Excel::download(new ShippingExport(), $name . '.xlsx');


        return $data;
    }

     public function fileImportExport()
    {
        if(\Auth::user()->can('Create Shipping')){
            return view('shipping.import');
        }
        else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

     public function fileImport(Request $request)
    {
        if(\Auth::user()->can('Create Shipping')){
            $rules = [
                'file' => 'required|mimes:csv,txt,xlsx',
            ];
            $user     = \Auth::user();
            $store_id = Store::where('id', $user->current_store)->first();


            $validator = \Validator::make($request->all(), $rules);

            if($validator->fails())
            {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            $shippings = (new ShippingImport())->toArray(request()->file('file'))[0];

            $totalshipping = count($shippings) - 1;

            $locationArray    = [];
            $shippingArray    = [];
            for($i = 1; $i <= count($shippings) - 1; $i++)
            {
                $shipping = $shippings[$i];
                $locationbyname = Location::where('name', $shipping[0])->where('store_id',$store_id->id)->first();
                $shippingbyname=Shipping::where('name',$shipping[1])->where('store_id',$store_id->id)->first();

                if(!empty($locationbyname))
                {
                    $locationData = $locationbyname;
                } else{
                    $locationData = new Location();
                }
                if(!empty($shippingbyname))
                {
                    $shippingData = $shippingbyname;
                } else{
                    $shippingData = new Shipping();
                }

                $locationData->name         = $shipping[0];
                $locationData->store_id     = $store_id->id;
                $locationData->created_by    = \Auth::user()->creatorId();

                $shippingData->name         = $shipping[1];
                $shippingData->price          = $shipping[2];
                $shippingData->store_id = $store_id->id;
                $shippingData->created_by        = \Auth::user()->creatorId();

                if(empty($locationData->name))
                {
                    $locationArray[] = [
                        'name'       => $locationData->name,
                    ];
                } else{
                    $locationData->save();
                }
                if(empty($shippingData->name) ||
                    (!is_numeric($shippingData->price) || $shippingData->price < 0))
                {
                    $shippingArray[] = [
                        'name'       => $shippingData->name,
                        'price'      => $shippingData->price,
                    ];
                } else{
                    $shippingData->save();
                }
            }

            $locationRecord = [];
            $shippingRecord = [];
            if(empty($locationArray)&& empty($shippingArray))
            {
                $data['status'] = 'success';
                $data['msg']    = __('Record successfully imported');
            }
            else
            {
                $data['status'] = 'error';
                $data['msg']    = count($locationArray) . ' ' . __('Record imported fail out of' . ' ' . $totalshipping . ' ' . 'record').' and '.count($shippingArray) . ' ' . __('Record imported fail out of' . ' ' . $totalshipping . ' ' . 'record');


                foreach($locationArray as $locationData)
                {

                    $locationRecord[] = implode(',', $locationData);

                }

                foreach($shippingArray as $shippingData)
                {

                    $shippingRecord[] = implode(',', $shippingData);

                }

                \Session::put('locationArray', $locationRecord);
                \Session::put('shippingArray', $shippingRecord);
            }

            return redirect()->back()->with($data['status'], $data['msg']);
        }
        else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
}
