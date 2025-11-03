@props(['testimonial_image'])

<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Create New Testimonial') }}</x-dialog.title>
    </x-dialog.header>

    <x-form.index action="{{ route('testimonial.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 py-4">
            <div class="grid grid-cols-1 items-center">
                <x-label for="title" class="block text-sm font-medium mb-1.5">{{ __('Title') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="title" id="title" value="" placeholder="{{ __('Enter Title') }}" class="w-full" required />
            </div>

            <div class="grid grid-cols-1 items-center">
                <x-label for="sub_title" class="block text-sm font-medium mb-1.5">{{ __('Sub Title') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="sub_title" id="sub_title" value="" placeholder="{{ __('Enter Sub Title') }}" class="w-full" required />
            </div>

            <div class="grid grid-cols-1 items-center">
                <x-label for="rate" class="block text-sm font-medium mb-1.5">{{ __('Rating') }} <x-required></x-required></x-label>
                <x-radio.index name="rate" id="rate">
                    <x-radio.star value="1" maxStars="5" color="yellow"></x-radio.star>
                </x-radio.index>
            </div>

            <div class="grid grid-cols-1 items-center">
                <x-label for="description" class="block text-sm font-medium mb-1.5">{{ __('Description') }}</x-label>
                <x-textarea.textarea name="description" id="description" rows="3" class="w-full" placeholder="{{ __('Enter Description') }}"></x-textarea.textarea>
            </div>

            <div class="grid grid-cols-1 items-center">
                <x-label for="image" class="block text-sm font-medium mb-1.5">{{ __('Image') }}</x-label>
                <x-file-upload.compact name="image">
                </x-file-upload.compact>
                {{-- <x-input.input type="file" name="image" id="image" class="form-control" onchange="document.getElementById('testimonialImg').src = window.URL.createObjectURL(this.files[0])" />
                <img id="testimonialImg" src="" width="20%" class="mt-2"/> --}}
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
