<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Create New Feature') }}</x-dialog.title>
    </x-dialog.header>

    <x-form.index action="{{ route('feature_store') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 py-4">
            <div class="grid grid-cols-1">
                <x-label for="feature_heading" class="block text-sm font-medium mb-1.5">{{ __('Heading') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="feature_heading" id="feature_heading" value="" placeholder="{{ __('Enter Heading') }}" class="w-full" required />
            </div>
            <div class="grid grid-cols-1">
                <x-summernote name="feature_description" id="feature_description" label="{{ __('Description') }}" placeholder="{{ __('Enter Description') }}" />
            </div>
            <div class="grid grid-cols-1">
                <x-label for="feature_logo" class="block text-sm font-medium mb-1.5">{{ __('Logo') }}</x-label>
                <x-file-upload.compact name="feature_logo">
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
</x-dialog.content>
