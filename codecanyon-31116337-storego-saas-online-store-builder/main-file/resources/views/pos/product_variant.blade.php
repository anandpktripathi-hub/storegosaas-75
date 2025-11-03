@props(['products', 'product_variant_names', 'session_key'])

@php
    $logo = \App\Models\Utility::get_file('uploads/is_cover_image/');
@endphp

<x-dialog.content size="lg" class="variant" id="variant-modal-{{ $products->id }}">
    <x-dialog.header>
        <x-dialog.title>{{ __('Product Variants') }}</x-dialog.title>
    </x-dialog.header>
    
    <div class="py-4">
        <input type="hidden" id="product_id" value="{{ $products->id }}">
        <input type="hidden" id="variant_id" value="">
        <input type="hidden" id="variant_qty" value="">
        
        <!-- Product Info -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Product Image -->
            <div class="flex justify-center">
                <div class="w-full max-w-xs">
                    <img src="{{ $logo . (isset($products->is_cover) && !empty($products->is_cover) ? $products->is_cover : 'default_img.png') }}" 
                         class="w-full h-full object-contain rounded-lg border border-gray-200 dark:border-gray-600" 
                         alt="{{ $products->name }}">
                </div>
            </div>
            
            <!-- Product Details -->
            <div class="space-y-4">
                @if(isset($products->categories) && !empty($products->categories))
                    <x-badge variant="secondary" class="text-xs">{{ $products->categories->name }}</x-badge>
                @endif
                
                <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100">{{ $products->name }}</h3>
                
                <!-- Variants Selection -->
                <div class="space-y-4">
                    <h4 class="font-medium text-gray-700 dark:text-gray-300">{{ __('Select Variations:') }}</h4>
                    
                    @foreach ($product_variant_names as $key => $variant)
                        <div class="space-y-2">
                            <x-label class="text-sm font-medium">{{ ucfirst($variant->variant_name) }}</x-label>
                            <select name="product[{{ $key }}]" class="variant-selection pro_variants_name{{ $key }} w-full rounded-md border border-gray-300 dark:border-gray-600 dark:bg-gray-700 px-3 py-2 text-sm focus:outline-none focus:border-primary">
                                <option value="0">{{ __('Select Option') }}</option>
                                @foreach ($variant->variant_options as $option_key => $values)
                                    <option value="{{ $values }}">{{ $values }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endforeach
                </div>
                
                <!-- Price and Quantity Info -->
                <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4 mt-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <div class="text-sm text-gray-600 dark:text-gray-400 mb-1">{{ __('Quantity') }}</div>
                            <div class="variant_qty font-semibold text-gray-900 dark:text-gray-100">
                                {{ __('QTY') }}
                            </div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-600 dark:text-gray-400 mb-1">{{ __('Price') }}</div>
                            <div class="variation_price1 font-semibold text-gray-900 dark:text-gray-100">
                                @if ($products->enable_product_variant == 'on')
                                    {{ __('Please Select Variants') }}
                                @else
                                    {{ \App\Models\Utility::priceFormat($products->price) }}
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <x-dialog.footer>
        <x-button.index type="button" @click="open = false" variant="outline">
            {{ __('Cancel') }}
        </x-button.index>
        <x-button.index type="button" class="add_to_cart_variant toacartvariant" data-id="{{ $products->id }}">
            <x-icons name="shopping-cart" class="h-4 w-4 mr-2" />
            {{ __('Add To Cart') }}
        </x-button.index>
    </x-dialog.footer>
</x-dialog.content>

{{-- <script>
$(document).on('change', '.variant-selection', function() {
    var modal = $(this).closest('[id^="variant-modal-"]');
    var variants = [];
    modal.find('.variant-selection').each(function() {
        if (this.value && this.value !== '0') {
            variants.push(this.value);
        }
    });
    console.log('Variants selected:', variants);
    
    if (variants.length > 0) {
        $.ajax({
            url: '{{ route('get.products.variant.quantity') }}',
            data: {
                "_token": $('meta[name="csrf-token"]').attr('content'),
                variants: variants.join(' : '),
                product_id: modal.find('#product_id').val()
            },
            success: function(data) {
                if (data.variant_id == 0) {
                    modal.find('.variation_price1').html('{{ __('Please Select Variants') }}');
                    modal.find('.variant_qty').html('{{ __('QTY') }}');
                } else {
                    modal.find('.variation_price1').html('{{ __('Price') }} : ' + data.price);
                    modal.find('.variant_qty').html('{{ __('QTY') }} : ' + data.quantity);
                    modal.find('#variant_id').val(data.variant_id);
                    if (data.quantity == 0) {
                        modal.find('.variant_qty').html('{{ __('Out Of Stock') }}').css('color', 'rgb(253 58 110)');
                    }
                }
            }
        });
    } else {
        modal.find('.variation_price1').html('{{ __('Please Select Variants') }}');
        modal.find('.variant_qty').html('{{ __('QTY') }}');
    }
});
</script> --}}