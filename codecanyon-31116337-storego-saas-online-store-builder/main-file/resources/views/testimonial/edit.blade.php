@props(['testimonial', 'testimonial_image'])

<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Edit Testimonial') }}</x-dialog.title>
    </x-dialog.header>

    <x-form.index action="{{ route('testimonial.update', $testimonial->id) }}" method="PUT" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 py-4">
            <div class="grid grid-cols-1 items-center">
                <x-label for="title" class="block text-sm font-medium mb-1.5">{{ __('Title') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="title" id="title" value="{{ $testimonial->title }}" placeholder="{{ __('Enter Title') }}" class="w-full" required />
            </div>

            <div class="grid grid-cols-1 items-center">
                <x-label for="sub_title" class="block text-sm font-medium mb-1.5">{{ __('Sub Title') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="sub_title" id="sub_title" value="{{ $testimonial->sub_title }}" placeholder="{{ __('Enter Sub Title') }}" class="w-full" required />
            </div>

            <div class="grid grid-cols-1 items-center">
                <x-label for="rate" class="block text-sm font-medium mb-1.5">{{ __('Rating') }} <x-required></x-required></x-label>
                <x-radio.index name="rate" id="rate" value="{{ $testimonial->ratting }}">
                    <x-radio.star value="1" maxStars="5" color="yellow"></x-radio.star>
                </x-radio.index>
            </div>

            <div class="grid grid-cols-1 items-center">
                <x-label for="description" class="block text-sm font-medium mb-1.5">{{ __('Description') }}</x-label>
                <x-textarea.textarea name="description" id="description" rows="3" class="w-full" :value="$testimonial->description ??''" placeholder="{{ __('Enter Description') }}"></x-textarea.textarea>
            </div>

            <div class="grid grid-cols-1 items-center">
                <x-label for="image" class="block text-sm font-medium mb-1.5">{{ __('Image') }}</x-label>
                <x-file-upload.compact name="image">
                </x-file-upload.compact>
                @if(!empty($testimonial->image))
                    <div class="relative rounded-md overflow-hidden border border-gray-200 group w-24 h-24 mt-2 bg-muted">
                        <a href="{{ !empty($testimonial->image) ? $testimonial_image .'/'. $testimonial->image : '' }}" target="_blank">
                            <img id="testimonialImg" src="{{ !empty($testimonial->image) ? $testimonial_image .'/'. $testimonial->image : '' }}" alt="Image" class="w-full h-24 object-contain p-1">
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
