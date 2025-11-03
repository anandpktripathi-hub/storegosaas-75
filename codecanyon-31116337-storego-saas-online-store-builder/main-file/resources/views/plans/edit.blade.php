@props(['plan', 'arrDuration', 'settings', 'admin_payments_setting', 'templateName', 'currantLang'])

<x-dialog.content size="lg">
    <x-dialog.header>
        <x-dialog.title>{{ __('Edit Plan') }}</x-dialog.title>
        {{-- <x-dialog.description>
            Make changes to user information here. Click save when you're done.
        </x-dialog.description> --}}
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

    <x-form.index action="{{ route('plans.update', $plan->id) }}" method="PUT" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 {{ !empty($settings['chatgpt_key']) ? : 'py-4' }} trial-wrapper">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="grid grid-cols-1 items-center">
                    <x-label for="name" class="block text-sm font-medium mb-1.5">{{ __('Name') }} <x-required></x-required></x-label>
                    <x-input.input type="text" name="name" id="name" value="{{ $plan->name }}" placeholder="{{ __('Enter Name') }}" class="w-full" required />
                </div>
                @if ($plan->id != 1)
                <div class="grid grid-cols-1 items-center">
                    <x-label for="price" class="block text-sm font-medium mb-1.5">{{ __('Price') }} <x-required></x-required></x-label>
                    <x-input.input type="number" name="price" id="price" value="{{ $plan->price }}" placeholder="{{ __('Enter Price') }}" min="0" step="0.01" class="w-full" required />
                </div>

                <div class="grid grid-cols-1">
                    <div>
                        <x-label for="duration" class="block text-sm font-medium mb-1.5">{{ __('Duration') }} <x-required></x-required></x-label>
                        <div class="col-span-3">
                            <x-select name="duration" id="duration" required>
                                @foreach ($arrDuration as $key => $duration)
                                    <x-select.option value="{{ $key }}" :selected="$plan->duration == $key ? true : false">{{ $duration }}</x-select.option>
                                @endforeach
                            </x-select>
                        </div>
                    </div>
                </div>
                @else
                    <input type="hidden" value="Lifetime" name="duration">
                @endif
            
                <div class="grid grid-cols-1 items-center">
                    <x-label for="max_stores" class="block text-sm font-medium mb-1.5">{{ __('Maximum Store') }} <x-required></x-required></x-label>
                    <x-input.input type="number" name="max_stores" id="max_stores" value="{{ $plan->max_stores }}" placeholder="{{ __('Enter Max Store') }}" class="w-full" required />
                    <span><small>{{ __("Note: '-1' for Unlimited") }}</small></span>
                </div>

                <div class="grid grid-cols-1 items-center">
                    <x-label for="max_products" class="block text-sm font-medium mb-1.5">{{ __('Maximum Products Per Store') }} <x-required></x-required></x-label>
                    <x-input.input type="number" name="max_products" id="max_products" value="{{ $plan->max_products }}" placeholder="{{ __('Enter Max Products') }}" class="w-full" required />
                    <span><small>{{ __("Note: '-1' for Unlimited") }}</small></span>
                </div>

                <div class="grid grid-cols-1 items-center">
                    <x-label for="max_users" class="block text-sm font-medium mb-1.5">{{ __('Maximum Users Per Store') }} <x-required></x-required></x-label>
                    <x-input.input type="number" name="max_users" id="max_users" value="{{ $plan->max_users }}" placeholder="{{ __('Enter Max Users') }}" class="w-full" required />
                    <span><small>{{ __("Note: '-1' for Unlimited") }}</small></span>
                </div>

                <div class="grid grid-cols-1 items-center">
                    <x-label for="storage_limit" class="block text-sm font-medium mb-1.5">{{ __('Storage Limit') }} <x-required></x-required></x-label>
                    <x-input.input type="number" name="storage_limit" id="storage_limit" value="{{ $plan->storage_limit }}" placeholder="{{ __('Enter Storage Limit') }}" class="w-full" required />
                    {{-- <span class="input-group-text bg-transparent">{{__('MB')}}</span> --}}
                    <span><small>{{ __("Note: '-1' for Unlimited") }}</small></span>
                </div>
                <div class="grid grid-cols-1 items-center">
                </div>

                <div class="flex items-between gap-2">
                    <x-switch name="enable_custdomain" id="enable_custdomain" :checked="$plan->enable_custdomain == 'on' ? true : false" class="" />
                    <x-label for="enable_custdomain" class="block text-sm font-medium mb-1.5">{{ __('Enable Domain') }}</x-label>
                </div>
                <div class="flex items-between gap-2">
                    <x-switch name="enable_custsubdomain" id="enable_custsubdomain" :checked="$plan->enable_custsubdomain == 'on' ? true : false" class="" />
                    <x-label for="enable_custsubdomain" class="block text-sm font-medium mb-1.5">{{ __('Enable Sub Domain') }}</x-label>
                </div>
                <div class="flex items-between gap-2">
                    <x-switch name="additional_page" id="additional_page" :checked="$plan->additional_page == 'on' ? true : false" class="" />
                    <x-label for="additional_page" class="block text-sm font-medium mb-1.5">{{ __('Enable Additional Page') }}</x-label>
                </div>
                <div class="flex items-between gap-2">
                    <x-switch name="blog" id="blog" :checked="$plan->blog == 'on' ? true : false" class="" />
                    <x-label for="blog" class="block text-sm font-medium mb-1.5">{{ __('Enable Blog') }}</x-label>
                </div>
                <div class="flex items-between gap-2">
                    <x-switch name="shipping_method" id="shipping_method" :checked="$plan->shipping_method == 'on' ? true : false" class="" />
                    <x-label for="shipping_method" class="block text-sm font-medium mb-1.5">{{ __('Enable Shipping Method') }}</x-label>
                </div>
                <div class="flex items-between gap-2">
                    <x-switch name="pwa_store" id="pwa_store" :checked="$plan->pwa_store == 'on' ? true : false" class="" />
                    <x-label for="pwa_store" class="block text-sm font-medium mb-1.5">{{ __('Progressive Web App (PWA)') }}</x-label>
                </div>
                <div class="flex items-between gap-2">
                    <x-switch name="enable_chatgpt" id="enable_chatgpt" :checked="$plan->enable_chatgpt == 'on' ? true : false" class="" />
                    <x-label for="enable_chatgpt" class="block text-sm font-medium mb-1.5">{{ __('Enable Chatgpt') }}</x-label>
                </div>
                @if ($plan->id != 1)
                <div class="flex items-between gap-2">
                    <x-switch name="trial" id="trial" :checked="$plan->trial == 'on' ? true : false" class="" />
                    <x-label for="trial" class="block text-sm font-medium mb-1.5">{{ __('Trial is enable(on/off)') }}</x-label>
                </div>
                @endif

            </div>
            <div class="grid grid-cols-1 items-center {{ $plan->trial == 'on' ? '' : 'hidden' }}  plan_div">
                <x-label for="trial_days" class="block text-sm font-medium mb-1.5">{{ __('Trial Days') }} <x-required></x-required></x-label>
                <x-input.input type="number" name="trial_days" id="trial_days" value="{{ $plan->trial_days }}" placeholder="{{ __('Enter Trial days') }}" class="w-full" min="1" step="1" />
            </div>
            <div class="grid grid-cols-1 items-center">
                <x-label for="description" class="block text-sm font-medium mb-1.5">{{ __('Description') }}</x-label>
                <x-textarea.textarea name="description" id="description" value="{{ $plan->description }}" rows="3" class="w-full" placeholder="{{ __('Enter Description') }}"></x-textarea.textarea>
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

<script>
    $(document).on('click', '#trial', function () {
    let wrapper = $(this).closest('.trial-wrapper');

    setTimeout(function () {
        let isEnabled = wrapper.find('input[name="trial"]').val() === 'on';

        if (isEnabled) {
            wrapper.find('.plan_div').removeClass('hidden');
            wrapper.find('.trial_days').attr("required", true);
        } else {
            wrapper.find('.plan_div').addClass('hidden');
            wrapper.find('.trial_days').removeAttr("required");
        }
    }, 10);
});
</script>
