@props(['key', 'feature', 'feature_image'])

<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Edit Feature') }}</x-dialog.title>
    </x-dialog.header>

    <x-form.index action="{{ route('feature_update', $key) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 py-4">
            <div class="grid grid-cols-1">
                <x-label for="feature_heading" class="block text-sm font-medium mb-1.5">{{ __('Heading') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="feature_heading" id="feature_heading" value="{{ $feature['feature_heading'] ?? '' }}" placeholder="{{ __('Enter Heading') }}" class="w-full" required />
            </div>
            <div class="grid grid-cols-1">
                <x-summernote name="feature_description" id="feature_description_{{ $key }}" label="{{ __('Description') }}" :value="$feature['feature_description'] ?? ''" placeholder="{{ __('Enter Description') }}" />
            </div>
            <div class="grid grid-cols-1">
                <x-label for="feature_logo" class="block text-sm font-medium mb-1.5">{{ __('Logo') }}</x-label>
                <x-file-upload.compact name="feature_logo">
                </x-file-upload.compact>
                @if(!empty($feature['feature_logo']))
                    <div class="relative rounded-md overflow-hidden border border-gray-200 group w-24 h-24 mt-2 bg-muted">
                        <a href="{{ !empty($feature['feature_logo']) ? $feature_image .'/'. $feature['feature_logo'] : '' }}" target="_blank">
                            <img id="featuresImg" src="{{ !empty($feature['feature_logo']) ? $feature_image .'/'. $feature['feature_logo'] : '' }}" alt="Image" class="w-full h-24 object-contain p-1">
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
</x-dialog.content>
