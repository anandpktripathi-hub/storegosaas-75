<div class="bg-card border rounded-lg p-6 shadow-sm">
    <h2 class="text-2xl font-semibold mb-6">{{ __('WhatsApp Message Settings') }}</h2>
    
    <x-form.index action="{{ route('customMassage', $store_settings->slug) }}" method="POST">
        <div class="space-y-6">
            <h6 class="text-md font-medium mb-2">{{ __('Order Variable') }}</h6>
            <div class="max-h-48 overflow-y-auto p-4 bg-gray-100 rounded-md border">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{store_name}</span>
                        <span class="text-sm text-gray-500">{{ __('Store Name') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{order_no}</span>
                        <span class="text-sm text-gray-500">{{ __('Order No') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{customer_name}</span>
                        <span class="text-sm text-gray-500">{{ __('Customer Name') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{billing_address}</span>
                        <span class="text-sm text-gray-500">{{ __('Billing Address') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{billing_country}</span>
                        <span class="text-sm text-gray-500">{{ __('Billing Country') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{billing_city}</span>
                        <span class="text-sm text-gray-500">{{ __('Billing City') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{billing_postalcode}</span>
                        <span class="text-sm text-gray-500">{{ __('Billing Postalcode') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{shipping_address}</span>
                        <span class="text-sm text-gray-500">{{ __('Shipping Address') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{shipping_country}</span>
                        <span class="text-sm text-gray-500">{{ __('Shipping Country') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{shipping_city}</span>
                        <span class="text-sm text-gray-500">{{ __('Shipping City') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{shipping_postalcode}</span>
                        <span class="text-sm text-gray-500">{{ __('Shipping Postalcode') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{item_variable}</span>
                        <span class="text-sm text-gray-500">{{ __('Item Variable') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{qty_total}</span>
                        <span class="text-sm text-gray-500">{{ __('Qty Total') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{sub_total}</span>
                        <span class="text-sm text-gray-500">{{ __('Sub Total') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{discount_amount}</span>
                        <span class="text-sm text-gray-500">{{ __('Discount Amount') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{shipping_amount}</span>
                        <span class="text-sm text-gray-500">{{ __('Shipping Amount') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{total_tax}</span>
                        <span class="text-sm text-gray-500">{{ __('Total Tax') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{final_total}</span>
                        <span class="text-sm text-gray-500">{{ __('Final Total') }}</span>
                    </div>
                </div>
            </div>


            <h6 class="text-md font-medium mb-2">{{ __('Item Variable') }}</h6>
            <div class="max-h-48 overflow-y-auto p-4 bg-gray-100 rounded-md border">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{sku}</span>
                        <span class="text-sm text-gray-500">{{ __('Sku') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{quantity}</span>
                        <span class="text-sm text-gray-500">{{ __('Quantity') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{product_name}</span>
                        <span class="text-sm text-gray-500">{{ __('Product Name') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{variant_name}</span>
                        <span class="text-sm text-gray-500">{{ __('Variant Name') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{item_tax}</span>
                        <span class="text-sm text-gray-500">{{ __('Item Tax') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{item_total}</span>
                        <span class="text-sm text-gray-500">{{ __('Item total') }}</span>
                    </div>
                </div>
            </div>
            
            <div class="grid grid-cols-1 gap-x-6 gap-y-5">
                <div class="col-span-1">
                    <x-label for="item_variable" class="mb-1.5">{item_variable}</x-label>
                    <x-input.input type="text" name="item_variable" id="item_variable" value="{{ $store_settings['item_variable'] ?? '' }}" class="w-full" placeholder="{quantity} x {product_name} - {variant_name} + {item_tax} = {item_total}" />
                </div>
                
                <div class="col-span-1">
                    <x-label for="content" class="mb-1.5">{{ __('Whatsapp Message') }}</x-label>
                    <x-textarea.textarea name="content" id="content" value="{{ $store_settings['content'] ?? '' }}" rows="10" class="w-full" placeholder="{{ __('Enter Whatsapp Message') }}"></x-textarea.textarea>
                </div>
            </div>
        </div>
        
        <div class="mt-8 flex justify-end">
            <x-button.index type="submit" class="px-6">
                {{ __('Save Changes') }}
            </x-button.index>
        </div>
    </x-form.index>
</div>
