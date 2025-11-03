@props(['arrDuration', 'settings', 'admin_payments_setting', 'templateName', 'currantLang'])

<x-dialog.content size="lg">
    <x-dialog.header>
        <x-dialog.title>{{ __('Create New Plan') }}</x-dialog.title>
    </x-dialog.header>


<div class="main-form-data">
    @if(!empty($settings['chatgpt_key']))
        <div class="grid grid-cols-1 gap-6">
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
        </div>
    @endif
    
    <x-form.index action="{{ route('plans.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 {{ !empty($settings['chatgpt_key']) ? : 'py-4' }}">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="grid grid-cols-1 items-center">
                    <x-label for="name" class="block text-sm font-medium mb-1.5">{{ __('Name') }} <x-required></x-required></x-label>
                    <x-input.input type="text" name="name" id="name" value="" placeholder="{{ __('Enter Name') }}" class="w-full" required />
                </div>

                <div class="grid grid-cols-1 items-center">
                    <x-label for="price" class="block text-sm font-medium mb-1.5">{{ __('Price') }} <x-required></x-required></x-label>
                    <x-input.input type="number" name="price" id="price" value="" placeholder="{{ __('Enter Price') }}" min="0" step="0.01" class="w-full" required />
                </div>

                <div class="grid grid-cols-1">
                    <div>
                        <x-label for="duration" class="block text-sm font-medium mb-1.5">{{ __('Duration') }} <x-required></x-required></x-label>
                        <div class="col-span-3">
                            <x-select name="duration" id="duration" required>
                                @foreach ($arrDuration as $key => $duration)
                                    <x-select.option value="{{ $key }}">{{ $duration }}</x-select.option>
                                @endforeach
                            </x-select>
                        </div>
                    </div>
                </div>
            
                <div class="grid grid-cols-1 items-center">
                    <x-label for="max_stores" class="block text-sm font-medium mb-1.5">{{ __('Maximum Store') }} <x-required></x-required></x-label>
                    <x-input.input type="number" name="max_stores" id="max_stores" value="" placeholder="{{ __('Enter Max Store') }}" class="w-full" required />
                    <span><small>{{ __("Note: '-1' for Unlimited") }}</small></span>
                </div>

                <div class="grid grid-cols-1 items-center">
                    <x-label for="max_products" class="block text-sm font-medium mb-1.5">{{ __('Maximum Products Per Store') }} <x-required></x-required></x-label>
                    <x-input.input type="number" name="max_products" id="max_products" value="" placeholder="{{ __('Enter Max Products') }}" class="w-full" required />
                    <span><small>{{ __("Note: '-1' for Unlimited") }}</small></span>
                </div>

                <div class="grid grid-cols-1 items-center">
                    <x-label for="max_users" class="block text-sm font-medium mb-1.5">{{ __('Maximum Users Per Store') }} <x-required></x-required></x-label>
                    <x-input.input type="number" name="max_users" id="max_users" value="" placeholder="{{ __('Enter Max Users') }}" class="w-full" required />
                    <span><small>{{ __("Note: '-1' for Unlimited") }}</small></span>
                </div>

                <div class="grid grid-cols-1 items-center">
                    <x-label for="storage_limit" class="block text-sm font-medium mb-1.5">{{ __('Storage Limit') }} <x-required></x-required></x-label>
                    <x-input.input type="number" name="storage_limit" id="storage_limit" value="" placeholder="{{ __('Enter Storage Limit') }}" class="w-full" required />
                    {{-- <span class="input-group-text bg-transparent">{{__('MB')}}</span> --}}
                    <span><small>{{ __("Note: '-1' for Unlimited") }}</small></span>
                </div>
                <div class="grid grid-cols-1 items-center">
                </div>

                <div class="flex items-between gap-2">
                    <x-switch name="enable_custdomain" id="enable_custdomain" :checked="false" class="" />
                    <x-label for="enable_custdomain" class="block text-sm font-medium mb-1.5">{{ __('Enable Domain') }}</x-label>
                </div>
                <div class="flex items-between gap-2">
                    <x-switch name="enable_custsubdomain" id="enable_custsubdomain" :checked="false" class="" />
                    <x-label for="enable_custsubdomain" class="block text-sm font-medium mb-1.5">{{ __('Enable Sub Domain') }}</x-label>
                </div>
                <div class="flex items-between gap-2">
                    <x-switch name="additional_page" id="additional_page" :checked="false" class="" />
                    <x-label for="additional_page" class="block text-sm font-medium mb-1.5">{{ __('Enable Additional Page') }}</x-label>
                </div>
                <div class="flex items-between gap-2">
                    <x-switch name="blog" id="blog" :checked="false" class="" />
                    <x-label for="blog" class="block text-sm font-medium mb-1.5">{{ __('Enable Blog') }}</x-label>
                </div>
                <div class="flex items-between gap-2">
                    <x-switch name="shipping_method" id="shipping_method" :checked="false" class="" />
                    <x-label for="shipping_method" class="block text-sm font-medium mb-1.5">{{ __('Enable Shipping Method') }}</x-label>
                </div>
                <div class="flex items-between gap-2">
                    <x-switch name="pwa_store" id="pwa_store" :checked="false" class="" />
                    <x-label for="pwa_store" class="block text-sm font-medium mb-1.5">{{ __('Progressive Web App (PWA)') }}</x-label>
                </div>
                <div class="flex items-between gap-2">
                    <x-switch name="enable_chatgpt" id="enable_chatgpt" :checked="false" class="" />
                    <x-label for="enable_chatgpt" class="block text-sm font-medium mb-1.5">{{ __('Enable Chatgpt') }}</x-label>
                </div>
                <div class="flex items-between gap-2">
                    <x-switch name="trial" id="trial" :checked="false" class="" />
                    <x-label for="trial" class="block text-sm font-medium mb-1.5">{{ __('Trial is enable(on/off)') }}</x-label>
                </div>

            </div>
            <div class="grid grid-cols-1 items-center hidden plan_div">
                <x-label for="trial_days" class="block text-sm font-medium mb-1.5">{{ __('Trial Days') }} <x-required></x-required></x-label>
                <x-input.input type="number" name="trial_days" id="trial_days" value="" placeholder="{{ __('Enter Trial days') }}" class="w-full" min="1" step="1" />
            </div>
            <div class="grid grid-cols-1 items-center">
                <x-label for="description" class="block text-sm font-medium mb-1.5">{{ __('Description') }}</x-label>
                <x-textarea.textarea name="description" id="description" rows="3" class="w-full" placeholder="{{ __('Enter Description') }}"></x-textarea.textarea>
            </div>
        </div>
        
        <x-dialog.footer>
            <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
            <x-button.index type="submit">
                {{ __('Create') }}
            </x-button.index>
        </x-dialog.footer>
    </x-form.index>
</div>
</x-dialog.content>


<script>
    $(document).on('click', '#trial', function () {
        setTimeout(function () {
            const isEnabled = $('input[name="trial"]').val() === 'on';

            if (isEnabled) {
                $('.plan_div').removeClass('hidden');
                $('#trial_days').attr("required", true);
            } else {
                $('.plan_div').addClass('hidden');
                $('#trial_days').removeAttr("required");
            }
        }, 10);
    });
</script>
