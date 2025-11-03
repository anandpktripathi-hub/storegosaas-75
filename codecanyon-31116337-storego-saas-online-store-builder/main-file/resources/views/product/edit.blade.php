@extends('layouts-1.admin')

@php
    $pageTitle = __('Edit Product');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Products'), 'url' => 'product', 'active' => false],
        ['title' => __('Edit Product'), 'active' => true]
    ];

    $is_cover_image = \App\Models\Utility::get_file('uploads/is_cover_image/');
    $downloadable_prodcut_image = \App\Models\Utility::get_file('uploads/downloadable_prodcut/');
    $productimage = \App\Models\Utility::get_file('uploads/product_image/');
@endphp

@push('styles')
<style>
    .required:after {
        content: " *";
        color: red;
    }
    
    .card-hover {
        transition: all 0.2s ease;
    }
    
    .card-hover:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }
    
    /* Image upload styles */
    .image-upload-area {
        transition: all 0.2s ease;
    }
    
    .image-upload-area:hover {
        border-color: var(--primary);
    }
    
    [x-cloak] { 
        display: none !important; 
    }
</style>
@endpush

@section('page-buttons')
@endsection

@section('content')
<div class="main-form-data">
    @if($plan->enable_chatgpt == 'on')
        <div class="grid grid-cols-1 items-center gap-4 mb-2">
            <div class="flex justify-end">
                @php
                    $modalId = \Illuminate\Support\Str::uuid(); 
                @endphp
                <x-dialog>
                    <x-dialog.trigger>
                        <x-tooltip.index>
                            <x-tooltip.trigger>
                                <x-button.index type="button" class="generate_data" data-modal-id="{{ $modalId }}">
                                    <x-icons name="ai" class="mr-2" width="14" height="14" />
                                    {{ __('Generate with AI') }}
                                </x-button.index>
                            </x-tooltip.trigger>
                            <x-tooltip.content>
                                {{ __('Generate with AI') }}
                            </x-tooltip.content>
                        </x-tooltip.index>
                    </x-dialog.trigger>
                    @component('generate', ['currantLang' => $currantLang, 'templateName' => $templateName, 'modalId' => $modalId])
                    @endcomponent
                </x-dialog>
            </div>
        </div>
    @endif
    
    <x-form.index action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8 needs-validation" novalidate>
        @csrf
        
        <!-- Section 1: Main Information -->
        <x-card class="border border-gray-200 shadow-sm card-hover">
            <x-card.header class="bg-gray-50">
                <div class="flex items-center">
                    <div class="rounded-full bg-primary/10 p-2 mr-3">
                        <x-icons name="document" width="18" height="18"  />
                    </div>
                    <h2 class="text-lg font-medium">{{ __('Main Information') }}</h2>
                </div>
            </x-card.header>
            <x-card.content>
                <!-- Basic Information -->
                <div class="mb-6">
                    <div class="flex items-center mb-4">
                        <div class="h-8 w-8 rounded-full bg-primary/10 flex items-center justify-center mr-2">
                            <x-icons name="info-circle" width="16" height="16"  />
                        </div>
                        <h3 class="text-base font-medium">{{ __('Basic Information') }}</h3>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-label for="name">{{ __('Product Name') }} <x-required></x-required></x-label>
                            <x-input.input id="name" name="name" type="text" class="mt-1 block w-full" value="{{ $product->name }}" placeholder="{{ __('Enter product name') }}" required />
                            <p class="text-xs text-gray-500 mt-1">{{ __('This name will be displayed on product listings and detail pages') }}</p>
                        </div>
                        
                        <div>
                            <x-label for="product_categorie">{{ __('Product Category') }}</x-label>
                            <x-select.multiple name="product_categorie[]" id="product_categorie" :value="$product->product_categorie ?? []" :options="$product_categorie" placeholder="{{ __('Select Category') }}" class="mt-1 block w-full" />
                            @if (count($product_categorie) == 0)
                                <p class="text-xs text-gray-500 mt-1">{{ __('Add product category') }}
                                    <a href="{{ route('product_categorie.index') }}" class="text-primary" >
                                        {{ __('Click here') }}
                                    </a>
                                </p>
                            @endif
                        </div>
                        
                        <div>
                            <x-label for="sku">{{ __('SKU') }} <x-required></x-required></x-label>
                            <x-input.input id="sku" name="sku" type="text" class="mt-1 block w-full" value="{{ $product->SKU }}" placeholder="{{ __('e.g. PROD-12345') }}" required />
                            <p class="text-xs text-gray-500 mt-1">{{ __('Stock Keeping Unit - unique identifier for your product') }}</p>
                        </div>
                        
                        <div class="non-variant-fields">
                            <x-label for="quantity">{{ __('Stock Quantity') }} <x-required></x-required></x-label>
                            <div class="relative mt-1">
                                <x-input.input id="quantity" name="quantity" type="number" min="0" class="block w-full pl-10" value="{{ $product->quantity }}" placeholder="{{ __('Enter Stock Quantity') }}" required />
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <x-icons name="stock-quantity" width="16" height="16" class="text-gray-500" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Pricing Information -->
                <div class="mb-6">
                    <div class="flex items-center mb-4">
                        <div class="h-8 w-8 rounded-full bg-primary/10 flex items-center justify-center mr-2">
                            <x-icons name="dollar" width="16" height="16"  />
                        </div>  
                        <h3 class="text-base font-medium">{{ __('Pricing Information') }}</h3>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="non-variant-fields">
                            <x-label for="price">{{ __('Current Price') }} <x-required></x-required></x-label>
                            <div class="mt-1">
                                <x-input.input id="price" name="price" type="number" step="0.01" min="0" class="block w-full" value="{{ $product->price }}" placeholder="{{ __('Enter Current Price') }}" required />
                            </div>
                        </div>
                        
                        <div class="non-variant-fields">
                            <x-label for="last_price">{{ __('Regular Price') }} <x-required></x-required></x-label>
                            <div class="mt-1">
                                <x-input.input id="last_price" name="last_price" type="number" step="0.01" min="0" class="block w-full" value="{{ $product->last_price }}" placeholder="{{ __('Enter Regular Price') }}" required />
                            </div>
                            <p class="text-xs text-gray-500 mt-1">{{ __('Original price before discount') }}</p>
                        </div>
                        
                        <div>
                            <x-label for="product_tax">{{ __('Tax Rate') }}</x-label>
                            <x-select.multiple name="product_tax[]" id="product_tax" :value="$product->product_tax ?? []" :options="$product_tax" placeholder="{{ __('Select Tax') }}" class="mt-1 block w-full" />
                            @if (count($product_tax) == 0)
                                <p class="text-xs text-gray-500 mt-1">{{ __('Add product tax') }}
                                    <a href="{{ route('product_tax.index') }}" class="text-primary" >
                                        {{ __('Click here') }}
                                    </a>
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
                
                <!-- Product Files -->
                <div class="mb-6">
                    <div class="flex items-center mb-4">
                        <div class="h-8 w-8 rounded-full bg-primary/10 flex items-center justify-center mr-2">
                            <x-icons name="document" width="16" height="16"  />
                        </div>
                        <h3 class="text-base font-medium">{{ __('Product Files') }}</h3>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-label for="attachment">{{ __('Attachment') }}</x-label>
                            <x-file-upload.compact id="attachment" name="attachment" class="mt-1 block w-full border border-gray-200 rounded-md hover:border-primary transition-colors">
                            </x-file-upload.compact>
                            @if ($product->attachment)
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 flex-grow mt-2">
                                    <div class="relative rounded-md overflow-hidden border border-gray-200 group">
                                        <img src="{{ $is_cover_image . (isset($product->attachment) && !empty($product->attachment) ? $product->attachment : 'is_cover_image.png') }}" alt="Product Image" class="w-full h-24 object-contain">
                                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                            <x-tooltip.index>
                                                <x-tooltip.trigger>
                                                    <a href="{{ $is_cover_image . (isset($product->attachment) && !empty($product->attachment) ? $product->attachment : 'is_cover_image.png') }}"
                                                        target="_blank" download>
                                                        <x-button.index type="button" size="sm">
                                                            <x-icons name="download" class="h-4 w-4" />
                                                        </x-button.index>
                                                    </a>
                                                </x-tooltip.trigger>
                                                <x-tooltip.content>
                                                    {{ __('Download') }}
                                                </x-tooltip.content>
                                            </x-tooltip.index>
                                            {{-- @can('Delete Products')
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
                                            @endcan --}}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                        
                        <div>
                            <x-label for="downloadable_prodcut">{{ __('Downloadable Product') }}</x-label>
                            <x-file-upload.compact id="downloadable_prodcut" name="downloadable_prodcut" class="mt-1 block w-full border border-gray-200 rounded-md hover:border-primary transition-colors">
                            </x-file-upload.compact>
                            <p class="text-xs text-gray-500 mt-1">{{ __('For digital products that customers can download after purchase') }}</p>
                            @if ($product->downloadable_prodcut)
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 flex-grow mt-2">
                                    <div class="relative rounded-md overflow-hidden border border-gray-200 group">
                                        <img src="{{ $downloadable_prodcut_image . (isset($product->downloadable_prodcut) && !empty($product->downloadable_prodcut) ? $product->downloadable_prodcut : 'is_cover_image.png') }}" alt="Product Image" class="w-full h-24 object-contain">
                                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                            <x-tooltip.index>
                                                <x-tooltip.trigger>
                                                    <a href="{{ $downloadable_prodcut_image . (isset($product->downloadable_prodcut) && !empty($product->downloadable_prodcut) ? $product->downloadable_prodcut : 'is_cover_image.png') }}"
                                                        target="_blank" download>
                                                        <x-button.index type="button" size="sm">
                                                            <x-icons name="download" class="h-4 w-4" />
                                                        </x-button.index>
                                                    </a>
                                                </x-tooltip.trigger>
                                                <x-tooltip.content>
                                                    {{ __('Download') }}
                                                </x-tooltip.content>
                                            </x-tooltip.index>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </x-card.content>
        </x-card>
        
        <!-- Section 2: Custom Fields -->
        <x-card class="border border-gray-200 shadow-sm card-hover">
            <x-card.header class="bg-gray-50">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="rounded-full bg-primary/10 p-2 mr-3">
                            <x-icons name="edit" width="18" height="18"  />
                        </div>
                        <h2 class="text-lg font-medium">{{ __('Custom Fields') }}</h2>
                    </div>
                    <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">{{ __('Optional') }}</span>
                </div>
            </x-card.header>
            <x-card.content>
                <div class="space-y-4">
                    @for ($i = 1; $i < 5; $i++)
                        <div class="flex flex-col md:flex-row gap-4">
                            <div class="flex-1">
                                <x-label for="custom_field_{{ $i }}">{{ __('Custom Field') }}</x-label>
                                <x-input.input id="custom_field_{{ $i }}" name="custom_field_{{ $i }}" type="text" value="{{ $product->{'custom_field_' . $i} ?? '' }}" placeholder="{{ __('Enter Custom Field') }}" class="mt-1 block w-full" />
                            </div>
                            <div class="flex-1">
                                <x-label for="custom_value_{{ $i }}">{{ __('Custom Value') }}</x-label>
                                <x-input.input id="custom_value_{{ $i }}" name="custom_value_{{ $i }}" type="text" value="{{ $product->{'custom_value_' . $i} ?? '' }}" placeholder="{{ __('Enter Custom Value') }}" class="mt-1 block w-full" />
                            </div>
                        </div>
                    @endfor
                </div>
            </x-card.content>
        </x-card>
        
        <!-- Section 3: Product Images -->
        <x-card class="border border-gray-200 shadow-sm card-hover">
            <x-card.header class="bg-gray-50">
                <div class="flex items-center">
                    <div class="rounded-full bg-primary/10 p-2 mr-3">
                        <x-icons name="image" width="18" height="18"  />
                    </div>
                    <h2 class="text-lg font-medium">{{ __('Product Images') }}</h2>
                </div>
            </x-card.header>
            @php

                $coverImageUrl = $product->is_cover ? $is_cover_image . $product->is_cover : null;
            @endphp
            <x-card.content>
                <div x-data="imageUploader()"
                x-init="initImages({ images: '', coverImage: @js($coverImageUrl) })">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="product_images" class="mb-2 required">{{ __('Product Images') }}</label>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 hover:border-primary transition-colors">
                                <input type="file" id="product_images" name="product_images[]" multiple accept="image/*" class="hidden" @change="previewImage($event)">
                                <label for="product_images" class="cursor-pointer block text-center">
                                    <div class="flex flex-col items-center justify-center py-3">
                                        <x-icons name="product-images" width="36" height="36" class="text-gray-400 mb-2" />
                                        <p class="text-sm font-medium">{{ __('Drag images here or click to upload') }}</p>
                                    </div>
                                </label>
                            </div>
                            
                            <!-- New Image Preview Grid -->
                            <div class="mt-4 grid grid-cols-3 gap-3" x-show="images.length > 0">
                                <template x-for="(image, index) in images" :key="index">
                                    <div class="relative rounded-md overflow-hidden border border-gray-200 group">
                                        <img :src="image.url" class="w-full h-24 object-contain">
                                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                            <button type="button" @click="removeImage(index)" class="bg-white rounded-full p-1 hover:bg-red-50">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-red-500">
                                                    <path d="M18 6L6 18"></path>
                                                    <path d="M6 6l12 12"></path>
                                                </svg>
                                            </button>
                                        </div>
                                        <div class="absolute bottom-0 left-0 right-0 bg-black/60 px-2 py-1">
                                            <p class="text-white text-xs truncate" x-text="image.name"></p>
                                        </div>
                                    </div>
                                </template>
                            </div>
                            

                            <!-- Existing Product Images -->
                            @if($product_image->count() > 0)
                                <div class="mt-4">
                                    <h4 class="text-sm font-medium mb-2">{{ __('Existing Images') }}</h4>
                                    <div class="grid grid-cols-3 gap-3">
                                        @foreach($product_image as $p_image)
                                            <div class="relative rounded-md overflow-hidden border border-gray-200 group">
                                                <img src="{{ $productimage . $p_image->product_images }}" alt="Product Image" class="w-full h-24 object-contain">
                                                <div class="absolute inset-0 bg-black/40 md:opacity-0 md:group-hover:opacity-100 opacity-100 transition-opacity flex items-center justify-center gap-1">
                                                    <x-tooltip.index>
                                                        <x-tooltip.trigger>
                                                            <a href="{{ $productimage . $p_image->product_images }}" target="_blank" download>
                                                                <x-button.index type="button" size="sm">
                                                                    <x-icons name="download" class="h-4 w-4" />
                                                                </x-button.index>
                                                            </a>
                                                        </x-tooltip.trigger>
                                                        <x-tooltip.content>{{ __('Download') }}</x-tooltip.content>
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
                                                                    <x-button.index type="button" variant="destructive" onclick="document.getElementById('delete-form-{{ $p_image->id }}').submit()">{{ __('Yes, Delete') }}</x-button.index>
                                                                </x-dialog.footer>
                                                            </x-dialog.content>
                                                        </x-dialog>
                                                    @endcan
                                                </div>
                                                <div class="absolute bottom-0 left-0 right-0 bg-black/60 px-2 py-1">
                                                    <p class="text-white text-xs truncate">{{ $p_image->product_images }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                            
                        </div>
                        
                        <div>
                            <x-label for="is_cover_image" class="mb-2">{{ __('Cover Image') }}</x-label>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 hover:border-primary transition-colors" x-show="!coverImage">
                                <input type="file" id="is_cover_image" name="is_cover_image" accept="image/*" class="hidden" @change="previewImage($event, true)">
                                <label for="is_cover_image" class="cursor-pointer block text-center">
                                    <div class="flex flex-col items-center justify-center py-3">
                                        <x-icons name="cover-image" width="36" height="36" class="text-gray-400 mb-2" />
                                        <p class="text-sm font-medium">{{ __('Upload cover image') }}</p>
                                        <p class="text-xs text-gray-500 mt-1">{{ __('This will be the main product image') }}</p>
                                    </div>
                                </label>
                            </div>
                            
                            <!-- Cover Image Preview -->
                            <div class="mt-4 relative group" x-show="coverImage">
                                <a :href="coverImage" class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 opacity-0 group-hover:opacity-100 transition-opacity duration-200"
                                    target="_blank" download>
                                    <x-tooltip.index>
                                        <x-tooltip.trigger>
                                            <x-button.index type="button" size="sm">
                                                <x-icons name="download" class="h-4 w-4" />
                                            </x-button.index>
                                        </x-tooltip.trigger>
                                        <x-tooltip.content>
                                            {{ __('Download') }}
                                        </x-tooltip.content>
                                    </x-tooltip.index>
                                </a>
                                <img :src="coverImage" class="w-full h-48 object-contain border rounded-md">
                                <button type="button" @click="removeCoverImage()" class="absolute top-2 right-2 bg-white rounded-full p-1 shadow hover:bg-red-50">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-red-500">
                                        <path d="M18 6L6 18"></path>
                                        <path d="M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </x-card.content>
        </x-card>
        
        <!-- Section 4: Rich Text Sections -->
        <x-card class="border border-gray-200 shadow-sm card-hover">
            <x-card.header class="bg-gray-50">
                <div class="flex items-center">
                    <div class="rounded-full bg-primary/10 p-2 mr-3">
                        <x-icons name="document" width="18" height="18"  />
                    </div>
                    <h2 class="text-lg font-medium">{{ __('Product Description') }}</h2>
                </div>
            </x-card.header>
            <x-card.content>
                <div x-data="{ activeTab: 'about' }" class="border rounded-md">
                    <div class="flex border-b">
                        <button 
                            @click="activeTab = 'about'" 
                            :class="{'bg-primary/10 border-b-2 border-primary': activeTab === 'about', 'hover:bg-gray-50': activeTab !== 'about'}"
                            class="px-4 py-2 text-sm font-medium flex items-center gap-2"
                            type="button"
                        >
                            <x-icons name="document" width="18" height="18"  />
                            {{ __('About Product') }}
                        </button>
                        <button 
                            @click="activeTab = 'specs'" 
                            :class="{'bg-primary/10 border-b-2 border-primary': activeTab === 'specs', 'hover:bg-gray-50': activeTab !== 'specs'}"
                            class="px-4 py-2 text-sm font-medium flex items-center gap-2"
                            type="button"
                        >
                            <x-icons name="list" width="18" height="18"  />
                            {{ __('Specifications') }}
                        </button>
                        <button 
                            @click="activeTab = 'details'" 
                            :class="{'bg-primary/10 border-b-2 border-primary': activeTab === 'details', 'hover:bg-gray-50': activeTab !== 'details'}"
                            class="px-4 py-2 text-sm font-medium flex items-center gap-2"
                            type="button"
                        >
                            <x-icons name="script" width="18" height="18"  />
                            {{ __('Details') }}
                        </button>
                    </div>
                    
                    <div x-show="activeTab === 'about'" class="p-4">
                        <x-summernote id="description" name="description" height="180" :value="$product->description ?? ''" placeholder="{{ __('Describe your product here...') }}" />
                    </div>
                    
                    <div x-show="activeTab === 'specs'" class="p-4" x-cloak>
                        <x-summernote id="specification" name="specification" height="180" :value="$product->specification ?? ''" placeholder="{{ __('Add product specifications here...') }}" />
                    </div>
                    
                    <div x-show="activeTab === 'details'" class="p-4" x-cloak>
                        <x-summernote id="detail" name="detail" height="180" :value="$product->detail ?? ''" placeholder="{{ __('Add additional product details here...') }}" />
                    </div>
                </div>
            </x-card.content>
        </x-card>
        
        <!-- Section 5: Product Settings -->
        <x-card class="border border-gray-200 shadow-sm card-hover">
            <x-card.header class="bg-gray-50">
                <div class="flex items-center">
                    <div class="rounded-full bg-primary/10 p-2 mr-3">
                        <x-icons name="settings" width="18" height="18"  />
                    </div>
                    <h2 class="text-lg font-medium">{{ __('Product Settings') }}</h2>
                </div>
            </x-card.header>
            <x-card.content>
                @php
                    $variantCombinations = [];
                    foreach ($productVariantArrays as $variantArr) {
                        $variantData = $variantArr['product_variants'];

                        // Remove price & quantity keys to get the variant combinations
                        $combinations = [];
                        $ignoreKeys = ['price', 'quantity', 'id', 'product_id', 'created_by', 'created_at', 'updated_at', 'deleted_at'];
                        foreach ($variantData as $key => $value) {
                            if (in_array($key, $ignoreKeys)) {
                                continue;
                            }

                            // Check if this is a combined value like "green : 36"
                            if ($key === 'name' && strpos($value, ':') !== false) {
                                $parts = explode(':', $value);
                                foreach ($parts as $index => $part) {
                                    $combinations[] = [
                                        'name' => 'variant_' . ($index + 1), // or use actual names if you have them
                                        'value' => trim($part)
                                    ];
                                }
                            } else {
                                $combinations[] = [
                                    'name' => $key,
                                    'value' => $value
                                ];
                            }
                        }

                        $variantCombinations[] = [
                            'combinations' => $combinations,
                            'price' => $variantData['price'] ?? '',
                            'quantity' => $variantData['quantity'] ?? ''
                        ];
                    }

                    $convertedVariants = collect(json_decode($product->variants_json, true))->map(function ($v) {
                        return [
                            'name' => $v['variant_name'],
                            'options' => $v['variant_options'],
                            'optionsRaw' => implode('|', $v['variant_options']),
                        ];
                    });
                @endphp
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div x-data="productVariantData()" x-init="init()">
                        <x-label for="enable_product_variant">{{ __('Display Variants') }}</x-label>
                        <div class="mt-2 flex items-center">
                            <x-switch id="enable_product_variant" name="enable_product_variant" :checked="$product->enable_product_variant == 'on'" x-model="showVariants" />
                            <span class="ml-2 text-sm text-gray-600">{{ __('Show product variants') }}</span>
                        </div>
                        
                        <!-- Variants Section -->
                        <div x-show="showVariants" x-cloak class="mt-4 border rounded-lg p-4">
                            <div class="flex flex-wrap justify-between items-center mb-4">
                                <h3 class="text-base font-medium">{{ __('Product Variants') }}</h3>
                                
                                <!-- Add Variant Button -->
                                <x-dialog id="add-variant-dialog">
                                    <x-dialog.trigger>
                                        <x-button.index variant="default" size="sm" class="flex items-center" type="button">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-1">
                                                <path d="M5 12h14"></path>
                                                <path d="M12 5v14"></path>
                                            </svg>
                                            {{ __('Add Variant') }}
                                        </x-button.index>
                                    </x-dialog.trigger>
                                    
                                    <x-dialog.content>
                                        <x-dialog.header>
                                            <x-dialog.title>{{ __('Add Product Variant') }}</x-dialog.title>
                                            <x-dialog.description>
                                               {{ __(' Create a new variant type and options for your product.') }}
                                            </x-dialog.description>
                                        </x-dialog.header>
                                        
                                        <div class="py-4 space-y-4">
                                            <!-- Show variant name input when no variants exist -->
                                            <div x-show="variantTypes.length === 0" class="mb-4">
                                                <x-label for="variant_name">{{ __('Variant Name') }}</x-label>
                                                <x-input.input
                                                    id="variant_name"
                                                    type="text"
                                                    class="mt-1 w-full"
                                                    placeholder="{{ __('e.g. Color, Size, Material') }}"
                                                    x-model="variantName"
                                                />
                                                <p class="text-xs text-muted-foreground mt-1">
                                                    {{ __('Enter the name of the variant type') }}
                                                </p>
                                            </div>
                                            
                                            <div x-show="variantTypes.length === 0" class="mb-4">
                                                <x-label for="variant_options">{{ __('Variant Options') }}</x-label>
                                                <x-input.input
                                                    id="variant_options"
                                                    type="text"
                                                    class="mt-1 w-full"
                                                    placeholder="{{ __('e.g. Red | Green | Blue') }}"
                                                    x-model="variantOptions"
                                                />
                                                <p class="text-xs text-muted-foreground mt-1">
                                                    {{ __('Enter options separated by | (pipe) character') }}
                                                </p>
                                            </div>
                                            
                                            <!-- Show existing variant types for editing -->
                                            <template x-for="(variantType, index) in variantTypes" :key="index">
                                                <div class="mb-4">
                                                    <!-- Label -->
                                                    <x-label x-text="variantType.name + ' Options'"></x-label>
                                            
                                                    <!-- Input for options -->
                                                    <x-input.input
                                                        type="text"
                                                        class="mt-1 w-full"
                                                        x-bind:placeholder="variantType.name + ' options (e.g. Red | Green)'"
                                                        x-model.lazy="variantTypes[index].optionsRaw"
                                                        @change="updateVariantOptions(index, variantTypes[index].optionsRaw)"
                                                    />
                                            
                                                    <!-- Help text -->
                                                    <p class="text-xs text-muted-foreground mt-1">
                                                        {{ __('Enter options separated by | (pipe) character') }}
                                                    </p>
                                            
                                                    <!-- Hidden variant name -->
                                                    <input type="hidden" :name="'variants_json[' + index + '][variant_name]'" :value="variantType.name" />
                                            
                                                    <!-- Hidden inputs for each option -->
                                                    <template x-for="(option, optIndex) in variantType.options" :key="optIndex">
                                                        <input type="hidden" :name="'variants_json[' + index + '][variant_options][' + optIndex + ']'" :value="option" />
                                                    </template>
                                                </div>
                                            </template>
                                        </div>
                                        
                                        <x-dialog.footer>
                                            <x-button.index @click="open = false" variant="outline" type="button">{{ __('Cancel') }}</x-button.index>
                                            <x-button.index @click="addVariant(); open = false" variant="default" type="button">{{ __('Save Variant') }}</x-button.index>
                                        </x-dialog.footer>
                                    </x-dialog.content>
                                </x-dialog>
                            </div>
                            
                            <!-- Variants Table -->
                            <div class="space-y-6">
                                <!-- Variant Types List -->
                                <div class="space-y-2">
                                    <h4 class="font-medium">{{ __('Variant Types') }}</h4>
                                    <div class="flex flex-wrap gap-2">
                                        <template x-for="(variantType, index) in variantTypes" :key="index">
                                            <div class="bg-muted rounded-md px-3 py-1 flex items-center gap-2">
                                                <span x-text="variantType.name + ': ' + (Array.isArray(variantType.options) ? variantType.options.join(', ') : '')"></span>
                                                <button @click="removeVariantType(index)" type="button" class="text-destructive hover:text-destructive/80">
                                                    <x-icons name="x" width="14" height="14" />
                                                </button>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                                
                                <!-- Combinations Table -->
                                <div x-show="variantCombinations.length > 0">
                                    <h4 class="font-medium mb-2">{{ __('Variant Combinations') }}</h4>
                                    <div class="overflow-x-auto">
                                    <table class="w-full border rounded-md">
                                        <thead>
                                            <tr class="border-b bg-muted">
                                                <template x-for="(variantType, index) in variantTypes" :key="index">
                                                    <th class="text-left py-2 px-2" x-text="variantType.name"></th>
                                                </template>
                                                <th class="text-left py-2 px-2">{{ __('Price') }}</th>
                                                <th class="text-left py-2 px-2">{{ __('Quantity') }}</th>
                                                <th class="text-left py-2 px-2">{{ __('Action') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template x-for="(combination, combIndex) in variantCombinations" :key="combIndex">
                                                <tr class="border-b">
                                                    <template x-for="(item, itemIndex) in combination.combinations" :key="itemIndex">
                                                        <td class="py-2 px-2">
                                                            <input type="hidden" x-bind:name="'variant_combinations['+combIndex+']['+item.name+']'" x-bind:value="item.value">
                                                            <span x-text="item.value"></span>
                                                        </td>
                                                    </template>
                                                    <td class="py-2 px-2">
                                                        <x-input.input type="number" step="0.01" class="w-full" x-bind:name="'variant_combinations['+combIndex+'][price]'" x-model="combination.price" />
                                                    </td>
                                                    <td class="py-2 px-2">
                                                        <x-input.input type="number" class="w-full" x-bind:name="'variant_combinations['+combIndex+'][quantity]'" x-model="combination.quantity" />
                                                    </td>
                                                    <td class="py-2 px-2">
                                                        <button @click="removeCombination(combIndex)" type="button" class="text-destructive hover:text-destructive/80">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                <path d="M18 6 6 18"></path>
                                                                <path d="m6 6 12 12"></path>
                                                            </svg>
                                                        </button>
                                                    </td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                    </div>
                                </div>
                                <input type="hidden" id="hiddenVariantOptions" name="hiddenVariantOptions" value="@json(json_decode($product->variants_json, true))">
                                
                                <div x-show="variantTypes.length === 0" class="text-center py-4 text-muted-foreground">
                                    {{ __('No variants added yet. Click the "Add Variant" button to create product variants.') }}
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <x-label for="product_display">{{ __('Product Display') }}</x-label>
                        <div class="mt-2 flex items-center">
                            <x-switch id="product_display" name="product_display" :checked="$product->product_display == 'on'" />
                            <span class="ml-2 text-sm text-gray-600">{{ __('Show in product listings') }}</span>
                        </div>
                    </div>
                </div>
            </x-card.content>
        </x-card>
        
        <!-- Form Actions -->
        <div class="sticky bottom-0 bg-white border-t border-gray-200 p-4 shadow-md rounded-b-md">
            <div class="flex justify-between items-center">
                <div class="text-sm text-gray-500">
                    <span class="inline-flex items-center gap-2">
                        <x-icons name="alert-circle" class="w-4 h-4" />
                        {{ __('Fields marked with') }} &nbsp;<x-required></x-required>&nbsp; {{ __('are required') }}
                    </span>
                </div>
                <div class="flex space-x-3">
                    <x-button.index variant="outline" type="button" onclick="history.back()" class="border-gray-300">
                        <x-icons name="chevron-left" class="w-4 h-4" />
                        {{ __('Cancel') }}
                    </x-button.index>
                    
                    <x-button.index variant="default" type="submit" class="bg-primary hover:bg-primary/90">
                        <x-icons name="save" class="w-4 h-4" />
                        {{ __('Update Product') }}
                    </x-button.index>
                </div>
            </div>
        </div>
    </x-form.index>
    
    <!-- Delete Forms for Product Images -->
    @if($product_image->count() > 0)
        @foreach($product_image as $p_image)
            <form method="POST" action="{{ route('products.file.delete', $p_image->id) }}" id="delete-form-{{ $p_image->id }}" style="display: none;">
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    @endif
</div>
@endsection

@push('script-page')
    <script>
        $(document).ready(function () {
            function updateFields(value) {
                const isChecked = value == 'true';

                $('.non-variant-fields').each(function () {
                    $(this).toggle(!isChecked);
                });

                const requiredFieldIds = ['#price', '#last_price', '#quantity'];
                requiredFieldIds.forEach(function (id) {
                    if (isChecked) {
                        $(id).removeAttr('required');
                    } else {
                        $(id).attr('required', 'required');
                    }
                });
            }

            $(document).on('click', '#enable_product_variant', function () {
                updateFields($(this).val());
            });

            updateFields($('#enable_product_variant').val());
        });

        function imageUploader() {
            return {
                images: [],
                coverImage: null,

                initImages({ images, coverImage }) {
                    this.images = images || [];
                    this.coverImage = coverImage || null;
                },

                previewImage(event, isCover = false) {
                    const files = event.target.files;
                    if (isCover && files.length > 0) {
                        this.coverImage = URL.createObjectURL(files[0]);
                    } else {
                        for (let i = 0; i < files.length; i++) {
                            this.images.push({
                                url: URL.createObjectURL(files[i]),
                                name: files[i].name
                            });
                        }
                    }
                },

                removeImage(index) {
                    this.images.splice(index, 1);
                },

                removeCoverImage() {
                    this.coverImage = null;
                    document.getElementById('is_cover_image').value = '';
                }
            }
        }

        function productVariantData() {
            return {
                showVariants: {{ $product->enable_product_variant === 'on' ? 'true' : 'false' }},
                variantTypes: @json($convertedVariants),
                variantCombinations: @json($variantCombinations),
                variantName: '',
                variantOptions: '',

                generateCombinations() {
                    if (this.variantTypes.length === 0) {
                        this.variantCombinations = [];
                        return;
                    }

                    // Store existing combinations data
                    const existingData = {};
                    this.variantCombinations.forEach(combo => {
                        const key = combo.combinations.map(c => c.value).join(' : ');
                        existingData[key] = { price: combo.price, quantity: combo.quantity };
                    });

                    let result = this.variantTypes[0].options.map(option => ({
                        combinations: [{ name: this.variantTypes[0].name, value: option }],
                        price: '',
                        quantity: ''
                    }));

                    for (let i = 1; i < this.variantTypes.length; i++) {
                        const currentType = this.variantTypes[i];
                        const newResult = [];

                        for (const existingItem of result) {
                            for (const option of currentType.options) {
                                newResult.push({
                                    combinations: [...existingItem.combinations, { name: currentType.name, value: option }],
                                    price: '',
                                    quantity: ''
                                });
                            }
                        }

                        result = newResult;
                    }

                    // Restore existing price/quantity data
                    result.forEach(combo => {
                        const key = combo.combinations.map(c => c.value).join(' : ');
                        if (existingData[key]) {
                            combo.price = existingData[key].price;
                            combo.quantity = existingData[key].quantity;
                        }
                    });

                    this.variantCombinations = result;
                },

                updateHiddenVariantOptions() {
                    const result = this.variantTypes.map(type => ({
                        variant_name: type.name,
                        variant_options: type.options
                    }));

                    document.getElementById('hiddenVariantOptions').value = JSON.stringify(result);
                },

                updateVariantOptions(index, value) {
                    this.variantTypes[index].options = value.split('|').map(option => option.trim()).filter(Boolean);
                    this.generateCombinations();
                    this.updateHiddenVariantOptions();
                },

                addVariant() {
                    if (!this.variantName || !this.variantOptions) return;

                    const options = this.variantOptions.split('|').map(option => option.trim()).filter(option => option);

                    if (options.length === 0) return;

                    this.variantTypes.push({ name: this.variantName, options: options });

                    this.generateCombinations();
                    this.updateHiddenVariantOptions();

                    this.variantName = '';
                    this.variantOptions = '';
                },

                removeVariantType(index) {
                    this.variantTypes.splice(index, 1);
                    this.generateCombinations();
                    this.updateHiddenVariantOptions();
                },

                removeCombination(index) {
                    this.variantCombinations.splice(index, 1);
                },

                init() {
                    this.updateHiddenVariantOptions();
                }
            };
        }
    </script>
@endpush
