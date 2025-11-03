@props(['key', 'discover', 'discover_image'])

<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Edit Discover') }}</x-dialog.title>
    </x-dialog.header>

    <x-form.index action="{{ route('discover_update', $key) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 py-4">
            <div class="grid grid-cols-1">
                <x-label for="discover_heading" class="block text-sm font-medium mb-1.5">{{ __('Heading') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="discover_heading" id="discover_heading" value="{{ $discover['discover_heading'] ?? '' }}" placeholder="{{ __('Enter Heading') }}" class="w-full" required />
            </div>
            <div class="grid grid-cols-1">
                <x-summernote name="discover_description" id="discover_description_{{ $key }}" label="{{ __('Description') }}" :value="$discover['discover_description'] ?? ''" placeholder="{{ __('Enter Description') }}" />
            </div>
            <div class="grid grid-cols-1">
                <x-label for="discover_logo" class="block text-sm font-medium mb-1.5">{{ __('Logo') }}</x-label>
                <x-file-upload.compact name="discover_logo">
                </x-file-upload.compact>
                @if(!empty($discover['discover_logo']))
                    <div class="relative rounded-md overflow-hidden border border-gray-200 group w-24 h-24 mt-2 bg-muted">
                        <a href="{{ !empty($discover['discover_logo']) ? $discover_image .'/'. $discover['discover_logo'] : '' }}" target="_blank">
                            <img id="featuresImg" src="{{ !empty($discover['discover_logo']) ? $discover_image .'/'. $discover['discover_logo'] : '' }}" alt="Image" class="w-full h-24 object-contain p-1">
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