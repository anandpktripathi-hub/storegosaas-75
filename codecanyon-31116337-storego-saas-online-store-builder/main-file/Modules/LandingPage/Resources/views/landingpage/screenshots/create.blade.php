<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Create New Screenshot') }}</x-dialog.title>
    </x-dialog.header>

    <x-form.index action="{{ route('screenshots_store') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 py-4">
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <x-label for="screenshots_heading" class="block text-sm font-medium mb-1.5">{{ __('Heading') }} <x-required></x-required></x-label>
                    <x-input.input type="text" name="screenshots_heading" id="screenshots_heading" value="" placeholder="{{ __('Enter Heading') }}" class="w-full" required />
                </div>
                <div>
                    <x-label for="screenshots" class="block text-sm font-medium mb-1.5">{{ __('Screenshots') }}</x-label>
                    <x-file-upload.compact name="screenshots">
                    </x-file-upload.compact>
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
