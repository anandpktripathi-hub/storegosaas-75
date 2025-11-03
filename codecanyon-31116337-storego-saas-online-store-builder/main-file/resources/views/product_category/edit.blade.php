@props(['product_category', 'product_category_image', 'plan', 'templateName', 'currantLang'])

<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Edit Product Category') }}</x-dialog.title>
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
    <x-form.index action="{{ route('product_categorie.update', $product_category->id) }}" method="PUT" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 {{ $plan->enable_chatgpt == 'on' ? : 'py-4' }}">
            <div class="grid grid-cols-1 items-center">
                <x-label for="name" class="block text-sm font-medium mb-1.5">{{ __('Name') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="name" id="name" value="{{ $product_category->name }}" placeholder="{{ __('Enter Name') }}" class="w-full" required />
            </div>
            <div class="grid grid-cols-1 items-center">
                <x-label for="categorie_img" class="block text-sm font-medium mb-1.5">{{ __('Category Image') }}</x-label>
                <x-file-upload.compact name="categorie_img">
                </x-file-upload.compact>
                @if(!empty($product_category->categorie_img))
                    <div class="relative rounded-md overflow-hidden border border-gray-200 group w-24 h-24 mt-2 bg-muted">
                        <a href="{{ !empty($product_category->categorie_img) ? $product_category_image .'/'. $product_category->categorie_img : '' }}" target="_blank">
                            <img id="catImg" src="{{ !empty($product_category->categorie_img) ? $product_category_image .'/'. $product_category->categorie_img : '' }}" alt="Image" class="w-full h-24 object-contain p-1">
                        </a>
                    </div>
                @endif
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