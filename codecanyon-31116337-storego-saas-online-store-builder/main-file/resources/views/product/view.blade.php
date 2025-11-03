@extends('layouts-1.admin')

@php
    $pageTitle = $product->name;
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Products'), 'url' => 'product', 'active' => false],
        ['title' => $product->name, 'active' => true]
    ];

    $cover_image_path = \App\Models\Utility::get_file('uploads/is_cover_image/');
    $product_image_path = \App\Models\Utility::get_file('uploads/product_image/');
@endphp

@section('page-buttons')
    @if($product->is_active == 1)
        @can('Edit Products')
            <x-tooltip.index>
                <x-tooltip.trigger>
                    <a href="{{ route('product.edit', $product->id) }}">
                        <x-button.index type="button" variant="outline" class="h-9">
                            <x-icons name="pencil" class="h-4 w-4" />
                            {{ __('Edit') }}
                        </x-button.index>
                    </a>
                </x-tooltip.trigger>
                <x-tooltip.content>
                    {{ __('Edit') }}
                </x-tooltip.content>
            </x-tooltip.index>
        @endcan
    @endif
@endsection

@section('content')
    <div class="container mx-auto">
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="flex justify-center items-center bg-gray-50 rounded-lg p-4">
                    @if (!empty($product->is_cover))
                        <img src="{{ $cover_image_path . (isset($product->is_cover) && !empty($product->is_cover) ? $product->is_cover : 'default.png') }}" alt="Product Image" class="rounded-lg max-h-96 object-contain">
                    @else
                        <img src="{{ asset(Storage::url('uploads/is_cover_image/default.jpg')) }}" alt="Product Image" class="rounded-lg max-h-96 object-contain">
                    @endif
                </div>
                
                <div class="space-y-4">
                    @if(!empty($product->product_category()))
                        <div class="flex flex-wrap gap-2 items-center">
                            @foreach (explode(', ', $product->product_category()) as $category)
                                <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">{{ $category ?? '' }}</span>
                            @endforeach
                        </div>
                    @endif
                    
                    <div class="flex items-center justify-between">
                        <h1 class="text-2xl font-bold">{{ $product->name }}</h1>
                        <span class="text-sm text-gray-500 font-mono">{{ __('SKU') }}: {{ $product->SKU }}</span>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4 py-2 border-y border-gray-100">
                        <div>
                            <div class="text-sm text-gray-500">{{ __('Price') }}</div>
                            <div class="text-xl font-bold text-gray-900 variasion_price">
                                @if ($product->enable_product_variant == 'on')
                                    {{ __('In Variant') }}
                                @else
                                    {{ \App\Models\Utility::priceFormat($product->price) }}
                                @endif
                            </div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">{{ __('Stock') }}</div>
                            @if($product->enable_product_variant =='on')
                                <div class="font-medium text-gray-600">
                                    <span class="variant_qty">{{ __('In Variant') }}</span>
                                </div>
                            @else
                                @if ($product->quantity == 0)
                                    <div class="font-medium text-red-600">
                                        {{ __('Out Of Stock') }}
                                    </div>
                                @else
                                    <div class="font-medium text-green-600">
                                        {{ $product->quantity }}
                                        {{ __('available') }}
                                    </div>
                                @endif
                            @endif
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">{{ __('Rating') }}</div>
                            <div class="flex items-center">
                                <div class="flex items-center">
                                    <x-radio.index name="rate" id="rate" value="{{ $product->product_rating() }}">
                                        <x-radio.star value="1" maxStars="5" color="yellow" size="sm" readonly></x-radio.star>
                                    </x-radio.index>
                                </div>
                                <span class="ml-1 text-sm text-gray-600">({{ $user_count }} {{ __('reviews') }})</span>
                            </div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">{{ __('Status') }}</div>
                            @if ($product->product_display == 'on')
                                <div class="font-medium text-blue-600">
                                    {{ __('Published') }}
                                </div>
                            @else
                                <div class="font-medium text-red-600">
                                    {{ __('Unpublished') }}
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="pt-4">
                        <h3 class="text-lg font-semibold mb-2">{{ __('Description') }}</h3>
                        <div class="text-gray-700">
                            {!! $product->description !!}
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-4 pt-6 border-t border-gray-100">
                        <div class="flex items-center text-sm text-gray-500">
                            <x-icons name="calendar" class="h-4 w-4 mr-1" />
                            <span>{{ __('Created At') }} : {{ \App\Models\Utility::dateFormat($product->created_at) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6 h-full">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold">{{ __('Product Specifications') }}</h2>
                </div>
                <div class="text-gray-700">
                    {!! $product->specification !!}
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6 h-full">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold">{{ __('Product Details') }}</h2>
                </div>
                <div class="text-gray-700">
                    {!! $product->detail !!}
                </div>
            </div>
            
            @if ((!empty($product->custom_field_1) && !empty($product->custom_value_1)) || (!empty($product->custom_field_2) && !empty($product->custom_value_2)) || (!empty($product->custom_field_3) && !empty($product->custom_value_3)) || (!empty($product->custom_field_4) && !empty($product->custom_value_4)))
                <div class="bg-white rounded-lg shadow-md p-6 h-full">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-bold">{{ __('Custom Fields') }}</h2>
                    </div>
                    <div class="space-y-4">
                        @if (!empty($product->custom_field_1) && !empty($product->custom_value_1))
                            <div class="rounded-md border border-gray-200 p-3 hover:bg-gray-50 transition-colors">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium">{{ $product->custom_field_1 }}</span>
                                </div>
                                <div class="mt-2">
                                    <span class="text-sm text-gray-700">{{ $product->custom_value_1 }}</span>
                                </div>
                            </div>
                        @endif
                        @if (!empty($product->custom_field_2) && !empty($product->custom_value_2))
                            <div class="rounded-md border border-gray-200 p-3 hover:bg-gray-50 transition-colors">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium">{{ $product->custom_field_2 }}</span>
                                </div>
                                <div class="mt-2">
                                    <span class="text-sm text-gray-700">{{ $product->custom_value_2 }}</span>
                                </div>
                            </div>
                        @endif
                        @if (!empty($product->custom_field_3) && !empty($product->custom_value_3))
                            <div class="rounded-md border border-gray-200 p-3 hover:bg-gray-50 transition-colors">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium">{{ $product->custom_field_3 }}</span>
                                </div>
                                <div class="mt-2">
                                    <span class="text-sm text-gray-700">{{ $product->custom_value_3 }}</span>
                                </div>
                            </div>
                        @endif
                        @if (!empty($product->custom_field_4) && !empty($product->custom_value_4))
                            <div class="rounded-md border border-gray-200 p-3 hover:bg-gray-50 transition-colors">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium">{{ $product->custom_field_4 }}</span>
                                </div>
                                <div class="mt-2">
                                    <span class="text-sm text-gray-700">{{ $product->custom_value_4 }}</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6 h-full flex flex-col">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold">{{ __('Product Gallery') }}</h2>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    @foreach ($product_image as $key => $p_image)
                        <div class="overflow-hidden rounded-lg border border-gray-200 group relative">
                            @if (!empty($product_image[$key]->product_images))
                                <img src="{{ $product_image_path . (isset($product_image[$key]->product_images) && !empty($product_image[$key]->product_images) ? $product_image[$key]->product_images : 'is_cover_image.png') }}" alt="Product Image" class="w-full h-32 object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                                <img src="{{ $product_image_path . (isset($product_image[$key]->product_images) && !empty($product_image[$key]->product_images) ? $product_image[$key]->product_images : 'is_cover_image.png') }}" alt="Product Image" class="w-full h-32 object-cover group-hover:scale-105 transition-transform duration-300">
                            @endif
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-1">
                                <x-tooltip.index>
                                    <x-tooltip.trigger>
                                        <a href="{{ $product_image_path . (isset($product_image[$key]->product_images) && !empty($product_image[$key]->product_images) ? $product_image[$key]->product_images : 'is_cover_image.png') }}"
                                            target="_blank">
                                            <x-button.index type="button" variant="outline" size="sm">
                                                <x-icons name="eye" class="h-4 w-4" />
                                            </x-button.index>
                                        </a>
                                    </x-tooltip.trigger>
                                    <x-tooltip.content>
                                        {{ __('view') }}
                                    </x-tooltip.content>
                                </x-tooltip.index>
                                @can('Delete Products')
                                    <x-dialog>
                                        <x-dialog.trigger>
                                            <x-tooltip.index>
                                                <x-tooltip.trigger>
                                                    <x-button.index type="button" variant="outline" class="text-red-600 hover:text-red-800" size="sm">
                                                        <x-icons name="trash" class="w-4 h-4" />
                                                    </x-button.index>
                                                </x-tooltip.trigger>
                                                <x-tooltip.content>{{ __('Delete') }}</x-tooltip.content>
                                            </x-tooltip.index>
                                        </x-dialog.trigger>
                                        <x-dialog.content>
                                            <x-dialog.header>
                                                <x-dialog.title>{{ __('Confirm Deletion') }}</x-dialog.title>
                                            </x-dialog.header>
                                            <div class="py-4">
                                                {{ __('Are you sure you want to delete this product image? This action cannot be undone.') }}
                                            </div>
                                            <x-dialog.footer>
                                                <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
                                                <form method="POST" action="{{ route('products.file.delete', $p_image->id) }}" id="delete-form-{{ $p_image->id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <x-button.index type="submit" variant="destructive">{{ __('Yes, Delete') }}</x-button.index>
                                                </form>
                                            </x-dialog.footer>
                                        </x-dialog.content>
                                    </x-dialog>
                                @endcan
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6 h-full flex flex-col">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold">{{ __('Customer Reviews') }}</h2>
                    <div class="flex items-center gap-2">
                        @can('Create Ratting')
                            <x-dialog>
                                <x-dialog.trigger>
                                    <x-tooltip.index>
                                        <x-tooltip.trigger>
                                            <x-button.index type="button" size="sm">
                                                <x-icons name="plus" class="w-4 h-4" />
                                                {{ __('Add Review') }}
                                            </x-button.index>
                                        </x-tooltip.trigger>
                                        <x-tooltip.content>
                                            {{ __('Add Review') }}
                                        </x-tooltip.content>
                                    </x-tooltip.index>
                                </x-dialog.trigger>
                                @component('rating.create', ['slug' => $store->slug, 'id' => $product->id])
                                @endcomponent
                            </x-dialog>
                        @endcan
                    </div>
                </div>
                
                <div class="space-y-4 overflow-y-auto overflow-x-hidden max-h-[400px] pr-1">
                    @foreach ($product_ratings as $product_key => $product_rating)
                        <div class="border-b border-gray-200 pb-4 last:border-0 last:pb-0 hover:bg-gray-50 rounded-lg p-3 -mx-3">
                            <div class="flex justify-between items-start">
                                <div>
                                    <div class="flex items-center mb-1">
                                        <x-radio.index name="rate" id="rate" value="{{ $product_rating->ratting }}">
                                            <x-radio.star value="1" maxStars="5" color="yellow" size="sm" readonly></x-radio.star>
                                        </x-radio.index>
                                    </div>
                                    <h3 class="text-lg font-semibold">{{ $product_rating->title }}</h3>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <x-tooltip.index>
                                        <x-tooltip.trigger>
                                            <x-switch name="rating_view" id="enable_rating{{ $product_key }}" class="rating_view" data-id="{{ $product_rating['id'] }}" :checked="$product_rating->rating_view == 'on'" />
                                        </x-tooltip.trigger>
                                        <x-tooltip.content side="bottom">
                                            {{ __('Enable/Disable') }}
                                        </x-tooltip.content>
                                    </x-tooltip.index>

                                    @can('Edit Ratting')
                                        <x-dialog>
                                            <x-dialog.trigger>
                                                <x-tooltip.index>
                                                    <x-tooltip.trigger>
                                                        <x-button.index type="button" variant="ghost" class="!px-1" size="sm">
                                                            <x-icons name="pencil" class="w-4 h-4" />
                                                        </x-button.index>
                                                    </x-tooltip.trigger>
                                                    <x-tooltip.content side="bottom">
                                                        {{ __('Edit') }}
                                                    </x-tooltip.content>
                                                </x-tooltip.index>
                                            </x-dialog.trigger>
                                            @component('rating.edit', ['rating' => $product_rating])
                                            @endcomponent
                                        </x-dialog>
                                    @endcan
                                    @can('Delete Ratting')
                                        <x-dialog>
                                            <x-dialog.trigger>
                                                <x-tooltip.index>
                                                    <x-tooltip.trigger>
                                                        <x-button.index type="button" variant="ghost" class="text-red-600 hover:text-red-800 !px-1" size="sm">
                                                            <x-icons name="trash" class="w-4 h-4" />
                                                        </x-button.index>
                                                    </x-tooltip.trigger>
                                                    <x-tooltip.content side="left">{{ __('Delete') }}</x-tooltip.content>
                                                </x-tooltip.index>
                                            </x-dialog.trigger>
                                            <x-dialog.content>
                                                <x-dialog.header>
                                                    <x-dialog.title>{{ __('Confirm Deletion') }}</x-dialog.title>
                                                </x-dialog.header>
                                                <div class="py-4">
                                                    {{ __('Are you sure you want to delete this review? This action cannot be undone.') }}
                                                </div>
                                                <x-dialog.footer>
                                                    <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
                                                    <form method="POST" action="{{ route('rating.destroy', $product_rating->id) }}" id="delete-form-{{ $product_rating->id }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <x-button.index type="submit" variant="destructive">{{ __('Yes, Delete') }}</x-button.index>
                                                    </form>
                                                </x-dialog.footer>
                                            </x-dialog.content>
                                        </x-dialog>
                                    @endcan
                                </div>
                            </div>
                            <div class="flex justify-between items-center mt-1">
                                <span class="text-sm text-gray-500">{{ __('by Customer') }} {{ $product_rating->name }} • {{ $product_rating->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="mt-2 text-gray-700">
                                {{ $product_rating->description }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <h2 class="text-xl font-bold">{{ __('Express Checkout') }}</h2>
                    <span class="text-xs text-gray-500">{{ __('Note: Create Express Checkout Url For Direct Add To Cart') }}</span>
                </div>
                @can('Create Ratting')
                    <x-dialog>
                        <x-dialog.trigger>
                            <x-tooltip.index>
                                <x-tooltip.trigger>
                                    <x-button.index type="button" size="sm">
                                        <x-icons name="plus" class="w-4 h-4" />
                                        {{ __('Generate New Link') }}
                                    </x-button.index>
                                </x-tooltip.trigger>
                                <x-tooltip.content>
                                    {{ __('Generate New Link') }}
                                </x-tooltip.content>
                            </x-tooltip.index>
                        </x-dialog.trigger>
                        @component('product.expresscheckout.create', ['product' => $product, 'product_variant' => $product_variant])
                        @endcomponent
                    </x-dialog>
                @endcan
            </div>
            <div class="overflow-x-auto rounded-lg border">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Name') }}</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Quantity') }}</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Variant') }}</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('URL') }}</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @if(count($expresscheckout) > 0)
                            @foreach($expresscheckout as $key => $value)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ optional($value->product)->name ?? '-' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $value->quantity }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ isset($value->variant_name) && !empty($value->variant_name) ? $value->variant_name : '-' }}</div>
                                    </td>
                                    @php
                                        if ($store['enable_storelink'] == 'on') {
                                            $app_url = trim(env('APP_URL'), '/');
                                            $url = $app_url . '/' . $value->url;
                                        } else if ($store['enable_domain'] == 'on') {
                                            $url = 'https://' . $store['domains'] . '/' . $value->url;
                                        } else {
                                            $url = 'https://' . $store['subdomain'] . '/' . $value->url;
                                        }
                                    @endphp
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <div class="flex items-center">
                                            <input type="text" value="{{ $url }}" id="myInput_{{ $key }}" class="form-control sr-only theme-link" readonly="">
                                            <x-tooltip.index>
                                                <x-tooltip.trigger>
                                                    <a href="javascript:void(0);" class="cp_store_link"  onclick="myStoreFunction('myInput_{{ $key }}')">
                                                        <x-button.index type="button" variant="outline" size="sm">
                                                            <x-icons name="copy" class="w-3.5 h-3.5" />
                                                            {{ __('Express Checkout Link') }}
                                                        </x-button.index>
                                                    </a>
                                                </x-tooltip.trigger>
                                                <x-tooltip.content>
                                                    {{ __('Click to copy checkout link') }}
                                                </x-tooltip.content>
                                            </x-tooltip.index>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex justify-end space-x-2">
                                            <x-dialog>
                                                <x-dialog.trigger>
                                                    <x-tooltip.index>
                                                        <x-tooltip.trigger>
                                                            <x-button.index size="sm">
                                                                <x-icons name="pencil" class="w-4 h-4" />
                                                            </x-button.index>
                                                        </x-tooltip.trigger>
                                                        <x-tooltip.content>
                                                            {{ __('Edit') }}
                                                        </x-tooltip.content>
                                                    </x-tooltip.index>
                                                </x-dialog.trigger>
                                                @component('product.expresscheckout.edit', ['product' => $product, 'product_variant' => $product_variant, 'expresscheckout' => $value])
                                                @endcomponent
                                            </x-dialog>

                                            <x-dialog>
                                                <x-dialog.trigger>
                                                    <x-tooltip.index>
                                                        <x-tooltip.trigger>
                                                            <x-button.index type="button" variant="destructive" size="sm">
                                                                <x-icons name="trash" class="w-4 h-4" />
                                                            </x-button.index>
                                                        </x-tooltip.trigger>
                                                        <x-tooltip.content>{{ __('Delete') }}</x-tooltip.content>
                                                    </x-tooltip.index>
                                                </x-dialog.trigger>
                                                <x-dialog.content>
                                                    <x-dialog.header>
                                                        <x-dialog.title>{{ __('Confirm Deletion') }}</x-dialog.title>
                                                    </x-dialog.header>
                                                    <div class="py-4">
                                                        {{ __('Are you sure you want to delete this express checkout? This action cannot be undone.') }}
                                                    </div>
                                                    <x-dialog.footer>
                                                        <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
                                                        <form method="POST" action="{{ route('expresscheckout.destroy', $value->id) }}" id="delete-form-{{ $value->id }}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <x-button.index type="submit" variant="destructive">{{ __('Yes, Delete') }}</x-button.index>
                                                        </form>
                                                    </x-dialog.footer>
                                                </x-dialog.content>
                                            </x-dialog>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        @if ($product->enable_product_variant == 'on')
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold">{{ __('Product Variants') }}</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                @if (isset($product_variant_names))
                                    @foreach ($product_variant_names as $variant)
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ ucwords($variant) }}</th>
                                    @endforeach
                                @endif
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Price') }}</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Stock') }}</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @if (isset($productVariantArrays))
                                @foreach ($productVariantArrays as $counter => $productVariant)
                                    <tr class="hover:bg-gray-50">
                                        @foreach (explode(' : ', $productVariant['product_variants']['name']) as $key => $values)
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="text-sm font-medium text-gray-900">{{ $values }}</div>
                                                </div>
                                            </td>
                                        @endforeach
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ \App\Models\Utility::priceFormat($productVariant['product_variants']['price']) }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm {{ ($productVariant['product_variants']['quantity'] == 0) ? 'text-red-600' : 'text-green-600' }}">
                                                {{ $productVariant['product_variants']['quantity'] == 0 ? __('Out Of Stock') : ($productVariant['product_variants']['quantity'] . __(' available')) }}
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
@endsection

@push('script-page')
    <script>
        function myStoreFunction(id) {
            var copyText = document.getElementById(id);
            copyText.select();
            copyText.setSelectionRange(0, 99999)
            document.execCommand("copy");
            show_toastr('Success', '{{ __('Link copied') }}', 'success')
        }

        $(document).on('click', '.rating_view', function() {
            var id = $(this).attr('data-id');
            var status = 'off';
            var val = $(this).find('input[name="rating_view"]').val() === 'on' ? 1 : 0;
            if (val) {
                status = 'on';
            }
            var data = {
                id: id,
                status: status
            }

            $.ajax({
                url: '{{ route('rating.rating_view') }}',
                method: 'POST',
                data: data,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(data) {
                    show_toastr('success', data.success, 'success');
                    setTimeout(function() {
                        location.reload();
                    }, 1000);
                }
            });
        });
    </script>
@endpush