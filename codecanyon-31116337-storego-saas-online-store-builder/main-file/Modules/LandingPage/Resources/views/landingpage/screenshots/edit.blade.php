@props(['key', 'screenshot', 'screenshot_image'])

<x-dialog.content size="lg">
    <x-dialog.header>
        <x-dialog.title>{{ __('Edit Screenshot') }}</x-dialog.title>
    </x-dialog.header>

    <x-form.index action="{{ route('screenshots_update', $key) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 py-4">
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <x-label for="screenshots_heading" class="block text-sm font-medium mb-1.5">{{ __('Heading') }} <x-required></x-required></x-label>
                    <x-input.input type="text" name="screenshots_heading" id="screenshots_heading" value="{{ $screenshot['screenshots_heading'] ?? '' }}" placeholder="{{ __('Enter Heading') }}" class="w-full" required />
                </div>
                <div>
                    <x-label for="screenshots" class="block text-sm font-medium mb-1.5">{{ __('Screenshot') }}</x-label>
                    <x-file-upload.compact name="screenshots">
                    </x-file-upload.compact>
                    @if(!empty($screenshot['screenshots']))
                        <div class="relative rounded-md overflow-hidden border border-gray-200 group w-24 h-24 mt-2 bg-muted">
                            <a href="{{ !empty($screenshot['screenshots']) ? $screenshot_image .'/'. $screenshot['screenshots'] : '' }}" target="_blank">
                                <img id="featuresImg" src="{{ !empty($screenshot['screenshots']) ? $screenshot_image .'/'. $screenshot['screenshots'] : '' }}" alt="Image" class="w-full h-24 object-contain p-1">
                            </a>
                        </div>
                    @endif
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
</x-dialog.content>
