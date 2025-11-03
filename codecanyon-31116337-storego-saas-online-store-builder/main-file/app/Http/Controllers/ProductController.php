<?php

namespace App\Http\Controllers;

use App\Exports\ProductExport;
use App\Imports\ProductImport;
use App\Models\Plan;
use App\Models\Product;
use App\Models\ProductCategorie;
use App\Models\ProductTax;
use App\Models\ProductVariantOption;
use App\Models\Product_images;
use App\Models\Ratting;
use App\Models\Expresscheckout;
use App\Models\Store;
use App\Models\Template;
use App\Models\User;
use App\Models\Utility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class ProductController extends Controller
{
    public function __construct()
    {
        // if (Auth::check()) {
        //     $userlang = \Auth::user()->lang;
        //     \App::setLocale($userlang);
        // }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if(\Auth::user()->can('Manage Products')){
            $user = \Auth::user();
            $store_id = Store::where('id', $user->current_store)->first();
            $products = Product::where('store_id', $store_id->id)->where('created_by', \Auth::user()->creatorId())->orderBy('id', 'DESC')->get();
            $productcategorie = ProductCategorie::where('store_id', $store_id->id)->where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');

            $perPage = $request->get('per_page', 10);
            $currentPage = $request->get('page', 1);
            $offset = ($currentPage - 1) * $perPage;
            $search = $request->get('search_all');

            if ($request->ajax() && $search) {
                $filtered = $products->filter(function ($product) use ($search) {
                    if ($product->enable_product_variant == 'on') {
                        $label   = __('In Variant');
                    } else {
                        $label   = $product->quantity == 0 ? __('Out of stock') : __('In stock');
                    }
                    return str_contains(strtolower($product->name), strtolower($search)) ||
                        str_contains(strtolower(Utility::priceFormat($product->price)), strtolower($search)) ||
                        str_contains(strtolower(!empty($product->product_category()) ? $product->product_category() : '-'), strtolower($search)) ||
                        str_contains(strtolower($product->quantity), strtolower($search)) ||
                        str_contains(strtolower($label), strtolower($search)) ||
                        str_contains(strtolower(Utility::dateFormat($product->created_at)), strtolower($search));
                });

                $columns = $this->getProductColumns();
                return view('components.table', [
                    'data' => $filtered,
                    'columns' => $columns,
                    'pagination' => null,
                ])->render();
            }

            $products = new \Illuminate\Pagination\LengthAwarePaginator(
                $products->slice($offset, $perPage),
                $products->count(),
                $perPage,
                $currentPage,
                ['path' => $request->url(), 'query' => $request->query()]
            );
            $columns = $this->getProductColumns();

            return view('product.index', compact('products', 'productcategorie', 'columns'));
        }
        else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }

    }

    private function getProductColumns(): array
    {
        return [
            'image' => [
                'label' => __('Product'),
                'render' => function ($product) {
                    $product_image = Utility::get_file('uploads/is_cover_image/');
                    $avatarUrl = $product->is_cover ? $product_image . $product->is_cover : null;
                    return view('product.avatar', [
                        'product' => $product,
                        'avatarUrl' => $avatarUrl,
                    ])->render();
                },
            ],
            'category' => [
                'label' => __('Category'),
                'render' => fn($product) => !empty($product->product_category()) ? $product->product_category() : '-',
            ],
            'price' => [
                'label' => __('Price'),
                'render' => function ($product) {
                    if ($product->enable_product_variant == 'on'){
                        return  __('In Variant');
                    }else{
                        return  Utility::priceFormat($product->price);
                    }
                },
            ],
            'quantity' => [
                'label' => __('Quantity'),
                'render' => function ($product) {
                    if ($product->enable_product_variant == 'on'){
                        return  __('In Variant');
                    }else{
                        return  $product->quantity ?? 0;
                    }
                },
            ],
            'stock' => [
                'label' => __('Stock'),
                'render' => function ($product) {
                    if ($product->enable_product_variant == 'on'){
                        $variant = 'secondary';
                        $label   = __('In Variant');
                    }else{
                        $variant = $product->quantity == 0 ? 'destructive' : 'default';
                        $label   = $product->quantity == 0 ? __('Out of stock') : __('In stock');
                    }

                    return \Illuminate\Support\Facades\Blade::render('<x-badge :variant="$variant" class="py-1">{{ $label }}</x-badge>', [
                        'variant' => $variant,
                        'label' => $label,
                    ]);
                },
            ],
            'created_at' => [
                'label' => __('Created At'),
                'render' => fn($product) => Utility::dateFormat($product->created_at),
            ],
            'action' => [
                'label' => __('Action'),
                'render' => function ($product) {
                    return view('product.action', compact('product'))->render();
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
        if(\Auth::user() && \Auth::user()->can('Create Products')){
            $user = \Auth::user();
            $store_id = Store::where('id', $user->current_store)->first();
            $product_categorie = ProductCategorie::where('store_id', $store_id->id)->where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
            $product_tax = ProductTax::where('store_id', $store_id->id)->where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');

            $plan = Plan::find(\Auth::user()->plan);
            $templateName = Template::where('module', 'products')->get();
            $currantLang = \Auth::user()->lang;

            return view('product.create', compact('product_categorie', 'product_tax', 'plan', 'templateName', 'currantLang'));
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
        if(\Auth::user()->can('Create Products')){
            $user = \Auth::user();
            $store_id = Store::where('id', $user->current_store)->first();

            $validator = \Validator::make(
                $request->all(),
                [
                    'name' => 'required|max:120',
                ]
            );

            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->back()->with('error', $messages->first());
            }
            if ($request->enable_product_variant != 'on') {
                $validator = \Validator::make(
                    $request->all(),
                    [
                        'price' => 'required',
                        'quantity' => 'required',
                        'name' => 'required',
                        'sku' => 'required',
                        'last_price' => 'required',
                    ]
                );
            }
            if ($request->enable_product_variant == 'on') {
                if (!empty($request->variant_combinations)) {
                    foreach ($request->variant_combinations as $k => $items) {
                        foreach ($items as $item_k => $item) {
                            if (empty($item) && $item < 0) {
                                return redirect()->back()->with('error', __('Please Fill The Form'));
                            }
                        }
                    }
                } else {
                    return redirect()->back()->with('error', __('Please Add Variants'));
                }
            }


            $file_name = [];
            if (!empty($request->product_images) && count($request->product_images) > 0) {
                foreach ($request->product_images as $key => $file) {
                    $image_size = $file->getSize();
                    $result = Utility::updateStorageLimit(\Auth::user()->creatorId(), $image_size);
                    if($result==1){
                        $filenameWithExt = $file->getClientOriginalName();
                        $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                        $extension = $file->getClientOriginalExtension();
                        $fileNameToStore = $filename . '_' . time() . rand(1,100) .'.' . $extension;
                        $settings = Utility::getStorageSetting();

                        $dir = 'uploads/product_image/';
                        $path = Utility::keyWiseUpload_file($request, 'product_images', $fileNameToStore, $dir, $key, []);
                        if ($path['flag'] == 1) {
                            $url = $path['url'];
                            $file_name[] = $fileNameToStore;
                        }
                    }
                }
            }
            if (!empty($request->is_cover_image)) {
                $image_size = $request->file('is_cover_image')->getSize();
                $result = Utility::updateStorageLimit(\Auth::user()->creatorId(), $image_size);
                if($result==1){
                    $filenameWithExt = $request->file('is_cover_image')->getClientOriginalName();
                    $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                    $extension = $request->file('is_cover_image')->getClientOriginalExtension();
                    $fileNameToStores = $filename . '_' . time() . '.' . $extension;
                    $settings = Utility::getStorageSetting();
                    if ($settings['storage_setting'] == 'local') {
                        $dir = 'uploads/is_cover_image/';
                    } else {
                        $dir = 'uploads/is_cover_image/';
                    }
                    $path = Utility::upload_file($request, 'is_cover_image', $fileNameToStores, $dir, []);
                    if ($path['flag'] == 1) {
                        $url = $path['url'];
                    } else {
                        return redirect()->back()->with('error', $path['msg']);
                    }
                }
            }

            if (!empty($request->attachment)) {
                $image_size = $request->file('attachment')->getSize();
                $result = Utility::updateStorageLimit(\Auth::user()->creatorId(), $image_size);
                if($result==1){
                    $filenameWithExt = $request->file('attachment')->getClientOriginalName();
                    $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                    $extension = $request->file('attachment')->getClientOriginalExtension();
                    $fileAttachment = time() . '_' .$filename .  '.' . $extension;
                    $settings = Utility::getStorageSetting();
                    if ($settings['storage_setting'] == 'local') {
                        $dir = 'uploads/is_cover_image/';
                    } else {
                        $dir = 'uploads/is_cover_image/';
                    }
                    $path = Utility::upload_file($request, 'attachment', $fileAttachment, $dir, []);
                    if ($path['flag'] == 1) {
                        $url = $path['url'];
                    } else {
                        return redirect()->back()->with('error', $path['msg']);
                    }
                    // $dir = storage_path('uploads/is_cover_image/');
                    // if (!file_exists($dir)) {
                    //     mkdir($dir, 0777, true);
                    // }
                    // $path = $request->file('attachment')->storeAs('uploads/is_cover_image/', $fileAttachment);
                }
            }

            if (!empty($request->downloadable_prodcut)) {
                $image_size = $request->file('downloadable_prodcut')->getSize();
                $result = Utility::updateStorageLimit(\Auth::user()->creatorId(), $image_size);
                if($result==1){
                    $filenameWithExt = $request->file('downloadable_prodcut')->getClientOriginalName();
                    $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                    $extension = $request->file('downloadable_prodcut')->getClientOriginalExtension();
                    $filedownloadable1 = $filename . '_' . time() . '.' . $extension;
                    $settings = Utility::getStorageSetting();

                    if ($settings['storage_setting'] == 'local') {
                        $dir = 'uploads/downloadable_prodcut/';
                    } else {
                        $dir = 'uploads/downloadable_prodcut/';
                    }

                    $filedownloadable = str_replace(' ', '_', $filedownloadable1);
                    $path = Utility::upload_file($request, 'downloadable_prodcut', $filedownloadable, $dir, []);

                    if ($path['flag'] == 1) {
                        $url = $path['url'];
                    } else {
                        return redirect()->back()->with('error', $path['msg']);
                    }
                }
            }

            if (!empty($request->product_tax)) {
                if (count($request->product_tax) > 1 && in_array(0, $request->product_tax)) {
                    return redirect()->back()->with('error', __('Please select valid tax'));
                }
            }
            if (!empty($request->product_categorie)) {
                if (count($request->product_categorie) > 1 && in_array(0, $request->product_categorie)) {
                    return redirect()->back()->with('error', __('Please select valid Categories'));
                }
            }

            $user = \Auth::user();
            $creator = User::find($user->creatorId());
            // $total_product = $user->countProducts();
            $total_product = $user->countStoreProducts($user->current_store);
            $plan = Plan::find($creator->plan);

            if ($total_product < $plan->max_products || $plan->max_products == -1) {
                $product = new Product();
                $product['store_id'] = $store_id->id;
                $product['name'] = $request->name;
                if (!empty($request->product_categorie)) {
                    $product['product_categorie'] = implode(',', $request->product_categorie);
                } else {
                    $product['product_categorie'] = $request->product_categorie;
                }
                if (!empty($request->price)) {
                    $product['price'] = !empty($request->price) ? $request->price : '0';
                    $product['last_price'] = !empty($request->last_price) ? $request->last_price : '0';
                }
                if (!empty($request->quantity)) {
                    $product['quantity'] = !empty($request->quantity) ? $request->quantity : '0';
                }
                $product['SKU'] = $request->sku;
                if (!empty($request->product_tax)) {
                    $product['product_tax'] = implode(',', $request->product_tax);
                } else {
                    $product['product_tax'] = $request->product_tax;
                }

                $product['custom_field_1'] = $request->custom_field_1;
                $product['custom_value_1'] = $request->custom_value_1;
                $product['custom_field_2'] = $request->custom_field_2;
                $product['custom_value_2'] = $request->custom_value_2;
                $product['custom_field_3'] = $request->custom_field_3;
                $product['custom_value_3'] = $request->custom_value_3;
                $product['custom_field_4'] = $request->custom_field_4;
                $product['custom_value_4'] = $request->custom_value_4;
                $product['product_display'] = isset($request->product_display) ? $request->product_display : 'off';
                $product['enable_product_variant'] = isset($request->enable_product_variant) ? $request->enable_product_variant : 'off';
                $product['variants_json'] = $request->hiddenVariantOptions;
                $product['is_cover'] = !empty($fileNameToStores) ? $fileNameToStores : '';
                $product['attachment'] = !empty($fileAttachment) ? $fileAttachment : '';
                $product['downloadable_prodcut'] = !empty($filedownloadable) ? $filedownloadable : '';
                $product['description'] = $request->description;
                $product['specification'] = $request->specification;
                $product['detail'] = $request->detail;
                $product['is_active'] = '1';
                $product['created_by'] = \Auth::user()->creatorId();
                $product->save();

                if (!empty($file_name)) {
                    foreach ($file_name as $file) {
                        $objStore = Product_images::create(
                            [
                                'product_id' => $product->id,
                                'product_images' => $file,
                            ]
                        );
                    }
                }

                if ($request->enable_product_variant == 'on') {
                    $product->variants_json = json_decode($product->variants_json, true);

                    $variant_options = array_column($product->variants_json, 'variant_options');

                    $possibilities = Product::possibleVariants($variant_options);


                    foreach ($possibilities as $key => $possibility) {
                        if(isset($request->variant_combinations[$key]) && !empty($request->variant_combinations[$key]))
                        {
                            $VariantOption = new ProductVariantOption();
                            $VariantOption->name = $possibility;
                            $VariantOption->product_id = $product->id;
                            $VariantOption->price = $request->variant_combinations[$key]['price'];
                            $VariantOption->quantity = !empty($request->variant_combinations[$key]['quantity']) ? $request->variant_combinations[$key]['quantity'] : 0;
                            $VariantOption->created_by = \Auth::user()->creatorId();
                            $VariantOption->save();
                        }
                    }
                }
                if (!empty($product)) {

                    //webhook
                    $module = 'New Product';
                    $webhook =  Utility::webhook($module, $store_id->id);
                    if ($webhook) {
                        $parameter = json_encode($product);
                        // 1 parameter is  URL , 2 parameter is data , 3 parameter is method
                        $status = Utility::WebhookCall($webhook['url'], $parameter, $webhook['method']);
                        if ($status != true) {
                            $msgs  = __('Webhook call failed.');
                        }
                    }
                    
                    $successMessage = __('Product Successfully Created') . ((isset($msgs)) ? '<br> <span class="text-destructive">' . $msgs . '</span>' : '') .  ((isset($result) && $result!=1) ? '<br> <span class="text-destructive">' . $result . '</span>' : '');
                    return redirect()->route('product.index')->with('success', $successMessage);
                } else {
                    return redirect()->route('product.index')->with('error', __('Product Created Failed'));
                }
            } else {
                return redirect()->route('product.index')->with('error', __('Your product limit is over Please upgrade plan'));
            }
        }
        else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Product $product
     *
     * @return \Illuminate\Http\Response
     */
    public function show(Product $product)
    {
        if(\Auth::user()->can('Show Products')){
            $user = \Auth::user();
            $store = Store::where('id', $user->current_store)->first();

            if($user->current_store == $product->store_id){
                $product_image = Product_images::where('product_id', $product->id)->get();

                $product_tax = ProductTax::where('store_id', $store->id)->where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
                $product_ratings = Ratting::where('product_id', $product->id)->get();

                $ratting = Ratting::where('product_id', $product->id)->where('rating_view', 'on')->sum('ratting');
                $user_count = Ratting::where('product_id', $product->id)->where('rating_view', 'on')->count();
                if ($user_count > 0) {
                    $avg_rating = number_format($ratting / $user_count, 1);
                } else {
                    $avg_rating = number_format($ratting / 1, 1);
                }

                $expresscheckout = Expresscheckout::where('store_id',$store->id)->where('product_id',$product->id)->with('product')->get();

                $product_variant = [];
                $productVariantArrays = [];
                $product_variant_names = [];
                $variant_options = [];
                if ($product->enable_product_variant == 'on')
                {
                    $productVariants = ProductVariantOption::where('product_id', $product->id)->get();
                    if (!empty(json_decode($product->variants_json, true))) {
                        $product_variant = json_decode($product->variants_json);
                    }

                    if (!empty($product_variant)) {
                        $variant_options = array_column($product_variant, 'variant_name');
                        $product_variant_names = $variant_options;
                    }
                    foreach ($productVariants as $key => $productVariant) {
                        $productVariantArrays[$key]['product_variants'] = $productVariant->toArray();
                    }
                }
                
                return view('product.view', compact('product', 'product_image', 'product_tax', 'product_ratings', 'store', 'avg_rating', 'user_count', 'product_variant', 'product_variant_names', 'productVariantArrays', 'variant_options', 'expresscheckout'));
            }else{
                return redirect()->back()->with('error', __('Permission denied.'));
            }
        }
        else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Product $product
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(Product $product)
    {
        if(\Auth::user()->can('Edit Products')){
            $user = \Auth::user();
            $store_id = Store::where('id', $user->current_store)->first();

            if($user->current_store == $product->store_id){
                $product_categorie = ProductCategorie::where('store_id', $store_id->id)->where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');
                $product_image = Product_images::where('product_id', $product->id)->get();
                $product_tax = ProductTax::where('store_id', $store_id->id)->where('created_by', \Auth::user()->creatorId())->get()->pluck('name', 'id');

                $productVariantArrays = [];
                $product_variant_names = [];
                $variant_options = [];
                // if ($product->enable_product_variant == 'on') {
                    $productVariants = ProductVariantOption::where('product_id', $product->id)->get();

                    if (!empty(json_decode($product->variants_json, true))) {

                        $variant_options = array_column(json_decode($product->variants_json), 'variant_name');
                        $product_variant_names = $variant_options;
                    }

                    foreach ($productVariants as $key => $productVariant) {
                        $productVariantArrays[$key]['product_variants'] = $productVariant->toArray();
                    }
                // }

                $plan = Plan::find(\Auth::user()->plan);
                $templateName = Template::where('module', 'products')->get();
                $currantLang = \Auth::user()->lang;
                
                return view('product.edit', compact('product', 'product_categorie', 'product_image', 'product_tax', 'productVariantArrays', 'product_variant_names', 'variant_options', 'plan', 'templateName', 'currantLang'));
            }else{
                return redirect()->back()->with('error', __('Permission denied.'));
            }
        }
        else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Product $product
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $product)
    {
        //
    }

    public function productUpdate(Request $request, $product_id)
    {
        if(\Auth::user()->can('Edit Products')){
            $product = Product::find($product_id);

            $user = \Auth::user();
            $store_id = Store::where('id', $user->current_store)->first();

            $validator = \Validator::make(
                $request->all(),
                [
                    'name' => 'required|max:120',
                ]
            );
            if ($request->enable_product_variant != 'on') {
                $validator = \Validator::make(
                    $request->all(),
                    [
                        'price' => 'required',
                        'quantity' => 'required',
                    ]
                );
            }
            if ($request->enable_product_variant == 'on') {
                // Check if hiddenVariantOptions has variant types
                $variantData = json_decode($request->hiddenVariantOptions, true);
                if (!empty($variantData)) {
                    // Only validate if variant types exist
                    if (!empty($request->variant_combinations || $request->variants)) {
                        if (!empty($request->variant_combinations)) {
                            foreach ($request->variant_combinations as $k => $items) {
                                foreach ($items as $item_k => $item) {
                                    if (!isset($item)) {
                                        return redirect()->back()->with('error', __('Please Fill The Form'));
                                    }
                                }
                            }
                        } else {
                            foreach ($request->variants as $k => $items) {
                                foreach ($items as $item_k => $item) {
                                    if (!isset($item)) {
                                        return redirect()->back()->with('error', __('Please Fill The Form'));
                                    }
                                }
                            }
                        }
                    } else {
                        return redirect()->back()->with('error', __('Please Add Variants'));
                    }
                }
                // If no variant types exist (hiddenVariantOptions is empty), allow saving without variants
            }
            if ($validator->fails()) {
                $messages = $validator->getMessageBag();
                return redirect()->back()->with('error', $messages->first());
            }

            $file_name = [];

            if (!empty($request->product_images) && count($request->product_images) > 0) {

                foreach ($request->product_images as $key => $file) {

                    $image_size = $file->getSize();
                    $result = Utility::updateStorageLimit(\Auth::user()->creatorId(), $image_size);

                    if($result==1){
                        $filenameWithExt = $file->getClientOriginalName();
                        $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                        $extension = $file->getClientOriginalExtension();
                        $fileNameToStore = $filename . '_' . time() . '.' . $extension;
                        // $file_name[] = $fileNameToStore;
                        $settings = Utility::getStorageSetting();

                        $dir = 'uploads/product_image/';
                        $path = Utility::keyWiseUpload_file($request, 'product_images', $fileNameToStore, $dir, $key, []);

                        if ($path['flag'] == 1) {
                            $url = $path['url'];
                            $file_name[] = $fileNameToStore;
                        }
                    }
                    // $dir             = storage_path('uploads/product_image/');
                    // if(!file_exists($dir))
                    // {
                    //     mkdir($dir, 0777, true);
                    // }
                    // $path = $file->storeAs('uploads/product_image/', $fileNameToStore);
                }
            }

            if (!empty($request->attachment)) {
                // if (asset(Storage::exists('uploads/is_cover_image/' . $product->attachment))) {
                //     asset(Storage::delete('uploads/is_cover_image/' . $product->attachment));
                // }
                $fileName = $product->attachment !== 'default.jpg' ? $product->attachment : '' ;
                $filePath ='uploads/is_cover_image/'. $fileName;

                $image_size = $request->file('attachment')->getSize();
                $result = Utility::updateStorageLimit(\Auth::user()->creatorId(), $image_size);

                if($result==1){
                    Utility::changeStorageLimit(\Auth::user()->creatorId(),$filePath);
                    $filenameWithExt = $request->file('attachment')->getClientOriginalName();
                    $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                    $extension = $request->file('attachment')->getClientOriginalExtension();
                    $fileAttachment = $filename . '_' . time() . '.' . $extension;
                    $settings = Utility::getStorageSetting();

                    if ($settings['storage_setting'] == 'local') {
                        $dir = 'uploads/is_cover_image/';
                    } else {
                        $dir = 'uploads/is_cover_image/';
                    }
                    $path = Utility::upload_file($request, 'attachment', $fileAttachment, $dir, []);

                    if ($path['flag'] == 1) {
                        $url = $path['url'];
                    } else {
                        return redirect()->back()->with('error', $path['msg']);
                    }
                }

                // $dir             = storage_path('uploads/is_cover_image/');
                // if(!file_exists($dir))
                // {
                //     mkdir($dir, 0777, true);
                // }
                // $path = $request->file('attachment')->storeAs('uploads/is_cover_image/', $fileAttachment);
            }

            if (!empty($request->downloadable_prodcut)) {

                // if (asset(Storage::exists('uploads/is_cover_image/' . $product->downloadable_prodcut))) {
                //     asset(Storage::delete('uploads/is_cover_image/' . $product->downloadable_prodcut));
                // }

                $fileName = $product->downloadable_prodcut !== 'default.jpg' ? $product->downloadable_prodcut : '' ;
                $filePath ='uploads/downloadable_prodcut/'. $fileName;

                $image_size = $request->file('downloadable_prodcut')->getSize();
                $result = Utility::updateStorageLimit(\Auth::user()->creatorId(), $image_size);

                if($result==1){
                    Utility::changeStorageLimit(\Auth::user()->creatorId(),$filePath);
                    $filenameWithExt = $request->file('downloadable_prodcut')->getClientOriginalName();
                    $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                    $extension = $request->file('downloadable_prodcut')->getClientOriginalExtension();
                    $filedownloadable1 = $filename . '_' . time() . '.' . $extension;
                    $settings = Utility::getStorageSetting();

                    if ($settings['storage_setting'] == 'local') {
                        $dir = 'uploads/downloadable_prodcut/';
                    } else {
                        $dir = 'uploads/downloadable_prodcut/';
                    }

                    $filedownloadable = str_replace(' ', '_', $filedownloadable1);
                    $path = Utility::upload_file($request, 'downloadable_prodcut', $filedownloadable, $dir, []);

                    if ($path['flag'] == 1) {
                        $url = $path['url'];
                    } else {
                        return redirect()->back()->with('error', $path['msg']);
                    }
                }
                // $dir               = storage_path('uploads/downloadable_prodcut/');
                // if(!file_exists($dir))
                // {
                //     mkdir($dir, 0777, true);
                // }
                // $filedownloadable = str_replace(' ', '_', $filedownloadable1);

                // $path = $request->file('downloadable_prodcut')->storeAs('uploads/downloadable_prodcut/', $filedownloadable);
            }

            if (!empty($request->is_cover_image)) {
                // if (asset(Storage::exists('uploads/is_cover_image/' . $product->is_cover))) {
                //     asset(Storage::delete('uploads/is_cover_image/' . $product->is_cover));
                // }
                $fileName = $product->is_cover !== 'default.jpg' ? $product->is_cover : '' ;
                $filePath ='uploads/is_cover_image/'. $fileName;

                $image_size = $request->file('is_cover_image')->getSize();
                $result = Utility::updateStorageLimit(\Auth::user()->creatorId(), $image_size);

                if($result==1){
                    Utility::changeStorageLimit(\Auth::user()->creatorId(),$filePath);
                    $filenameWithExt = $request->file('is_cover_image')->getClientOriginalName();
                    $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
                    $extension = $request->file('is_cover_image')->getClientOriginalExtension();
                    $fileNameToStores = $filename . '_' . time() . '.' . $extension;
                    $settings = Utility::getStorageSetting();

                    if ($settings['storage_setting'] == 'local') {
                        $dir = 'uploads/is_cover_image/';
                    } else {
                        $dir = 'uploads/is_cover_image/';
                    }
                    $path = Utility::upload_file($request, 'is_cover_image', $fileNameToStores, $dir, []);

                    if ($path['flag'] == 1) {
                        $url = $path['url'];
                    } else {
                        return redirect()->back()->with('error', $path['msg']);
                    }
                }

                // $dir              = storage_path('uploads/is_cover_image/');
                // if(!file_exists($dir))
                // {
                //     mkdir($dir, 0777, true);
                // }
                // $path = $request->file('is_cover_image')->storeAs('uploads/is_cover_image/', $fileNameToStores);
            }

            if (!empty($request->product_tax)) {
                if (count($request->product_tax) > 1 && in_array(0, $request->product_tax)) {
                    return redirect()->back()->with('error', __('Please select valid tax'));
                }
            }

            if (!empty($request->product_categorie)) {
                if (count($request->product_categorie) > 1 && in_array(0, $request->product_categorie)) {
                    return redirect()->back()->with('error', __('Please select valid Categories'));
                }
            }

            $product['store_id'] = $store_id->id;
            $product['name'] = $request->name;
            if (!empty($request->product_categorie)) {
                $product['product_categorie'] = implode(',', $request->product_categorie);
            } else {
                $product['product_categorie'] = $request->product_categorie;
            }
            if (!empty($request->price)) {
                $product['price'] = !empty($request->price) ? $request->price : '0';
                $product['last_price'] = !empty($request->last_price) ? $request->last_price : '0';
            }
            if (!empty($request->quantity)) {
                $product['quantity'] = !empty($request->quantity) ? $request->quantity : '0';
            }
            $product['SKU'] = $request->sku;
            if (!empty($request->product_tax)) {
                $product['product_tax'] = implode(',', $request->product_tax);
            } else {
                $product['product_tax'] = $request->product_tax;
            }

            $product['custom_field_1'] = $request->custom_field_1;
            $product['custom_value_1'] = $request->custom_value_1;
            $product['custom_field_2'] = $request->custom_field_2;
            $product['custom_value_2'] = $request->custom_value_2;
            $product['custom_field_3'] = $request->custom_field_3;
            $product['custom_value_3'] = $request->custom_value_3;
            $product['custom_field_4'] = $request->custom_field_4;
            $product['custom_value_4'] = $request->custom_value_4;
            if(!empty($fileAttachment) ){

                $product['attachment'] =  $fileAttachment;
            }
            if(!empty($filedownloadable)){

                $product['downloadable_prodcut'] =  $filedownloadable;
            }
            $product['product_display'] = isset($request->product_display) ? $request->product_display : 'off';

            $product['variants_json'] = !empty($request->hiddenVariantOptions) ? $request->hiddenVariantOptions : $product->variants_json;

            if ($request->enable_product_variant == 'on') {
                $product['enable_product_variant'] = 'on';
            } else {
                $product['enable_product_variant'] = 'off';
            }

            if ($request->enable_product_variant == 'on' && $request->hiddenhidden == 'now_in_var') {
                $hiddnopt = !empty($request->hiddenVariantOptions) ? $request->hiddenVariantOptions : $product->variants_json;
                $variant_options = array_column(json_decode($hiddnopt, true), 'variant_options');

                $possibilities_possibilities = Product::possibleVariants($variant_options);

                foreach ($possibilities_possibilities as $key => $possibility) {
                    $VariantOption = new ProductVariantOption();
                    $VariantOption->name = $possibility;
                    $VariantOption->product_id = $product->id;
                    $VariantOption->price = $request->variant_combinations[$key]['price'];
                    $VariantOption->quantity = !empty($request->variant_combinations[$key]['quantity']) ? $request->variant_combinations[$key]['quantity'] : 0;
                    $VariantOption->created_by = Auth::user()->creatorId();
                    $VariantOption->save();
                }
            } else {
                if ($request->enable_product_variant == 'on') {

                    // Get actual variant names from form combinations
                    $actualVariantNames = [];
                    if (!empty($request->variant_combinations)) {
                        foreach ($request->variant_combinations as $combination) {
                            if (isset($combination['combinations'])) {
                                $variantName = collect($combination['combinations'])->pluck('value')->implode(' : ');
                                $actualVariantNames[] = $variantName;
                            }
                        }
                    }
                    
                    // Delete variants that are not in the actual form combinations
                    if (empty($actualVariantNames)) {
                        // Delete all variants if no combinations exist
                        ProductVariantOption::where('product_id', $product->id)->delete();
                    } else {
                        // Delete variants that are not in the actual combinations
                        ProductVariantOption::where('product_id', $product->id)
                            ->whereNotIn('name', $actualVariantNames)
                            ->delete();
                    }

                    if (!empty($request->variant_combinations) && count($request->variant_combinations) > 0) {
                        foreach ($request->variant_combinations as $key => $possibility) {

                            $possibilities = ProductVariantOption::find($key);

                            if (!empty($possibilities) && isset($possibility['variants'])) {
                                $possibilities->price = $possibility['price'];
                                $possibilities->quantity = $possibility['quantity'] ?? $possibility['qty'];

                                $possibilities->save();
                            } else {
                                // Generate variant name from combinations
                                $variantName = '';
                                if (isset($possibility['combinations'])) {
                                    $variantName = collect($possibility['combinations'])->pluck('value')->implode(' : ');
                                } else {
                                    // Fallback: generate name from other keys
                                    $nameParts = [];
                                    foreach ($possibility as $key => $value) {
                                        if (!in_array($key, ['price', 'quantity', 'qty'])) {
                                            $nameParts[] = $value;
                                        }
                                    }
                                    $variantName = implode(' : ', $nameParts);
                                }

                                // Check if variant already exists
                                $existingVariant = ProductVariantOption::where('product_id', $product->id)
                                    ->where('name', $variantName)
                                    ->first();

                                if ($existingVariant) {
                                    // Update existing variant
                                    $existingVariant->price = $possibility['price'];
                                    $existingVariant->quantity = $possibility['quantity'] ?? $possibility['qty'];
                                    $existingVariant->save();
                                } else {
                                    // Create new variant
                                    $VariantOptionNew = new ProductVariantOption();
                                    $VariantOptionNew->name = $variantName;
                                    $VariantOptionNew->product_id = $product->id;
                                    $VariantOptionNew->price = $possibility['price'];
                                    $VariantOptionNew->quantity = $possibility['quantity'] ?? $possibility['qty'];
                                    $VariantOptionNew->created_by = Auth::user()->creatorId();
                                    $VariantOptionNew->save();
                                }
                            }
                        }
                    } else if (!empty($request->variants) && count($request->variants) > 0) {


                        foreach ($request->variants as $key => $possibility) {

                            $possibilities = Product::possibleVariants($possibility['variants']);
                            $possibilities = ProductVariantOption::find($key);
                            $possibilities->price = $possibility['price'];
                            $possibilities->quantity = $possibility['quantity'] ?? $possibility['qty'];

                            $possibilities->save();
                        }
                    }
                } else {
                    $product['enable_product_variant'] = 'off';
                    // Delete all variants when variants are disabled
                    ProductVariantOption::where('product_id', $product->id)->delete();
                }
            }

            if (!empty($request->is_cover_image)) {
                $product['is_cover'] = $fileNameToStores;
            }

            $product['description'] = $request->description;
            $product['specification'] = $request->specification;
            $product['detail'] = $request->detail;
            $product['created_by'] = \Auth::user()->creatorId();
            foreach ($file_name as $file) {
                $objStore = Product_images::create(
                    [
                        'product_id' => $product->id,
                        'product_images' => $file,
                    ]
                );
            }

            $product->save();

            if ($product->enable_product_variant == 'on') {

                if (!empty($request->variants)) {
                    foreach ($request->variants as $key => $variant) {
                        $newVal = '';

                        foreach (array_values($variant['variants']) as $k => $v) {
                            if (!empty($newVal)) {
                                $newVal .= ' : ' . $v[0];
                            } else {
                                $newVal .= $v[0];
                            }
                        }
                        $VariantOption = ProductVariantOption::find($key);
                        $VariantOption->name = $newVal;
                        $VariantOption->price = $variant['price'];
                        $VariantOption->quantity = $variant['quantity'] ?? $variant['qty'];
                        $VariantOption->save();
                    }
                }
            }

            if (!empty($product)) {
                $successMessage = __('Product Successfully Updated') . ((isset($result) && $result!=1) ? '<br> <span class="text-destructive">' . $result . '</span>' : '');
                return redirect()->route('product.index')->with('success', $successMessage);
            } else {
                return redirect()->route('product.index')->with('error', __('Product Created Failed'));
            }
        }
        else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Product $product
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy(Product $product)
    {
        if(\Auth::user()->can('Delete Products')){
            Ratting::where('product_id', $product->id)->delete();
            $Product_images = Product_images::where('product_id', $product->id)->get();
            $pro_img = new ProductController();

            // $dir = storage_path('uploads/is_cover_image/');
            // if (!empty($product->is_cover)) {
            //     unlink($dir . $product->is_cover);
            // }
            if(isset($product->is_cover) && !empty($product->is_cover)){
                $fileName = $product->is_cover !== 'default.jpg' ? $product->is_cover : '' ;
                $filePath ='uploads/is_cover_image/'. $fileName;

                Utility::changeStorageLimit(\Auth::user()->creatorId(),$filePath);
            }
            if(isset($product->attachment) && !empty($product->attachment)){
                $fileName = $product->attachment !== 'default.jpg' ? $product->attachment : '' ;
                $filePath ='uploads/is_cover_image/'. $fileName;

                Utility::changeStorageLimit(\Auth::user()->creatorId(),$filePath);
            }
            if(isset($product->downloadable_prodcut) && !empty($product->downloadable_prodcut)){
                $fileName = $product->downloadable_prodcut !== 'default.jpg' ? $product->downloadable_prodcut : '' ;
                $filePath ='uploads/downloadable_prodcut/'. $fileName;
                Utility::changeStorageLimit(\Auth::user()->creatorId(),$filePath);
            }
            foreach ($Product_images as $pro) {
                if(isset($pro->product_images)){
                    $fileName = $pro->product_images !== 'default.jpg' ? $pro->product_images : '' ;
                    $filePath ='uploads/product_image/'. $fileName;

                    Utility::changeStorageLimit(\Auth::user()->creatorId(),$filePath);
                }
            }

            foreach ($Product_images as $pro) {
                $pro_img->fileDelete($pro->id);
            }
            ProductVariantOption::where('product_id', $product->id)->forceDelete();
            $product->delete();

            return redirect()->back()->with('success', __('Product successfully deleted.'));
        }
        else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function grid()
    {
        $user = \Auth::user();
        $store_id = Store::where('id', $user->current_store)->first();
        $products = Product::where('store_id', $store_id->id)->where('created_by', \Auth::user()->creatorId())->orderBy('id', 'DESC')->get();

        return view('product.grid', compact('products'));
    }

    public function fileDelete($id)
    {
        $product_img_id = Product_images::find($id);

        if (!empty($product_img_id->product_images)) {
            $fileName = $product_img_id->product_images !== 'default.jpg' ? $product_img_id->product_images : '' ;
            $filePath ='uploads/product_image/'. $fileName;

            Utility::changeStorageLimit(\Auth::user()->creatorId(),$filePath);
            Product_images::where('id', '=', $id)->delete();

            return redirect()->back()->with('success', __('Record deleted successfully.'));
            // return response()->json(
            //     [
            //         'success' => __('Record deleted successfully!'),
            //         'id' => $id,
            //     ]
            // );
        }

        return redirect()->back()->with('success', __('Record deleted successfully.'));
        // return response()->json(
        //     [
        //         'success' => __('Record deleted successfully!'),
        //         'id' => $id,
        //     ]
        // );
    }

    public function productVariantsCreate(Request $request)
    {
        if(\Auth::user()->can('Create Variants')){
            return view('product.variants.create')->render();
        }
        else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function productVariantsEdit(Request $request, $product_id)
    {
        if(\Auth::user()->can('Edit Variants')){
            $product = Product::getProductById($product_id);
            $productVariantOption = json_decode($product->variants_json, true);
            if (empty($productVariantOption)) {
                return view('product.variants.create')->render();
            } else {
                return view('product.variants.edit', compact('product', 'productVariantOption', 'product_id'))->render();
            }
        }
        else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function getProductVariantsPossibilities(Request $request, $product_id = 0)
    {
        $variant_edit = $request->variant_edit;
        if (!empty($variant_edit) && $variant_edit == 'edit') {
            $variant_option123 = json_decode($request->hiddenVariantOptions, true);
            foreach ($variant_option123 as $key => $value) {
                $new_key = array_search($value['variant_name'], array_column($request->variant_edt, 'variant_name'));
                if (!empty($request->variant_edt[$new_key]['variant_options'])) {
                    $new_val = explode('|', $request->variant_edt[$new_key]['variant_options']);
                    $variant_option123[$key]['variant_options'] = array_merge($variant_option123[$key]['variant_options'], $new_val);
                }
            }
            $request['hiddenVariantOptions'] = json_encode($variant_option123);
        }
        $variant_name = $request->variant_name;
        $variant_options = $request->variant_options;
        $hiddenVariantOptions = $request->hiddenVariantOptions;
        $hiddenVariantOptions = json_decode($hiddenVariantOptions, true);
        $variants = [
            [
                'variant_name' => $variant_name,
                'variant_options' => explode('|', $variant_options),
            ],
        ];
        if (empty($variant_edit) && $variant_edit != 'edit') {
            $hiddenVariantOptions = array_merge($hiddenVariantOptions, $variants);
        }
        $hiddenVariantOptions = array_map("unserialize", array_unique(array_map("serialize", $hiddenVariantOptions)));
        $optionArray = $variantArray = [];

        foreach ($hiddenVariantOptions as $variant) {
            $variantArray[] = $variant['variant_name'];
            $optionArray[] = $variant['variant_options'];
        }
        $deleted_variants = ProductVariantOption::onlyTrashed()->where('product_id', $product_id)->get();
        $possibilities = Product::possibleVariants($optionArray);
        foreach ($deleted_variants as $key => $dv) {
            $deleted_variant = $dv->name;
            if (in_array($deleted_variant, $possibilities)) {
                $indexKay = array_search($deleted_variant, $possibilities, true);
                unset($possibilities[$indexKay]);
            }
        }

        $variantArray = array_unique($variantArray);
        if (!empty($variant_edit) && $variant_edit == 'edit') {
            $varitantHTML = view('product.variants.edit_list', compact('possibilities', 'variantArray', 'product_id'))->render();
        } else {
            $varitantHTML = view('product.variants.list', compact('possibilities', 'variantArray'))->render();
        }

        $result = [
            'status' => false,
            'hiddenVariantOptions' => json_encode($hiddenVariantOptions),
            'varitantHTML' => $varitantHTML,
        ];

        return response()->json($result);
    }

    public function getProductsVariantQuantity(Request $request)
    {

        $status = false;
        $quantity = $variant_id = 0;
        $quantityHTML = '<strong>' . __('Please select variants to get available quantity.') . '</strong>';
        $priceHTML = '';
        $product = Product::find($request->product_id);
        $price = \App\Models\Utility::priceFormat(0);
        //dd($request->variants);
        $status = false;

        if ($product && $request->variants != '') {
            $variant = ProductVariantOption::where('product_id', $product['id'])->where('name', $request->variants)->first();

            if ($variant) {
                $status = true;
                $quantity = $variant->quantity - (isset($cart[$variant->id]['quantity']) ? $cart[$variant->id]['quantity'] : 0);
                $price = \App\Models\Utility::priceFormat($variant->price);
                $variant_id = $variant->id;
            }
        }

        return response()->json(
            [
                'status' => $status,
                'price' => $price,
                'quantity' => $quantity,
                'variant_id' => $variant_id
            ]
        );

    }

    public function VariantDelete(Request $request, $id, $product_id)
    {
        if(\Auth::user()->can('Delete Variants')){
            $product = Product::find($product_id);
            if (!empty($product->variants_json) && ProductVariantOption::find($id)->exists()) {
                $var_json = json_decode($product->variants_json, true);

                $i = 0;
                foreach ($var_json[0] as $key => $value) {
                    $var_ops = explode(' : ', ProductVariantOption::find($id)->name);
                    $count = ProductVariantOption::where('product_id', $product->id)->where('name', 'LIKE', '%' . $var_ops[0] . '%')->count();
                    if ($count == 1 && $i == 0) {
                        $unsetIndex = array_search($var_ops[0], $var_json[0]['variant_options'], true);
                        unset($var_json[0]['variant_options'][$unsetIndex]);
                    }
                    $i++;
                }
                $variants = ProductVariantOption::where('product_id',$product->id)->count();
                if($variants == 1){
                    $product->variants_json = '{}';
                    $product->update();
                }else{
                    $product->variants_json = json_encode($var_json);
                    $product->update();
                }

            }
            ProductVariantOption::where('id',$id)->forceDelete();
            return redirect()->back()->with('success', __('Variant successfully deleted.'));
        }
        else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }

    public function fileExport()
    {
        $name = 'product_' . date('Y-m-d i:h:s');
        $data = Excel::download(new ProductExport(), $name . '.xlsx');

        return $data;
    }

    public function fileImportExport()
    {
        if(\Auth::user()->can('Create Products')){
            return view('product.import');
        }
        else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }

    }

    public function fileImport(Request $request)
    {
        if(\Auth::user()->can('Create Products')){
            $rules = [
                'file' => 'required|mimes:csv,txt,xlsx',
            ];
            $user = \Auth::user();
            $store_id = Store::where('id', $user->current_store)->first();

            $validator = \Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                $messages = $validator->getMessageBag();

                return redirect()->back()->with('error', $messages->first());
            }

            $products = (new ProductImport())->toArray(request()->file('file'))[0];

            $totalproduct = count($products) - 1;

            $errorArray = [];
            for ($i = 1; $i <= count($products) - 1; $i++) {
                $product = $products[$i];
                $productBySku = Product::where('SKU', $product[2])->where('store_id',$store_id->id)->first();

                if (!empty($productByname)) {
                    $productData = $productBySku;
                } else {
                    $productData = new Product();
                }

                $productData->name = $product[0];
                $productData->description = $product[1];
                $productData->SKU = $product[2];
                $productData->price = $product[3];
                $productData->quantity = $product[4];
                $productData->product_display = 'on';
                $productData->is_active = 1;
                $productData->store_id = $store_id->id;
                $productData->created_by = \Auth::user()->creatorId();

                if (empty($productData->name) ||
                    empty($productData->price) ||
                    empty($productData->quantity))
                {
                    $errorArray[] = [
                        'name'       => $productData->name,
                        'price'      => $productData->price,
                        'quantity'   => $productData->quantity,
                    ];
                } else {
                    $productData->save();
                }
            }

            $errorRecord = [];
            if (empty($errorArray)) {
                $data['status'] = 'success';
                $data['msg'] = __('Record successfully imported');
            } else {
                $data['status'] = 'error';
                $data['msg'] = count($errorArray) . ' ' . __('Record imported fail out of' . ' ' . $totalproduct . ' ' . 'record');

                foreach ($errorArray as $errorData) {

                    $errorRecord[] = implode(',', $errorData);
                }

                \Session::put('errorArray', $errorRecord);
            }
            return redirect()->back()->with($data['status'], $data['msg']);
        }
        else{
            return redirect()->back()->with('error', __('Permission denied.'));
        }
    }
    public function searchProducts(Request $request)
    {
        $lastsegment = $request->session_key;
        if ($request->ajax() && isset($lastsegment) && !empty($lastsegment)) {
            $output = "";
            if ($request->cat_id !== '' && $request->search == '') {
                if($request->cat_id == '0'){//->where('enable_product_variant','off')
                    $products = Product::where('store_id',$request->store_id)->where('created_by', \Auth::user()->creatorId())->get();

                }else{

                    $products = Product::where('product_categorie', $request->cat_id)->where('store_id',$request->store_id)->where('created_by', \Auth::user()->creatorId())->get();
                }

            } else {
                if($request->cat_id == '0'){
                    $products = Product::where('name', 'LIKE', "%{$request->search}%")->where('store_id',$request->store_id)->where('created_by', \Auth::user()->creatorId())->get();

                }else{
                    $products = Product::where('name', 'LIKE', "%{$request->search}%")->where('store_id',$request->store_id)->Where('product_categorie', $request->cat_id)->where('created_by', \Auth::user()->creatorId())->get();

                }
            }
            if (count($products)>0)
            {
                foreach ($products as $key => $product)
                {
                    if($product->enable_product_variant == 'off'){
                        $quantity = $product->quantity;
                        if(!empty($product->is_cover)){
                            // $image_url =('uploads/is_cover_image').'/'.$product->is_cover;
                            $image_url =\App\Models\Utility::get_file('uploads/is_cover_image').'/'.$product->is_cover;
                        }else{
                            // $image_url =('uploads/is_cover_image').'/default.jpg';
                            $image_url =\App\Models\Utility::get_file('uploads/is_cover_image').'/default.jpg';
                        }
                        if ($request->session_key == 'purchases')
                        {
                            $productprice = $product->price != 0 ? $product->price : 0;
                        }
                        else if ($request->session_key == 'pos')
                        {
                            $productprice = $product->price != 0 ? $product->price : 0;
                        }
                        else
                        {
                            $productprice = $product->price != 0 ? $product->price : $product->price;
                        }


                        $stockStatus = $quantity > 10 ? 'bg-green-500' : ($quantity > 0 ? 'bg-yellow-500' : 'bg-red-500');
                        $stockIcon = $quantity > 0 ? '<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-3 w-3 mr-0.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22,4 12,14.01 9,11.01"></polyline></svg>' : '<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-3 w-3 mr-0.5"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>';
                        $stockText = $quantity > 0 ? $quantity : __("Out Of Stock");
                        
                        $output .= '<div class="product-card bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-100 dark:border-gray-700 overflow-hidden hover:shadow-lg transition-all duration-300 cursor-pointer group w-full h-[210px] flex flex-col toacart" data-url="' . url('addToCart/' . $product->id . '/' . $lastsegment) .'">'.
                                    '<div class="relative overflow-hidden h-32 flex-shrink-0">'.
                                        '<img src="' . $image_url . '" alt="' . $product->name . '" class="w-full h-full object-scale-down group-hover:scale-105 transition-transform duration-300">'.
                                        '<div class="absolute top-2 right-2">'.
                                            '<span class="' . $stockStatus . ' text-white text-xs px-1.5 py-0.5 rounded-full font-medium inline-flex items-center">'.
                                                $stockIcon . $stockText.
                                            '</span>'.
                                        '</div>'.
                                    '</div>'.
                                    '<div class="p-4 flex-grow flex flex-col justify-between bg-white dark:bg-gray-800">'.
                                        '<h3 class="product-name font-medium text-gray-800 dark:text-gray-100 text-base line-clamp-1">' . $product->name . '</h3>'.
                                        '<p class="text-primary font-bold text-lg mt-2">' . Utility::priceFormat($productprice) . '</p>'.
                                    '</div>'.
                                '</div>';
                    }else{
                        if(!empty($product->is_cover)){
                            $image_url =\App\Models\Utility::get_file('uploads/is_cover_image').'/'.$product->is_cover;
                        }else{
                            $image_url =\App\Models\Utility::get_file('uploads/is_cover_image').'/default.jpg';
                        }

                        $variant_name = json_decode($product->variants_json);
                        $product_variant_names = $variant_name;

                        $output .= \Illuminate\Support\Facades\Blade::render('<x-dialog>'.
                                                                                '<x-dialog.trigger>'.
                                                                                    '<div class="product-card bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-100 dark:border-gray-700 overflow-hidden hover:shadow-lg transition-all duration-300 cursor-pointer group w-full h-[210px] flex flex-col" data-url="' . url('pos-productVariant/' . $product->id . '/' . $lastsegment) .'" data-ajax-popup="true" data-size="lg" data-align="centered" data-title="' . __("Product Variant") . '">'.
                                                                                        '<div class="relative overflow-hidden h-32 flex-shrink-0">'.
                                                                                            '<img src="' . $image_url . '" alt="' . $product->name . '" class="w-full h-full object-scale-down group-hover:scale-105 transition-transform duration-300">'.
                                                                                            '<div class="absolute top-2 right-2">'.
                                                                                                '<span class="bg-blue-500 text-white text-xs px-1.5 py-0.5 rounded-full font-medium inline-flex items-center">'.
                                                                                                    '<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-3 w-3 mr-0.5"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><path d="M9 9h6v6H9z"></path></svg>VAR'.
                                                                                                '</span>'.
                                                                                            '</div>'.
                                                                                        '</div>'.
                                                                                        '<div class="p-4 flex-grow flex flex-col justify-between bg-white dark:bg-gray-800">'.
                                                                                            '<h3 class="product-name font-medium text-gray-800 dark:text-gray-100 text-base line-clamp-1">' . $product->name . '</h3>'.
                                                                                            '<p class="text-primary font-bold text-lg mt-2">' . __("In Variant") . '</p>'.
                                                                                        '</div>'.
                                                                                    '</div>'.
                                                                                '</x-dialog.trigger>'.
                                                                                '@component("pos.product_variant", ["products" => $product, "product_variant_names" => $product_variant_names, "session_key" => $lastsegment])'.
                                                                                '@endcomponent'.
                                                                            '</x-dialog>', [
                                                                        'product' => $product,
                                                                        'product_variant_names' => $product_variant_names,
                                                                        'lastsegment' => $lastsegment,
                                                                    ]);

                        // $output .= '<div class="product-card bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-100 dark:border-gray-700 overflow-hidden hover:shadow-lg transition-all duration-300 cursor-pointer group w-full h-[210px] flex flex-col" data-url="' . url('pos-productVariant/' . $product->id . '/' . $lastsegment) .'" data-ajax-popup="true" data-size="lg" data-align="centered" data-title="' . __("Product Variant") . '">'.
                        //             '<div class="relative overflow-hidden h-32 flex-shrink-0">'.
                        //                 '<img src="' . $image_url . '" alt="' . $product->name . '" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">'.
                        //                 '<div class="absolute top-2 right-2">'.
                        //                     '<span class="bg-blue-500 text-white text-xs px-1.5 py-0.5 rounded-full font-medium inline-flex items-center">'.
                        //                         '<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-3 w-3 mr-0.5"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><path d="M9 9h6v6H9z"></path></svg>VAR'.
                        //                     '</span>'.
                        //                 '</div>'.
                        //             '</div>'.
                        //             '<div class="p-4 flex-grow flex flex-col justify-between bg-white dark:bg-gray-800">'.
                        //                 '<h3 class="product-name font-medium text-gray-800 dark:text-gray-100 text-base line-clamp-1">' . $product->name . '</h3>'.
                        //                 '<p class="text-primary font-bold text-lg mt-2">' . __("In Variant") . '</p>'.
                        //             '</div>'.
                        //         '</div>';
                    }

                }

                return Response($output);
            } else {
                $output='<div class="col-span-full text-center py-12">'.
                            '<div class="w-16 h-16 mx-auto mb-4 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center">'.
                                '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-8 w-8 text-gray-400"><path d="m7.5 4.27 9 5.15"></path><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"></path><path d="m3.3 7 8.7 5 8.7-5"></path><path d="M12 22V12"></path></svg>'.
                            '</div>'.
                            '<p class="text-gray-500 dark:text-gray-400">'.__("No Product Available").'</p>'.
                        '</div>';
                return Response($output);
            }
        }
    }

    public function productVariant(Request $request, $id, $session_key)
    {
        $products = Product::where('id', $id)->first();
        $variant_name = json_decode($products->variants_json);
        $product_variant_names = $variant_name;

        return view('pos.product_variant', compact('products', 'product_variant_names', 'session_key'));
    }
    public function addToCartVariant(Request $request, $id,$session_key,$variant_id = 0)
    {

        $variant = ProductVariantOption::find($variant_id);
        $product = Product::find($id);
        if ($product) {
            $productquantity = $product->quantity;
        }
        if ($variant_id > 0) {
            $quantity = $variant->quantity;
        }else{
            $quantity = 0;
        }
        if ($session_key == 'pos' && $quantity <= 0) {
            return response()->json(
                [
                    'code' => 404,
                    'status' => 'Error',
                    'error' => __('This product is out of stock!'),
                ],
                404
            );
        }

        $productname = $product->name;

        if  ($session_key == 'pos') {

            $productprice = $product->price != 0 ? $product->price : 0;
        }

        $originalquantity = (int)$productquantity;

        $taxes=Utility::tax($product->product_tax);
        $totalTaxRate=Utility::totalTaxRate($product->product_tax);
        $product_tax='';
        $producttax = [];
        $itemTaxes = [];
        $totalTax = 0;
        $product_tax_id=[];
        if (!empty($taxes)) {
            foreach ($taxes as $index => $tax) {

                if (!empty($tax)) {
                    $producttax = Utility::taxRate($tax->rate, $product->price, 1);
                    $product_tax.= !empty($tax) ? $tax->name.' ('.$tax->rate.'%)' :'';
                    if ($index !== array_key_last($taxes)) {
                        $product_tax .= ', ';
                    }
                    $totalTax += $producttax;
                    $itemTax['tax_name'] = $tax->name;
                    $itemTax['tax'] = $tax->rate;
                    $itemTaxes[] = $itemTax;
                    $subtotal = $productprice + $totalTax;
                }
                else{
                    $subtotal = $productprice;
                    $product_tax = '-';
                }

            }
        }

        $cart            = session()->get($session_key);
        if(!empty($product->is_cover)){
            // $image_url =('uploads/is_cover_image').'/'.$product->is_cover;
            $image_url =\App\Models\Utility::get_file('uploads/is_cover_image').'/'.$product->is_cover;
        }else{
            // $image_url =('uploads/is_cover_image').'/default.jpg';
            $image_url =\App\Models\Utility::get_file('uploads/is_cover_image').'/default.jpg';
        }

        if ($variant_id > 0) {
            $variant_itemTaxes = [];
            $variant_name = $variant->name;
            $variant_price = $variant->price;
            $originalvariantquantity = (int) $variant->quantity;
            //variant count tax
            $variant_taxes = Utility::tax($product->product_tax);
            $variant_producttax = 0;

            if (!empty($variant_taxes)) {
                foreach ($variant_taxes as $variant_tax) {
                    if (!empty($variant_tax)) {
                        $variant_producttax = Utility::taxRate($variant_tax->rate, $variant_price, 1);
                        $itemTax['tax_name'] = $variant_tax->name;
                        $itemTax['tax'] = $variant_tax->rate;
                        $variant_itemTaxes[] = $itemTax;
                    }
                }
            }
            // $variant_subtotal = Utility::priceFormat($variant_price * $variant->quantity);
            $variant_subtotal = $variant_price + $variant_producttax;
        }

        $time = time();

        $model_delete_id = 'delete-form-' . $time;


        $deleteButton = \Illuminate\Support\Facades\Blade::render('<x-dialog>'.
                                                                        '<x-dialog.trigger>'.
                                                                            '<x-button.index variant="ghost" size="icon" class="h-8 w-8 text-gray-400 hover:text-red-500">'.
                                                                                '<x-icons name="trash" class="h-4 w-4" />'.
                                                                            '</x-button.index>'.
                                                                        '</x-dialog.trigger>'.
                                                                        '<x-dialog.content>'.
                                                                            '<x-dialog.header>'.
                                                                                '<x-dialog.title>{{ __("Remove Item") }}</x-dialog.title>'.
                                                                            '</x-dialog.header>'.
                                                                            '<div class="py-4">{{ __("Are you sure you want to remove this item from cart? This action cannot be undone.") }}</div>'.
                                                                            '<x-dialog.footer>'.
                                                                                '<x-button.index type="button" @click="open = false" variant="outline">{{ __("Cancel") }}</x-button.index>'.
                                                                                '<form method="POST" action="'.url("remove-from-cart").'" id="'.$model_delete_id.'">'.
                                                                                    '@csrf'.
                                                                                    ' @method("DELETE")'.
                                                                                    '<input type="hidden" name="session_key" value="'.$session_key.'">'.
                                                                                    '<input type="hidden" name="id" value="'.$time.'">'.
                                                                                    '<x-button.index type="submit" variant="destructive">{{ __("Remove") }}</x-button.index>'.
                                                                                '</form>'.
                                                                            '</x-dialog.footer>'.
                                                                        '</x-dialog.content>'.
                                                                    '</x-dialog>');

        $carthtml = '';

        $carthtml .= '<div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-100 dark:border-gray-700 overflow-hidden shadow-sm" data-product-id="' . $time . '" id="product-variant-id-' . $variant_id . '">' .
                        '<div class="flex items-center p-3">' .
                            '<div class="h-12 w-12 rounded-md bg-gray-100 dark:bg-gray-700 overflow-hidden flex-shrink-0">' .
                                '<img src="' . $image_url . '" alt="' . $productname . '" class="h-full w-full object-cover">' .
                            '</div>' .
                            '<div class="ml-3 flex-grow">' .
                                '<div class="flex justify-between">' .
                                    '<h4 class="font-medium text-gray-900 dark:text-gray-100">' . $productname . '-' . $variant_name . '</h4>' .
                                    $deleteButton .
                                '</div>' .
                                '<div class="text-xs text-gray-500 dark:text-gray-400">' . ($product_tax != '-' ? 'Tax: ' . strip_tags($product_tax) : 'No Tax') . '</div>' .
                            '</div>' .
                        '</div>' .
                        '<div class="bg-gray-50 dark:bg-gray-800/50 px-3 py-2 flex items-center justify-between">' .
                            '<div class="flex items-center space-x-1">' .
                                '<button class="p-1 rounded-md bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors minus">' .
                                    '<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-3 w-3"><path d="M5 12h14"></path></svg>' .
                                '</button>' .
                                '<input type="number" step="1" min="1" name="quantity" title="' . __('Quantity') . '" class="w-8 text-center border border-gray-200 dark:border-gray-600 dark:bg-gray-700 focus:ring-1 focus:ring-primary focus:border-primary rounded-md p-0 h-6 text-sm input-number" data-url="' . url('update-cart/') . '" data-id="' . $time . '" value="1">' .
                                '<button class="p-1 rounded-md bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors plus">' .
                                    '<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-3 w-3"><path d="M12 5v14M5 12h14"></path></svg>' .
                                '</button>' .
                            '</div>' .
                            '<div class="flex items-center space-x-3">' .
                                '<span class="text-xs text-gray-500 dark:text-gray-400">' . Utility::priceFormat($variant_price) . ' x 1</span>' .
                                '<span class="font-medium subtotal">' . Utility::priceFormat($variant_subtotal) . '</span>' .
                            '</div>' .
                        '</div>' .
                    '</div>';

        // if cart is empty then this the first product
        if (!$cart) {
            $cart = [
                $time => [
                    "product_id" => $product->id,
                    "product_name" => $productname,
                    "image" => $product->is_cover,
                    "quantity" => 1,
                    "price" => $productprice,
                    "id" => $id,
                    "downloadable_prodcut" => $product->downloadable_prodcut,
                    "tax" => $variant_itemTaxes,
                    "subtotal" => $subtotal,
                    "originalquantity" => $originalquantity,
                    "variant_name" => $variant_name,
                    "variant_price" => $variant_price,
                    "variant_qty" => $variant->quantity,
                    "variant_subtotal" => $variant_subtotal,
                    "originalvariantquantity" => $originalvariantquantity,
                    'variant_id' => $variant_id,
                ],
            ];

            if ($originalvariantquantity < $cart[$time]['quantity'] && $session_key == 'pos') {
                return response()->json(
                    [
                        'code' => 404,
                        'status' => 'Error',
                        'error' => __('This product is out of stock!'),
                    ],
                    404
                );
            }

            session()->put($session_key, $cart);

            return response()->json(
                [
                    'code' => 200,
                    'status' => 'Success',
                    'success' => $productname . __(' added to cart successfully!'),
                    'product' => $cart[$time],
                    'carthtml' => $carthtml,
                ]
            );
        }

        // if cart not empty then check if this product exist then increment quantity
        if ($variant_id > 0) {
        $key = false;
        foreach ($cart as $k => $value) {
            if ($variant_id == $value['variant_id']) {
                $key = $k;
            }
        }

        if ($key !== false && isset($cart[$key]['variant_id']) && $cart[$key]['variant_id'] != 0) {
            if (isset($cart[$key])) {
                $cart[$key]['quantity'] = $cart[$key]['quantity'] + 1;
                $cart[$key]['variant_subtotal'] = $cart[$key]['variant_price'] * $cart[$key]['quantity'];

                $variant_producttax1 = 0;

                if (!empty($variant_taxes)) {
                    foreach ($variant_taxes as $variant_tax1) {
                        if (!empty($variant_tax1)) {
                            $variant_producttax1 = Utility::taxRate($variant_tax1->rate, $variant_price, $cart[$key]['quantity']);
                        }
                    }
                }
                $cart[$key]['variant_subtotal'] = $cart[$key]['variant_subtotal'] + $variant_producttax1;

                if ($originalvariantquantity < $cart[$key]['quantity']) {
                    return response()->json(
                        [
                            'code' => 404,
                            'status' => 'Error',
                            'error' => __('This product is out of stock!'),
                        ]
                    );
                }

                session()->put($session_key, $cart);

                return response()->json(
                    [
                        'code' => 200,
                        'status' => 'Success',
                        'success' => $productname . __('added to cart successfully!'),
                        'product' => $cart[$key],
                        'carttotal' => $cart,
                    ]
                );
            }
        }
    }

        // if item not exist in cart then add to cart with quantity = 1
        $cart[$time] = [
            "product_id" => $product->id,
            "product_name" => $productname,
            "image" => $product->is_cover,
            "quantity" => 1,
            "price" => $productprice,
            "id" => $id,
            "downloadable_prodcut" => $product->downloadable_prodcut,
            "tax" => $variant_itemTaxes,
            "subtotal" => $subtotal,
            "originalquantity" => $originalquantity,
            "variant_name" => $variant->name,
            "variant_price" => $variant->price,
            "variant_qty" => $variant->quantity,
            "variant_subtotal" => $variant_subtotal,
            "originalvariantquantity" => $originalvariantquantity,
            'variant_id' => $variant_id,
        ];

        if ($originalvariantquantity < $cart[$time]['quantity'] && $session_key == 'pos') {
            return response()->json(
                [
                    'code' => 404,
                    'status' => 'Error',
                    'error' => __('This product is out of stock!'),
                ],
                404
            );
        }

        session()->put($session_key, $cart);
        return response()->json(
            [
                'code' => 200,
                'status' => 'Success',
                'success' => $productname . __(' added to cart successfully!'),
                'product' => $cart[$time],
                'carthtml' => $carthtml,
                'carttotal' => $cart,
            ]
        );
    }

    public function addToCart(Request $request, $id,$session_key)
    {


        $product = Product::find($id);
        if ($product) {
            $productquantity = $product->quantity;
        }
        if (!$product || ($session_key == 'pos' && $productquantity == 0)) {
            return response()->json(
                [
                    'code' => 404,
                    'status' => 'Error',
                    'error' => __('This product is out of stock!'),
                ],
                404
            );
        }

        $productname = $product->name;

        if  ($session_key == 'pos') {

            $productprice = $product->price != 0 ? $product->price : 0;
        }

        $originalquantity = (int)$productquantity;

        $taxes=Utility::tax($product->product_tax);
        $totalTaxRate=Utility::totalTaxRate($product->product_tax);
        $product_tax='';
        $producttax = [];
        $itemTaxes = [];
        $totalTax = 0;
        $product_tax_id=[];
        if (!empty($taxes)) {
            foreach ($taxes as $index => $tax) {

                if (!empty($tax)) {
                    $producttax = Utility::taxRate($tax->rate, $product->price, 1);
                    $product_tax.= !empty($tax) ? $tax->name.' ('.$tax->rate.'%)' :'';
                    if ($index !== array_key_last($taxes)) {
                        $product_tax .= ', ';
                    }
                    $totalTax += $producttax;
                    $itemTax['tax_name'] = $tax->name;
                    $itemTax['tax'] = $tax->rate;
                    $itemTaxes[] = $itemTax;
                    $subtotal = $productprice + $totalTax;
                }
                else{
                    $subtotal = $productprice;
                    $product_tax = '-';
                }

            }
        }

        $cart            = session()->get($session_key);
        if(!empty($product->is_cover)){
            // $image_url =('uploads/is_cover_image').'/'.$product->is_cover;
            $image_url =\App\Models\Utility::get_file('uploads/is_cover_image').'/'.$product->is_cover;
        }else{
            // $image_url =('uploads/is_cover_image').'/default.jpg';
            $image_url =\App\Models\Utility::get_file('uploads/is_cover_image').'/default.jpg';
        }

        $time = time();

        $model_delete_id = 'delete-form-' . $time;

        $deleteButton = \Illuminate\Support\Facades\Blade::render('<x-dialog>'.
                                                                        '<x-dialog.trigger>'.
                                                                            '<x-button.index variant="ghost" size="icon" class="h-8 w-8 text-gray-400 hover:text-red-500">'.
                                                                                '<x-icons name="trash" class="h-4 w-4" />'.
                                                                            '</x-button.index>'.
                                                                        '</x-dialog.trigger>'.
                                                                        '<x-dialog.content>'.
                                                                            '<x-dialog.header>'.
                                                                                '<x-dialog.title>{{ __("Remove Item") }}</x-dialog.title>'.
                                                                            '</x-dialog.header>'.
                                                                            '<div class="py-4">{{ __("Are you sure you want to remove this item from cart? This action cannot be undone.") }}</div>'.
                                                                            '<x-dialog.footer>'.
                                                                                '<x-button.index type="button" @click="open = false" variant="outline">{{ __("Cancel") }}</x-button.index>'.
                                                                                '<form method="POST" action="'.url("remove-from-cart").'" id="'.$model_delete_id.'">'.
                                                                                    '@csrf'.
                                                                                    ' @method("DELETE")'.
                                                                                    '<input type="hidden" name="session_key" value="'.$session_key.'">'.
                                                                                    '<input type="hidden" name="id" value="'.$time.'">'.
                                                                                    '<x-button.index type="submit" variant="destructive">{{ __("Remove") }}</x-button.index>'.
                                                                                '</form>'.
                                                                            '</x-dialog.footer>'.
                                                                        '</x-dialog.content>'.
                                                                    '</x-dialog>');

        $carthtml = '';

        $carthtml .= '<div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-100 dark:border-gray-700 overflow-hidden shadow-sm" data-product-id="' . $time . '" id="product-id-' . $id . '">' .
                        '<div class="flex items-center p-3">' .
                            '<div class="h-12 w-12 rounded-md bg-gray-100 dark:bg-gray-700 overflow-hidden flex-shrink-0">' .
                                '<img src="' . $image_url . '" alt="' . $productname . '" class="h-full w-full object-cover">' .
                            '</div>' .
                            '<div class="ml-3 flex-grow">' .
                                '<div class="flex justify-between">' .
                                    '<h4 class="font-medium text-gray-900 dark:text-gray-100">' . $productname . '</h4>' .
                                    $deleteButton .
                                '</div>' .
                                '<div class="text-xs text-gray-500 dark:text-gray-400">' . ($product_tax != '-' ? 'Tax: ' . strip_tags($product_tax) : 'No Tax') . '</div>' .
                            '</div>' .
                        '</div>' .
                        '<div class="bg-gray-50 dark:bg-gray-800/50 px-3 py-2 flex items-center justify-between">' .
                            '<div class="flex items-center space-x-1">' .
                                '<button class="p-1 rounded-md bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors minus">' .
                                    '<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-3 w-3"><path d="M5 12h14"></path></svg>' .
                                '</button>' .
                                '<input type="number" step="1" min="1" name="quantity" title="' . __('Quantity') . '" class="w-8 text-center border border-gray-200 dark:border-gray-600 dark:bg-gray-700 focus:ring-1 focus:ring-primary focus:border-primary rounded-md p-0 h-6 text-sm input-number" data-url="' . url('update-cart/') . '" data-id="' . $time . '" value="1">' .
                                '<button class="p-1 rounded-md bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors plus">' .
                                    '<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-3 w-3"><path d="M12 5v14M5 12h14"></path></svg>' .
                                '</button>' .
                            '</div>' .
                            '<div class="flex items-center space-x-3">' .
                                '<span class="text-xs text-gray-500 dark:text-gray-400">' . Utility::priceFormat($productprice) . ' x 1</span>' .
                                '<span class="font-medium subtotal">' . Utility::priceFormat($subtotal) . '</span>' .
                            '</div>' .
                        '</div>' .
                    '</div>';

        // if cart is empty then this the first product
        if (!$cart) {
            $cart = [
                $time => [
                    "product_id" => $product->id,
                    "product_name" => $productname,
                    "image" => $product->is_cover,
                    "quantity" => 1,
                    "price" => $productprice,
                    "id" => $id,
                    "downloadable_prodcut" => $product->downloadable_prodcut,
                    "tax" => $itemTaxes,
                    "subtotal" => $subtotal,
                    // "total_tax" => $totalTax,
                    "originalquantity" => $originalquantity,
                    'variant_id' => 0,
                ],
            ];


            if ($originalquantity < $cart[$time]['quantity'] && $session_key == 'pos') {
                return response()->json(
                    [
                        'code' => 404,
                        'status' => 'Error',
                        'error' => __('This product is out of stock!'),
                    ],
                    404
                );
            }

            session()->put($session_key, $cart);

            return response()->json(
                [
                    'code' => 200,
                    'status' => 'Success',
                    'success' => $productname . __(' added to cart successfully!'),
                    'product' => $cart[$time],
                    'carthtml' => $carthtml,
                ]
            );
        }

        // if cart not empty then check if this product exist then increment quantity
        $key = false;
        foreach ($cart as $k => $value) {
            if ($product->id == $value['product_id']) {
                $key = $k;
            }
        }

        if ($key !== false) {
            if (isset($cart[$key])) {
                $cart[$key]['quantity'] = $cart[$key]['quantity'] + 1;
                $cart[$key]['subtotal'] = $cart[$key]['price'] * $cart[$key]['quantity'];
                $tax = 0;
                if(!empty($cart[$key]["tax"])){
                    foreach($cart[$key]["tax"] as $t){
                        $beforeTax = Utility::taxRate($t['tax'], $cart[$key]['price'], $cart[$key]["quantity"]);
                        $tax += $beforeTax;
                    }
                }
                else{
                    $tax      = 0;
                }
                $cart[$key]["subtotal"]         = $cart[$key]['subtotal'] + $tax;

                if ($originalquantity < $cart[$key]['quantity'] && $session_key == 'pos') {
                    return response()->json(
                        [
                            'code' => 404,
                            'status' => 'Error',
                            'error' => __('This product is out of stock!'),
                        ]
                    );
                }

                session()->put($session_key, $cart);
                return response()->json(
                    [
                        'code' => 200,
                        'status' => 'Success',
                        'success' => $productname . __('added to cart successfully!'),
                        'product' => $cart[$key],
                        'carttotal' => $cart,
                    ]
                );
            }
        }

        // if item not exist in cart then add to cart with quantity = 1
        $cart[$time] = [
            "product_id" => $product->id,
            "product_name" => $productname,
            "image" => $product->is_cover,
            "quantity" => 1,
            "price" => $productprice,
            "id" => $id,
            "downloadable_prodcut" => $product->downloadable_prodcut,
            "tax" => $itemTaxes,
            "subtotal" => $subtotal,
            "originalquantity" => $originalquantity,
            'variant_id' => 0,
        ];

        if ($originalquantity < $cart[$time]['quantity'] && $session_key == 'pos') {
            return response()->json(
                [
                    'code' => 404,
                    'status' => 'Error',
                    'error' => __('This product is out of stock!'),
                ],
                404
            );
        }

        session()->put($session_key, $cart);
        return response()->json(
            [
                'code' => 200,
                'status' => 'Success',
                'success' => $productname . __(' added to cart successfully!'),
                'product' => $cart[$time],
                'carthtml' => $carthtml,
                'carttotal' => $cart,
            ]
        );
    }
    public function updateCart(Request $request)
    {
        $id          = $request->id;
        $quantity    = $request->quantity;
        $discount    = $request->discount;
        $session_key = $request->session_key;

        if ($request->ajax() && isset($id) && !empty($id) && isset($session_key) && !empty($session_key)) {
            $cart = session()->get($session_key);

            if (isset($cart[$id]) && $quantity == 0) {
                unset($cart[$id]);
            }

            if($cart[$id]['variant_id'] == 0){
                if ($quantity) {

                    $cart[$id]["quantity"] = $quantity;
                    $taxes            = !empty($cart[$id]["tax"]) ? $cart[$id]["tax"]:'';
                    $producttax = 0;
                    if (!empty($taxes)) {
                        foreach ($taxes as $tax) {
                            if (!empty($tax)) {
                                $totalTax = Utility::taxRate($tax['tax'], $cart[$id]['price'], $quantity);
                                $producttax += $totalTax;
                                $itemTax['tax_name'] = $tax['tax_name'];
                                $itemTax['tax'] = $tax['tax'];
                                $itemTaxes[] = $itemTax;
                            }
                        }
                        $productprice          = $cart[$id]["price"] *  (float)$quantity;
                        $subtotal = $productprice +  $producttax;
                    }
                    else{

                        $productprice          = $cart[$id]["price"];
                        $subtotal = $productprice  *  (float)$quantity ;
                    }


                    $cart[$id]["subtotal"] = $subtotal ;
                }

                if ( isset($cart[$id]) && isset($cart[$id]["originalquantity"]) < $cart[$id]['quantity'] && $session_key == 'pos') {
                    return response()->json(
                        [
                            'code' => 404,
                            'status' => 'Error',
                            'error' => __('This product is out of stock!'),
                        ],
                        404
                    );
                }
            }else{
                if ($quantity) {

                    $cart[$id]["quantity"] = $quantity;
                    $taxes            = !empty($cart[$id]["tax"]) ? $cart[$id]["tax"]:'';
                    $producttax = 0;
                    if (!empty($taxes)) {
                        foreach ($taxes as $tax) {
                            if (!empty($tax)) {
                                $totalTax = Utility::taxRate($tax['tax'], $cart[$id]['variant_price'], $quantity);
                                $producttax += $totalTax;
                                $itemTax['tax_name'] = $tax['tax_name'];
                                $itemTax['tax'] = $tax['tax'];
                                $itemTaxes[] = $itemTax;
                            }
                        }
                        $productprice          = $cart[$id]["variant_price"] *  (float)$quantity;
                        $subtotal = $productprice +  $producttax;
                    }
                    else{

                        $productprice          = $cart[$id]["variant_price"];
                        $subtotal = $productprice  *  (float)$quantity ;
                    }


                    $cart[$id]["variant_subtotal"] = $subtotal ;
                }

                if ( isset($cart[$id]) && isset($cart[$id]["originalvariantquantity"]) < $cart[$id]['quantity'] && $session_key == 'pos') {
                    return response()->json(
                        [
                            'code' => 404,
                            'status' => 'Error',
                            'error' => __('This product is out of stock!'),
                        ],
                        404
                    );
                }
            }

            $subtotal1 = 0;
            foreach($cart as $id => $value){
                if($value['variant_id'] == 0){
                    $subtotal1 += $value['subtotal'];
                }else{
                    $subtotal1 += $value['variant_subtotal'];
                }
            }
            $subtotal = $subtotal1;
            $discount = $request->discount;
            $total = $subtotal - (float)$discount;
            $totalDiscount = Utility::priceFormat($total);
            $discount = $totalDiscount;

            session()->put($session_key, $cart);
            return response()->json(
                [
                    'code' => 200,
                    'success' => __('Cart updated successfully!'),
                    'product' => $cart,
                    'discount' => $discount,
                ]
            );
        } else {
            return response()->json(
                [
                    'code' => 404,
                    'status' => 'Error',
                    'error' => __('This Product is not found!'),
                ],
                404
            );
        }
    }
    public function removeFromCart(Request $request)
    {
        $id          = $request->id;
        $session_key = $request->session_key;
        if (isset($id) && !empty($id) && isset($session_key) && !empty($session_key)) {
            $cart = session()->get($session_key);
            if (isset($cart[$id])) {
                unset($cart[$id]);
                session()->put($session_key, $cart);
            }

            return redirect()->back()->with('error', __('Product removed from cart!'));
        } else {
            return redirect()->back()->with('error', __('This Product is not found!'));
        }
    }
    public function emptyCart(Request $request)
    {
        $session_key = $request->session_key;
        if (isset($session_key) && !empty($session_key))
        {
            $cart = session()->get($session_key);
            if (isset($cart) && count($cart) > 0)
            {
                session()->forget($session_key);
            }

            return redirect()->back()->with('error', __('Cart is empty!'));
        }
        else
        {
            return redirect()->back()->with('error', __('Cart cannot be empty!.'));

        }
    }
}
