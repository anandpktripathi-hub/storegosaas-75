@props(['locations', 'plan', 'templateName', 'currantLang'])

<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Edit Shipping') }}</x-dialog.title>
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
    <x-form.index action="{{ route('shipping.update', $shipping->id) }}" method="PUT" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 {{ $plan->enable_chatgpt == 'on' ? : 'py-4' }}">
            <div class="grid grid-cols-1 items-center">
                <x-label for="name" class="block text-sm font-medium mb-1.5">{{ __('Name') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="name" id="name" value="{{ $shipping->name }}" placeholder="{{ __('Enter Name') }}" class="w-full" required />
            </div>

            <div class="grid grid-cols-1 items-center">
                <x-label for="price" class="block text-sm font-medium mb-1.5">{{ __('Price') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="price" id="price" value="{{ $shipping->price }}" placeholder="{{ __('Enter Price') }}" class="w-full" required />
            </div>

            <div class="grid grid-cols-1 items-center">
                <x-label for="location" class="block text-sm font-medium mb-1.5">{{ __('Location') }} <x-required></x-required></x-label>
                <x-select id="location" name="location[]" class="mt-1 block w-full" :value="$shipping->location_id" multiple>
                    @foreach ($locations->pluck('name', 'id') as $key => $location)
                        <x-select.option value="{{ $key }}">{{ $location }}</x-select.option>
                    @endforeach
                </x-select>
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
