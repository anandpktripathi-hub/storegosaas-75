@props(['blog_image', 'plan', 'templateName', 'currantLang'])

<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Create New Blog') }}</x-dialog.title>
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
    <x-form.index action="{{ route('blog.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 {{ $plan->enable_chatgpt == 'on' ? : 'py-4' }}">
            <div class="grid grid-cols-1 items-center">
                <x-label for="title" class="block text-sm font-medium mb-1.5">{{ __('Title') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="title" id="title" value="" placeholder="{{ __('Enter Title') }}" class="w-full" required />
            </div>

            <div class="grid grid-cols-1 items-center">
                <x-summernote name="detail" id="detail" label="{{ __('Detail') }}" placeholder="{{ __('Enter Detail') }}" />
            </div>

            <div class="grid grid-cols-1 items-center">
                <x-label for="blog_cover_image" class="block text-sm font-medium mb-1.5">{{ __('Image') }}</x-label>
                <x-file-upload.compact name="blog_cover_image">
                </x-file-upload.compact>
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
