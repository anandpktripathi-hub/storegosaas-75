@props(['coupon', 'plan', 'templateName', 'currantLang'])

<x-dialog.content size="lg">
    <x-dialog.header>
        <x-dialog.title>{{ __('Edit Coupon') }}</x-dialog.title>
    </x-dialog.header>

<div class="main-form-data">
    @if($plan->enable_chatgpt == 'on')
        <div class="grid grid-cols-1 items-center gap-4">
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
    <x-form.index action="{{ route('product-coupon.update', $coupon->id) }}" method="PUT" id="product-coupon-store" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 {{ $plan->enable_chatgpt == 'on' ? : 'py-4' }}">
            <div class="grid grid-cols-1 items-center">
                <x-label for="name" class="block text-sm font-medium mb-1.5">{{ __('Name') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="name" id="name" value="{{ $coupon->name }}" placeholder="{{ __('Enter Name') }}" class="w-full" required />
            </div>
            <div class="flex items-between gap-2">
                <x-switch name="enable_flat" id="enable_flat" :checked="$coupon->enable_flat == 'on' ? true : false" class="enable_flat" />
                <x-label for="enable_flat" class="block text-sm font-medium mb-1.5">{{ __('Flat Discount') }}</x-label>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="grid grid-cols-1 items-center nonflat_discount" style="{{ $coupon->enable_flat == 'on' ? 'display: none;' : '' }}">
                    <x-label for="discount" class="block text-sm font-medium mb-1.5">{{ __('Discount') }} <x-required></x-required></x-label>
                    <x-input.input type="number" name="discount" id="discount" value="{{ $coupon->discount }}" placeholder="{{ __('Enter Discount') }}" min="0" step="0.01" class="w-full" />
                    <small>{{__('Note: Discount in Percentage')}}</small>
                </div>
                <div class="grid grid-cols-1 items-center flat_discount" style="{{ $coupon->enable_flat == 'on' ? '' : 'display: none;' }}">
                    <x-label for="pro_flat_discount" class="block text-sm font-medium mb-1.5">{{ __('Flat Discount') }} <x-required></x-required></x-label>
                    <x-input.input type="number" name="pro_flat_discount" id="pro_flat_discount" value="{{ $coupon->flat_discount }}" placeholder="{{ __('Enter Flat Discount') }}" min="0" step="0.01" class="w-full" />
                    <small>{{__('Note: Discount in Value')}}</small>
                </div>

                <div>
                    <x-label for="limit" class="block text-sm font-medium mb-1.5">{{ __('Limit') }} <x-required></x-required></x-label>
                    <x-input.input type="number" name="limit" id="limit" value="{{ $coupon->limit }}" placeholder="{{ __('Enter Limit') }}" min="0" class="w-full" required />
                </div>
            </div>
            <div class="grid grid-cols-1 items-center">
                <x-label for="code" class="block text-sm font-medium mb-1.5">{{ __('Code') }} <x-required></x-required></x-label>
                <div class="flex">
                    <x-input.input type="text" name="code" id="auto-code" value="{{ $coupon->code }}" placeholder="{{ __('Enter Code') }}" class="w-full" />
                    <x-button.index type="button" id="code-generate">
                        <x-icons name="history"></x-icons>
                        {{ __(' Generate') }}
                    </x-button.index>
                </div>
            </div>
        </div>
        
        <x-dialog.footer>
            <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
            <x-button.index type="submit">
                {{ __('Update') }}
            </x-button.index>
        </x-dialog.footer>
    </x-form.index>
</div>
</x-dialog.content>

