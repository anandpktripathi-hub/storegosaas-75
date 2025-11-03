@props(['pageoption', 'plan', 'templateName', 'currantLang'])

<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Edit Custom Page') }}</x-dialog.title>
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
    <x-form.index action="{{ route('custom-page.update', $pageoption->id) }}" method="PUT" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 {{ $plan->enable_chatgpt == 'on' ? : 'py-4' }}">
            <div class="grid grid-cols-1 items-center">
                <x-label for="name" class="block text-sm font-medium mb-1.5">{{ __('Name') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="name" id="name" value="{{ $pageoption->name }}" placeholder="{{ __('Enter Name') }}" class="w-full" required />
            </div>
            <div class="grid grid-cols-2 items-center">
                <div class="flex justify-between">
                    <x-label for="enable_page_header" class="text-sm font-medium">{{ __('Page Header Display') }}</x-label>
                    <x-switch name="enable_page_header" id="enable_page_header" :checked="$pageoption->enable_page_header == 'on' ? true : false" />
                </div>
            </div>
            <div class="grid grid-cols-1 items-center">
                <x-summernote name="contents" id="contents_{{ $pageoption->id }}" label="{{ __('Content') }}" :value="$pageoption->contents ?? ''" placeholder="{{ __('Enter Content') }}" />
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
