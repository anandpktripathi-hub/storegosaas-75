@props(['key', 'other_feature', 'feature_image'])

<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Edit Feature Block') }}</x-dialog.title>
    </x-dialog.header>

    <x-form.index action="{{ route('features_update', $key) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 py-4">
            <div class="grid grid-cols-1">
                <x-label for="other_features_heading" class="block text-sm font-medium mb-1.5">{{ __('Heading') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="other_features_heading" id="other_features_heading" value="{{ $other_feature['other_features_heading'] ?? '' }}" placeholder="{{ __('Enter Heading') }}" class="w-full" required />
            </div>
            <div class="grid grid-cols-1">
                <x-summernote name="other_featured_description" id="other_featured_description_{{ $key }}" label="{{ __('Description') }}" :value="$other_feature['other_featured_description'] ?? ''" placeholder="{{ __('Enter Description') }}" />
            </div>
            <div class="grid grid-cols-1">
                <x-label for="other_feature_buy_now_link" class="block text-sm font-medium mb-1.5">{{ __('Buy Now Link') }}</x-label>
                <x-input.input type="text" name="other_feature_buy_now_link" id="other_feature_buy_now_link" value="{{ $other_feature['other_feature_buy_now_link'] ?? '' }}" placeholder="{{ __('Enter Buy Now Link') }}" class="w-full" required />
            </div>
            <div class="grid grid-cols-1">
                <x-label for="other_features_image" class="block text-sm font-medium mb-1.5">{{ __('Image') }}</x-label>
                <x-file-upload.compact name="other_features_image">
                </x-file-upload.compact>
                @if(!empty($other_feature['other_features_image']))
                    <div class="relative rounded-md overflow-hidden border border-gray-200 group w-24 h-24 mt-2 bg-muted">
                        <a href="{{ !empty($other_feature['other_features_image']) ? $feature_image .'/'. $other_feature['other_features_image'] : '' }}" target="_blank">
                            <img id="featuresImg" src="{{ !empty($other_feature['other_features_image']) ? $feature_image .'/'. $other_feature['other_features_image'] : '' }}" alt="Image" class="w-full h-24 object-contain p-1">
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