<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Create New Faq') }}</x-dialog.title>
    </x-dialog.header>

    <x-form.index action="{{ route('faq_store') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 py-4">
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <x-label for="faq_questions" class="block text-sm font-medium mb-1.5">{{ __('Question') }} <x-required></x-required></x-label>
                    <x-input.input type="text" name="faq_questions" id="faq_questions" value="" placeholder="{{ __('Enter Question') }}" class="w-full" required />
                </div>

                <div>
                    <x-summernote name="faq_answer" id="faq_answer" label="{{ __('Answer') }}" placeholder="{{ __('Enter Answer') }}" />
                </div>
            </div>
        </div>
        
        <x-dialog.footer>
            <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
            <x-button.index type="submit">
                {{ __('Create') }}
            </x-button.index>
        </x-dialog.footer>
    </x-form.index>
</x-dialog.content>

