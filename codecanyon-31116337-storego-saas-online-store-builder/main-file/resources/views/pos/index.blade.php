@extends('layouts-1.admin')

@php
    $pageTitle = __('POS');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('POS'), 'active' => true]
    ];
    $logo=\App\Models\Utility::get_file('uploads/logo');
    $product_item=\App\Models\Utility::get_file('uploads/is_cover_image/');
    $company_favicon=Utility::getValByName('company_favicon');
    $SITE_RTL = Utility::getValByName('SITE_RTL');
    $setting = \App\Models\Utility::colorset();
    $color = !empty($setting['color']) ? $setting['color'] : '#16a34a';

    if(isset($setting['color_flag']) && $setting['color_flag'] == 'true')
    {
        $themeColor = 'custom-color';
    }
    else {
        $themeColor = $color;
    }
    $storesetting = Utility::StorageSettings();
@endphp

@section('page-buttons')
@endsection

@section('content')
<div class="flex flex-col lg:flex-row gap-4 min-h-screen lg:h-[calc(100vh-10rem)]">
    <!-- Left Side - Products Section -->
    <div class="w-full lg:w-2/3 bg-white dark:bg-gray-800 rounded-lg shadow-sm overflow-hidden flex flex-col">
        <!-- Search and Categories -->
        <div class="p-4 border-b dark:border-gray-700">
            <div class="mb-4">
                <div class="relative">
                    <input type="text" id="searchproduct" data-url="{{ route('search.products') }}" placeholder="{{ __('Search products...') }}" class="w-full pl-10 pr-10 py-3 rounded-xl border border-gray-300 dark:border-gray-600 dark:bg-gray-700 focus:outline-none focus:border-primary shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <x-icons name="search" class="h-4 w-4 text-gray-400" />
                    </div>
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                        <button type="button" class="text-gray-400 hover:text-gray-500 focus:outline-none" onclick="document.getElementById('searchproduct').value = ''; filterProducts('');">
                            <x-icons name="x" class="h-4 w-4" />
                            <span class="sr-only">{{ __('Clear search') }}</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Categories Tabs -->
            <div class="flex overflow-x-auto pb-2 gap-2 scrollbar-thin scrollbar-thumb-gray-300 dark:scrollbar-thumb-gray-600" id="categories-listing">
                <!-- Categories will be loaded here -->
            </div>
        </div>

        <!-- Products Grid -->
        <div class="p-4 lg:flex-grow max-lg:h-[60vh] overflow-y-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 scrollbar scrollbar-thin scrollbar-thumb-gray-300 scrollbar-track-gray-100 dark:scrollbar-thumb-gray-600 dark:scrollbar-track-gray-800" id="product-listing">
            <!-- Products will be loaded here -->
        </div>
    </div>
    <!-- Right Side - Billing Section -->
    <div class="w-full lg:w-1/3 bg-white dark:bg-gray-800 rounded-lg shadow-sm overflow-hidden flex flex-col">
        <!-- Customer Selection -->
        <div class="p-4 border-b dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50">
            <div class="flex justify-between items-center mb-3">
                <x-label class="">{{ __('Customer') }}</x-label>
                <x-dialog>
                    <x-dialog.trigger>
                        <x-tooltip.index>
                            <x-tooltip.trigger>
                                <x-button.index type="button" variant="outline" size="sm" class="h-8 text-primary hover:text-primary-dark hover:bg-primary/5">
                                    <x-icons name="plus" class="h-3.5 w-3.5 mr-1.5" />
                                    {{ __('Add New Customer') }}
                                </x-button.index>
                            </x-tooltip.trigger>
                            <x-tooltip.content side="left">
                                {{ __('Create') }}
                            </x-tooltip.content>
                        </x-tooltip.index>
                    </x-dialog.trigger>
                    @component('customer.create')
                    @endcomponent
                </x-dialog>
            </div>
            @php
                $customerOptions = [];
                foreach($customers as $value => $label) {
                    $customerOptions[] = ['value' => $value, 'label' => $label];
                }
            @endphp
            <x-combobox
                name="customer_id"
                :options="$customerOptions"
                :selected="count($customerOptions) > 0 ? $customerOptions[0] : null"
                placeholder="{{ __('Select a customer') }}"
                class="w-full customer_select" 
                id="customer" />
            {{ Form::hidden('vc_name_hidden', '',['id' => 'vc_name_hidden']) }}
            <input type="hidden" id="store_id" value="{{ \Auth::user()->current_store }}">
            <?php $lastsegment = request()->segment(count(request()->segments())) ?>
        </div>
        <!-- Cart Items -->
        <div class="lg:flex-grow overflow-y-auto p-4 max-lg:h-[40vh]">
            <div class="mb-4">
                <div class="flex justify-between items-center mb-3">
                    <h3 class="font-medium">{{ __('Selected Products') }}</h3>
                    <span id="cart-count" class="text-xs text-gray-500 dark:text-gray-400 bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded-full">
                        @if(session($lastsegment) && !empty(session($lastsegment)))
                            {{ count(session($lastsegment)) }} {{ count(session($lastsegment)) == 1 ? __('item') : __('items') }}
                        @else
                            0 {{ __('items') }}
                        @endif
                    </span>
                </div>

                <!-- Cart items container -->
                <div id="cart-items" class="space-y-3">
                    @php $total = 0 @endphp
                    @if(session($lastsegment) && !empty(session($lastsegment)) && count(session($lastsegment)) > 0)
                        @foreach(session($lastsegment) as $id => $details)
                            @php
                                $product = \App\Models\Product::find($details['id']);
                                $image_url = !empty($product->is_cover) ? $product->is_cover : 'default.jpg';
                                if($details['variant_id'] <= 0){
                                    $total = $total + (float) $details['subtotal'];
                                }else{
                                    $total = $total + (float) $details['variant_subtotal'];
                                }
                            @endphp
                            @if(\Auth::user()->current_store == $product->store_id)
                                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-100 dark:border-gray-700 overflow-hidden shadow-sm" 
                                     @if($details['variant_id'] <= 0) data-product-id="{{$id}}" id="product-id-{{$details['id']}}" @else data-product-id="{{$id}}" id="product-variant-id-{{$details['variant_id']}}" @endif>
                                    <div class="flex items-center p-3">
                                        <div class="h-12 w-12 rounded-md bg-gray-100 dark:bg-gray-700 overflow-hidden flex-shrink-0">
                                            <img src="{{ $product_item . $image_url }}" alt="{{ $details['product_name'] }}" class="h-full w-full object-cover">
                                        </div>
                                        <div class="ml-3 flex-grow">
                                            <div class="flex justify-between">
                                                <h4 class="font-medium text-gray-900 dark:text-gray-100">
                                                    @if($details['variant_id'] <= 0)
                                                        {{ $details['product_name'] }}
                                                    @else
                                                        {{ $details['product_name'] . '-' . $details['variant_name'] }}
                                                    @endif
                                                </h4>
                                                <x-dialog>
                                                    <x-dialog.trigger>
                                                        <x-button.index variant="ghost" size="icon" class="h-8 w-8 text-gray-400 hover:text-red-500">
                                                            <x-icons name="trash" class="w-4 h-4" />
                                                        </x-button.index>
                                                    </x-dialog.trigger>
                                                    <x-dialog.content>
                                                        <x-dialog.header>
                                                            <x-dialog.title>{{ __('Remove Item') }}</x-dialog.title>
                                                        </x-dialog.header>
                                                        <div class="py-4">
                                                            {{ __('Are you sure you want to remove this item from cart? This action cannot be undone.') }}
                                                        </div>
                                                        <x-dialog.footer>
                                                            <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
                                                            <form method="POST" action="{{ url('remove-from-cart') }}" id="delete-form-'{{ $id }}">
                                                                @csrf
                                                                @method('DELETE')
                                                                <input type="hidden" name="session_key" value="{{ $lastsegment }}">
                                                                <input type="hidden" name="id" value="{{ $id }}">
                                                                <x-button.index type="submit" variant="destructive">{{ __('Yes, Empty') }}</x-button.index>
                                                            </form>
                                                        </x-dialog.footer>
                                                    </x-dialog.content>
                                                </x-dialog>
                                            </div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                                @if(!empty($product->product_tax))
                                                    @php $taxes=\Utility::tax($product->product_tax); @endphp
                                                    {{ __('Tax') }}: 
                                                    @foreach($taxes as $tax)
                                                        {{$tax->name .' ('.$tax->rate .'%)'}}
                                                        @if (!$loop->last)
                                                            ,
                                                        @endif
                                                    @endforeach
                                                @else
                                                    {{ __('No Tax') }}
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="bg-gray-50 dark:bg-gray-800/50 px-3 py-2 flex items-center justify-between">
                                        <div class="flex items-center space-x-1">
                                            <button class="p-1 rounded-md bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors minus">
                                                <x-icons name="minus" class="h-3 w-3" />
                                            </button>
                                            <input type="number" step="1" min="1" name="quantity"
                                                   title="{{ __('Quantity') }}" 
                                                   class="w-10 text-center border border-gray-200 dark:border-gray-600 dark:bg-gray-700 focus:ring-1 focus:ring-primary focus:border-primary rounded-md p-0 h-6 text-sm input-number" 
                                                   data-url="{{ url('update-cart/') }}" 
                                                   data-id="{{ $id }}" 
                                                   value="{{ $details['quantity'] }}">
                                            <button class="p-1 rounded-md bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors plus">
                                                <x-icons name="plus" class="h-3 w-3" />
                                            </button>
                                        </div>
                                        <div class="flex items-center space-x-3">
                                            <span class="text-xs text-gray-500 dark:text-gray-400">
                                                @if($details['variant_id'] <= 0)
                                                    {{ \App\Models\Utility::priceFormat($details['price']) }} x {{ $details['quantity'] }}
                                                @else
                                                    {{ \App\Models\Utility::priceFormat($details['variant_price']) }} x {{ $details['quantity'] }}
                                                @endif
                                            </span>
                                            <span class="font-medium subtotal">
                                                @if($details['variant_id'] <= 0)
                                                    {{ \App\Models\Utility::priceFormat($details['subtotal']) }}
                                                @else
                                                    {{ \App\Models\Utility::priceFormat($details['variant_subtotal']) }}
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    @endif
                </div>
                
                @if(!session($lastsegment) || empty(session($lastsegment)) || count(session($lastsegment)) == 0)
                    <!-- Empty cart message (shown by default) -->
                    <div id="empty-cart-message" class="text-center py-8">
                        <div class="inline-flex rounded-full bg-gray-100 dark:bg-gray-700 p-4 mb-4">
                            <x-icons name="shopping-cart" class="h-6 w-6 text-gray-500" />
                        </div>
                        <h3 class="text-lg font-medium mb-1">{{ __('Your cart is empty') }}</h3>
                        <p class="text-gray-500 dark:text-gray-400 text-sm">{{ __('Add products to your cart to begin checkout') }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Totals and Checkout -->
        <div class="border-t dark:border-gray-700 p-4 bg-gray-50 dark:bg-gray-800/50">
            <!-- Discount -->
            <div class="flex items-center justify-between mb-2 text-gray-600 dark:text-gray-400">
                <span class="text-sm">{{ __('Discount') }}:</span>
                <input
                    type="number"
                    min="0"
                    value="0"
                    name="discount"
                    class="w-24 text-right rounded-md border border-gray-300 dark:border-gray-600 dark:bg-gray-700 focus:outline-none focus:border-primary py-1.5 px-3 discount"
                    placeholder="0" />
                {{ Form::hidden('discount_hidden', '',['id' => 'discount_hidden']) }}
            </div>

            <!-- Subtotal -->
            <div class="flex items-center justify-between mb-2 text-gray-600 dark:text-gray-400">
                <span class="text-sm">{{ __('Subtotal') }}:</span>
                <span class="text-sm font-medium subtotal_price" id="displaytotal">{{ \App\Models\Utility::priceFormat($total) }}</span>
            </div>

            <!-- Tax -->
            {{-- <div class="flex items-center justify-between mb-2 text-gray-600 dark:text-gray-400">
                <span class="text-sm">{{ __('Tax') }}:</span>
                <span class="text-sm font-medium" id="totaltax">{{ \App\Models\Utility::priceFormat(0) }}</span>
            </div> --}}

            <!-- Total -->
            <div class="flex items-center justify-between mb-4 pt-3 border-t dark:border-gray-700">
                <span class="text-base font-bold">{{ __('Total') }}:</span>
                <span class="text-lg font-bold text-primary totalamount">{{ \App\Models\Utility::priceFormat($total) }}</span>
            </div>

            <!-- Action Buttons -->
            <div class="grid grid-cols-2 gap-3" id="btn-pur">
                <x-dialog>
                    <x-dialog.trigger>
                        <x-tooltip.index class="w-full">
                            <x-tooltip.trigger class="w-full">
                                <x-button.index variant="outline" class="w-full hover:bg-red-50 hover:text-red-600 hover:border-red-200 dark:hover:bg-red-900/20 dark:hover:text-red-400 dark:hover:border-red-800 transition-colors bs-pass-para">
                                    <x-icons name="trash" class="w-4 h-4" />
                                    {{ __('Empty Cart') }}
                                </x-button.index>
                            </x-tooltip.trigger>
                            <x-tooltip.content>{{ __('Empty Cart') }}</x-tooltip.content>
                        </x-tooltip.index>
                    </x-dialog.trigger>
                    <x-dialog.content>
                        <x-dialog.header>
                            <x-dialog.title>{{ __('Confirm Empty Cart') }}</x-dialog.title>
                        </x-dialog.header>
                        <div class="py-4">
                            {{ __('Are you sure you want to empty cart? This action cannot be undone.') }}
                        </div>
                        <x-dialog.footer>
                            <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
                            <form method="POST" action="{{ url('empty-cart') }}" id="delete-form-emptycart">
                                @csrf
                                <input type="hidden" name="session_key" value="{{ $lastsegment }}" id="empty_cart">
                                <x-button.index type="submit" variant="destructive">{{ __('Yes, Empty') }}</x-button.index>
                            </form>
                        </x-dialog.footer>
                    </x-dialog.content>
                </x-dialog>
                
                @can('Create Pos')
                    <x-dialog>
                        <x-dialog.trigger>
                            @if(session($lastsegment) && !empty(session($lastsegment)) && count(session($lastsegment)) > 0)
                                <x-button.index type="button" variant="default" id="pos-pay-now" class="w-full bg-primary hover:bg-primary/90 shadow-sm" >
                                    <x-icons name="credit-card" class="h-4 w-4 mr-2" />
                                    {{ __('Pay Now') }}
                                </x-button.index>
                            @else
                                <x-button.index type="button" variant="default" id="pos-pay-now" class="w-full bg-primary hover:bg-primary/90 shadow-sm" disabled >
                                    <x-icons name="credit-card" class="h-4 w-4 mr-2" />
                                    {{ __('Pay Now') }}
                                </x-button.index>
                            @endif
                        </x-dialog.trigger>
                        <x-dialog.content size="lg">
                            <x-dialog.header>
                                <x-dialog.title>{{ __('POS Invoice') }}</x-dialog.title>
                            </x-dialog.header>
                            <div id="pos-invoice-content" class="py-4">
                                <!-- Invoice content will be loaded here via AJAX -->
                            </div>
                        </x-dialog.content>
                    </x-dialog>
                @endcan
            </div>
        </div>

        <x-dialog>
            <x-dialog.trigger class="hidden">
                <x-button.index type="button" variant="default" id="print-receipt">
                    <x-icons name="credit-card" class="h-4 w-4 mr-2"/>
                    {{ __('Cash Payment') }}
                </x-button.index>
            </x-dialog.trigger>
            <x-dialog.content size="sm" class="overflow-y-auto h-[900px]">
                <x-dialog.header>
                    <x-dialog.title>{{ __('Print Receipt') }}</x-dialog.title>
                </x-dialog.header>
                <div id="print-receipt-content" class="py-4">
                    <!-- Print content will be loaded here -->
                </div>
            </x-dialog.content>
        </x-dialog>

    </div>
</div>
@endsection
@push('script-page')

    <script>

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $( document ).ready(function() {

            $( "#vc_name_hidden" ).val($('.customer_select').val());
            $( "#discount_hidden").val($('.discount').val());

            $(function () {
                getProductCategories();

            });

            if ($('#searchproduct').length > 0) {
                var url = $('#searchproduct').data('url');
                var store_id = $( "#store_id" ).val();
                searchProducts(url,'','0',store_id);
            }


            {{--  $( '#warehouse' ).change(function() {
            var ware_id = $( "#warehouse" ).val();
                searchProducts(url,'','0',ware_id);
            });  --}}
            $( '.customer_select' ).change(function() {
                $( "#vc_name_hidden" ).val($(this).val());
            });
            document.addEventListener('input', function(e) {
                if (e.target.closest('.customer_select')) {
                    $('#vc_name_hidden').val(e.detail);
                    console.log('Selected Customer ID:', e.detail);
                }
            });


            $(document).on('click', '#clearinput', function (e) {
                var IDs = [];
                $(this).closest('div').find("input").each(function () {
                    IDs.push('#' + this.id);
                });
                $(IDs.toString()).val('');
            });


            $(document).on('keyup', 'input#searchproduct', function () {
                var url = $(this).data('url');
                var value = this.value;
                var cat = $('.cat-active').children().data('cat-id');
                var store_id = $( "#store_id" ).val();
                searchProducts(url, value,cat,store_id);
            });


            function searchProducts(url, value,cat_id,store_id = '0') {
                var session_key = $('#empty_cart').val();
                $.ajax({
                    type: 'GET',
                    url: url,
                    data: {
                        'search': value,
                        'cat_id': cat_id,
                        'store_id' : store_id,
                        'session_key': session_key
                    },
                    success: function (data) {
                        $('#product-listing').html(data);
                    }
                });
            }

            function getProductCategories() {
                $.ajax({
                    type: 'GET',
                    url: '{{ route('product.categories') }}',
                    success: function (data) {

                        $('#categories-listing').html(data);
                    }
                });
            }

            $(document).on('click', '.toacart', function () {

                var sum = 0
                $.ajax({
                    url: $(this).data('url'),

                    success: function (data) {

                        if (data.code == '200') {

                            $('#displaytotal').text(addCommas(data.product.subtotal));
                            $('.totalamount').text(addCommas(data.product.subtotal));

                            if ('carttotal' in data) {
                                $.each(data.carttotal, function (key, value) {
                                    // $('#product-id-' + value.id + ' .subtotal').text(addCommas(value.subtotal));
                                    // sum += value.subtotal;
                                    if(value.variant_id == 0){
                                        $('#product-id-' + value.id + ' .subtotal').text(addCommas(value.subtotal));
                                        sum += value.subtotal;
                                    }else{
                                        $('#product-variant-id-' + value.variant_id + ' .subtotal').text(addCommas(value.variant_subtotal));
                                        sum += value.variant_subtotal;
                                    }
                                });
                                $('#displaytotal').text(addCommas(sum));

                                $('.totalamount').text(addCommas(sum));

                        $('.discount').val('');
                            }

                            $('#cart-items').append(data.carthtml);
                            $('#empty-cart-message').addClass('hidden');
                            $('#cart-items #product-id-' + data.product.id + ' input[name="quantity"]').val(data.product.quantity);
                            $('#btn-pur button').removeAttr('disabled');
                            updateCartCount();

                            }
                    },
                    error: function (data) {
                        data = data.responseJSON;
                        show_toastr('{{ __("Error") }}', data.error, 'error');
                    }
                });
            });

            $(document).on('change keyup', '#cart-items input[name="quantity"]', function (e) {

                e.preventDefault();
                var ele = $(this);
                var sum = 0;
                var quantity = ele.val();
                var discount = $('.discount').val();
                var session_key = $('#empty_cart').val();
                if(quantity != null && quantity != 0){
                    $.ajax({
                        url: ele.data('url'),
                        method: "patch",
                        data: {
                            id: ele.attr("data-id"),
                            quantity: quantity,
                            discount:discount,
                            session_key: session_key
                        },
                        success: function (data) {

                            if (data.code == '200') {

                                if (quantity == 0) {
                                    ele.closest(".bg-white").hide(250, function () {
                                        ele.closest(".bg-white").remove();
                                        updateCartCount();
                                        if ($('#cart-items').children().length === 0) {
                                            $('#empty-cart-message').removeClass('hidden');
                                            $('#btn-pur button').attr('disabled', 'disabled');
                                        }
                                    });
                                }

                                $.each(data.product, function (key, value) {
                                    // sum += value.subtotal;
                                    // $('#product-id-' + value.id + ' .subtotal').text(addCommas(value.subtotal));
                                    if(value.variant_id == 0){
                                        $('#product-id-' + value.id + ' .subtotal').text(addCommas(value.subtotal));
                                        sum += value.subtotal;
                                    }else{
                                        $('#product-variant-id-' + value.variant_id + ' .subtotal').text(addCommas(value.variant_subtotal));
                                        sum += value.variant_subtotal;
                                    }
                                });

                                $('#displaytotal').text(addCommas(sum));
                                if(discount <= sum){
                                    $('.totalamount').text(data.discount);
                                }
                                else{
                                    $('.totalamount').text(addCommas(0));
                                }
                            }
                        },
                        error: function (data) {
                            data = data.responseJSON;
                            show_toastr('{{ __("Error") }}', data.error, 'error');
                        }
                    });
                }
            });

            $(document).on('click', '.remove-from-cart', function (e) {
                e.preventDefault();

                var ele = $(this);
                var sum = 0;

                if (confirm('{{ __("Are you sure?") }}')) {
                    ele.closest(".row").hide(250, function () {
                        ele.closest(".row").parent().parent().remove();
                    });
                    if (ele.closest(".row").is(":last-child")) {
                        $('#btn-pur button').attr('disabled', 'disabled');
                        $('.btn-empty button').removeClass('btn-clear-cart');
                    }
                    $.ajax({
                        url: ele.data('url'),
                        method: "DELETE",
                        data: {
                            id: ele.attr("data-id"),

                        },
                        success: function (data) {
                            if (data.code == '200') {

                                $.each(data.product, function (key, value) {
                                    sum += value.subtotal;
                                    $('#product-id-' + value.id + ' .subtotal').text(addCommas(value.subtotal));
                                });

                                $('#displaytotal').text(addCommas(sum));

                                show_toastr('success', data.success, 'success')
                            }
                        },
                        error: function (data) {
                            data = data.responseJSON;
                            show_toastr('{{ __("Error") }}', data.error, 'error');
                        }
                    });
                }
            });

            $(document).on('click', '.btn-clear-cart', function (e) {
                e.preventDefault();

                if (confirm('{{ __("Remove all items from cart?") }}')) {

                    $.ajax({
                        url: $(this).data('url'),
                        data: {
                            session_key: session_key
                        },
                        success: function (data) {
                            location.reload();
                        },
                        error: function (data) {
                            data = data.responseJSON;
                            show_toastr('{{ __("Error") }}', data.error, 'error');
                        }
                    });
                }
            });

            $(document).on('click', '.btn-done-payment', function (e) {
                e.preventDefault();
                var ele = $(this);

                $.ajax({
                    url: ele.data('url'),

                    method: 'GET',
                    data: {
                        vc_name: $('#vc_name_hidden').val(),
                        warehouse_name: $('#warehouse_name_hidden').val(),
                        discount : $('#discount_hidden').val(),
                    },
                    beforeSend: function () {
                        ele.remove();
                    },
                    success: function (data) {

                        if (data.code == 200) {
                            show_toastr('success', data.success, 'success')
                        }

                    },
                    error: function (data) {
                        data = data.responseJSON;
                        show_toastr('{{ __("Error") }}', data.error, 'error');
                    }

                });

            });

            $(document).on('click', '.category-select', function (e) {
                var cat = $(this).data('cat-id');
                var white = 'text-white';
                var dark = 'text-dark';
                $('.category-select').removeClass(['bg-primary', 'text-white']).addClass('bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors').removeAttr('style');
                $(this).addClass(['bg-primary', 'text-white']);
                // $('.category-select').parent().removeClass('cat-active');
                // $('.category-select').find('.card-title').removeClass('text-white').addClass('text-dark');
                // $('.category-select').find('.card-title').parent().removeClass('text-white').addClass('text-dark');
                $(this).find('.card-title').removeClass('text-dark').addClass('text-white');
                $(this).find('.card-title').parent().removeClass('text-dark').addClass('text-white');
                $(this).parent().addClass('cat-active');
                var url = '{{ route('search.products') }}'
                var store_id=$('#store_id').val();
                searchProducts(url,'',cat,store_id);
            });

            $(document).on('change keyup', '.discount', function () {

                var discount = $('.discount').val();
                var total = $('#displaytotal').text();
                var maintotal = parseFloat(total.replace("$","").replace(",",""))
                if(discount <= maintotal){
                    $( "#discount_hidden" ).val(discount);
                }else{
                    $( "#discount_hidden" ).val(maintotal);
                }
                $.ajax({
                    url: "{{route('cartdiscount')}}",
                    method: 'POST',
                    data: {discount: discount,},
                    success: function (data)
                    {
                        if(discount <= maintotal){
                            $('.totalamount').text(data.total);
                        }else{
                            $('.totalamount').text(addCommas(0));
                        }
                    },
                    error: function (data) {
                        data = data.responseJSON;
                        show_toastr('{{ __("Error") }}', data.error, 'error');
                    }
                });


                var price = {{$total}}
                var total_amount = price-discount;
                $('.totalamount').text(total_amount);


            });

        });


        // Product Variant script
        $(document).on('change', '.variant-selection', function() {
            var $wrapper = $(this).closest('.variant');
            var variants = [];

            $wrapper.find('.variant-selection').each(function() {
                if (this.value && this.value !== '0') {
                    variants.push(this.value);
                }
            });

            if (variants.length > 0) {
                $.ajax({
                    url: '{{ route('get.products.variant.quantity') }}',
                    data: {
                        "_token": $('meta[name="csrf-token"]').attr('content'),
                        variants: variants.join(' : '),
                        product_id: $wrapper.find('#product_id').val()
                    },
                    success: function(data) {
                        if (data.variant_id == 0) {
                            $wrapper.find('.variation_price1').html('{{ __('Please Select Variants') }}');
                            $wrapper.find('.variant_qty').html('{{ __('QTY') }}');
                        } else {
                            $wrapper.find('.variation_price1').html('{{ __('Price') }} : ' + data.price);
                            $wrapper.find('.variant_qty').html('{{ __('QTY') }} : ' + data.quantity);
                            $wrapper.find('#variant_id').val(data.variant_id);
                            if (data.quantity == 0) {
                                $wrapper.find('.variant_qty').html('{{ __('Out Of Stock') }}').css('color', 'rgb(253 58 110)');
                            }
                        }
                    }
                });
            } else {
                $wrapper.find('.variation_price1').html('{{ __('Please Select Variants') }}');
                $wrapper.find('.variant_qty').html('{{ __('QTY') }}');
            }
        });
        // $(document).on('change', '.variant-selection', function() {
        //     console.log("Asd");
        //         var variants = [];
        //         $(".variant-selection").each(function(index, element) {
        //             if (element.value != '' && element.value != undefined) {
        //                 var el_val = element.value;
        //                 variants.push(el_val);
        //             }
        //         });
                
        //         if (variants.length > 0) {

        //             $.ajax({
        //                 url: '{{ route('get.products.variant.quantity') }}',
        //                 data: {
        //                     "_token": $('meta[name="csrf-token"]').attr('content'),
        //                     variants: variants.join(' : '),
        //                     product_id: $('#product_id').val()
        //                 },

        //                 success: function(data) {
        //                     if (data.variant_id == 0) {
        //                         $('.variant_stock1').addClass('d-none');
        //                         $('.variation_price1').html("@lang('Please Select Variants')");
        //                         // $('#variant_qty').val('0');
        //                     } else {
        //                         var qty = "@lang('Price') : "  + data.price;
        //                         var amount = "@lang('QTY') : " + data.quantity;
        //                         $('.variation_price1').html(qty);
        //                         $('#variant_id').val(data.variant_id);
        //                         // $('#variant_qty').val(data.quantity);
        //                         $('.variant_qty').html(amount);
        //                         $('.variant_stock1').removeClass('d-none');
        //                         if (data.quantity != 0) {
        //                             $('.variant_stock1').html("@lang('In Stock')");
        //                             $(".variant_stock1").css({
        //                                 "backgroundColor": "#C2FFA5",
        //                                 "color": "#58A336"
        //                             });
        //                         } else {
        //                             $(".variant_qty").css({
        //                                 // "backgroundColor": "#FFA5A5",
        //                                 "color": "rgb(253 58 110)"
        //                             });
        //                             $('.variant_qty').html("@lang('Out Of Stock')");
        //                         }
        //                     }
        //                 }
        //             });
        //         }
        //     });


        $(document).on('click', '.toacartvariant', function () {
            var $wrapper = $(this).closest('.variant');
            var sum = 0;
            var id = $(this).data('id');
            var session_key = "{{ $lastsegment }}";
            var variants = [];

            $wrapper.find(".variant-selection").each(function(index, element) {
                variants.push(element.value);
            });

            if (jQuery.inArray('0', variants) != -1) {
                show_toastr('Error', "{{ __('Please select all option.') }}", 'error');
                return false;
            }

            var variation_ids = $wrapper.find('#variant_id').val();

            $.ajax({
                url: '{{ route('addToCartVariant', ['__product_id', 'session_key', 'variation_id']) }}'
                    .replace('__product_id', id)
                    .replace('session_key', session_key)
                    .replace('variation_id', variation_ids ?? 0),
                data: {
                    "_token": "{{ csrf_token() }}",
                    variants: variants.join(' : '),
                },
                success: function (data) {
                    if (data.code == '200') {
                        $('#displaytotal').text(addCommas(data.product.variant_subtotal));
                        $('.totalamount').text(addCommas(data.product.variant_subtotal));

                        if ('carttotal' in data) {
                            $.each(data.carttotal, function (key, value) {
                                if(value.variant_id == 0){
                                    $('#product-id-' + value.id + ' .subtotal').text(addCommas(value.subtotal));
                                    sum += value.subtotal;
                                } else {
                                    $('#product-variant-id-' + value.variant_id + ' .subtotal').text(addCommas(value.variant_subtotal));
                                    sum += value.variant_subtotal;
                                }
                            });

                            $('#displaytotal').text(addCommas(sum));
                            $('.totalamount').text(addCommas(sum));
                            $('.discount').val('');
                        }

                        $('#cart-items').append(data.carthtml);
                        $('#empty-cart-message').addClass('hidden');
                        $('#cart-items #product-variant-id-' + data.product.variant_id + ' input[name="quantity"]').val(data.product.quantity);
                        $('#btn-pur button').removeAttr('disabled');
                        updateCartCount();
                    }
                },
                error: function (data) {
                    data = data.responseJSON;
                    show_toastr('{{ __("Error") }}', data.error, 'error');
                }
            });
        });

        $(document).on('click', '.add_to_cart_variant', function () {
            $('body').trigger('click');
        });

        // Add commas function for price formatting
        function addCommas(num) {
            var number = parseFloat(num).toFixed(2).replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1,');
            return ((site_currency_symbol_position == "pre") ? site_currency_symbol : '') + number + ((site_currency_symbol_position == "post") ? site_currency_symbol : '');    
        }
        // Confirm delete function for cart items
        function confirmDelete(formId) {
            if (confirm('{{ __('Are you sure you want to remove this item from cart?') }}')) {
                document.getElementById(formId).submit();
            }
        }

        // Update cart count function
        function updateCartCount() {
            const cartItems = document.getElementById('cart-items');
            const count = cartItems.children.length;
            document.getElementById('cart-count').textContent = count + (count === 1 ? ' item' : ' items');
        }

        // Plus/minus button handlers
        $(document).on('click', '.plus', function() {
            const input = $(this).siblings('input[name="quantity"]');
            let quantity = parseInt(input.val()) + 1;
            input.val(quantity).trigger('change');
        });

        $(document).on('click', '.minus', function() {
            const input = $(this).siblings('input[name="quantity"]');
            let quantity = Math.max(1, parseInt(input.val()) - 1);
            input.val(quantity).trigger('change');
        });

        // Load invoice when Pay Now clicked
        $(document).on('click', '#pos-pay-now', function() {
            $.ajax({
                url: '{{ route('pos.create') }}',
                method: 'GET',
                data: {
                    vc_name: $('#vc_name_hidden').val(),
                    store_id: $('#store_id').val(),
                    discount: $('#discount_hidden').val(),
                    price: $('.totalamount').text(),
                },
                success: function(data) {
                    $('#pos-invoice-content').html(data);
                }
            });
        });

        // Handle Cash Payment button click
        // $(document).on('click', '.payment-done-btn', function(e) {
        //     e.preventDefault();
            
        //     // Close current modal
        //     $('body').trigger('click');
            
        //     // Save data and open print modal simultaneously
        //     $.ajax({
        //         url: "{{ route('pos.data.store') }}",
        //         method: 'GET',
        //         data: {
        //             vc_name: $('#vc_name_hidden').val(),
        //             store_id: $('#store_id').val(),
        //             discount: $('#discount_hidden').val(),
        //             price: $('.totalamount').text(),
        //         },
        //         success: function(data) {
        //             if (data.code == 200) {
        //                 show_toastr('success', data.success, 'success');
        //             }
        //         }
        //     });
            
        //     $.ajax({
        //         url: '{{ route('pos.printview') }}',
        //         method: 'GET',
        //         success: function(printData) {
        //             $('body').append('<div id="print-modal" class="fixed inset-0 z-5000 bg-black/50 flex items-center justify-center"><div class="bg-white dark:bg-gray-800 rounded-lg max-w-4xl w-full mx-4 max-h-[90vh] overflow-auto"><div class="p-6">' + printData + '</div></div></div>');
        //         }
        //     });
        // });

        // Handle Cash Payment button click for dialog
        $(document).on('click', '.payment-done-btn', function(e) {
            e.preventDefault();
            
            setTimeout(function() {
                // Save data
                $.ajax({
                    url: "{{ route('pos.data.store') }}",
                    method: 'GET',
                    data: {
                        vc_name: $('#vc_name_hidden').val(),
                        store_id: $('#store_id').val(),
                        discount: $('#discount_hidden').val(),
                        price: $('.totalamount').text(),
                    },
                    success: function(data) {
                        if (data.code == 200) {
                            show_toastr('success', data.success, 'success');
                        }
                    }
                });
                
                $('#print-receipt').trigger('click');
            }, 100);
        });
        $(document).on('click', '#print-receipt', function(e) {
            // Load print content into dialog
            $.ajax({
                url: '{{ route('pos.printview') }}',
                method: 'GET',
                data: {
                    vc_name: $('#vc_name_hidden').val(),
                    store_id: $('#store_id').val(),
                    discount: $('#discount_hidden').val(),
                    price: $('.totalamount').text(),
                },
                success: function(printData) {
                    $('#print-receipt-content').html(printData);
                }
            });
        });

    </script>
    <script>
        var site_currency_symbol_position = '{{ \App\Models\Utility::getValByName('currency_symbol_position') }}';
        var site_currency_symbol = '{{ \App\Models\Store::where('id',\Auth::user()->current_store)->first()->currency }}';
    </script>
@endpush
