<x-dialog.content size="lg">
    <x-dialog.header>
        <x-dialog.title>{{ __('Create New Testimonial') }}</x-dialog.title>
    </x-dialog.header>

    <x-form.index action="{{ route('testimonials_store') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 py-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <x-label for="testimonials_title" class="block text-sm font-medium mb-1.5">{{ __('Title') }} <x-required></x-required></x-label>
                    <x-input.input type="text" name="testimonials_title" id="testimonials_title" value="" placeholder="{{ __('Enter Title') }}" class="w-full" required />
                </div>

                <div>
                    <x-label for="testimonials_star" class="block text-sm font-medium mb-1.5">{{ __('Star') }} <x-required></x-required></x-label>
                    <x-radio.index name="testimonials_star" id="testimonials_star">
                        <x-radio.star value="1" maxStars="5" color="yellow"></x-radio.star>
                    </x-radio.index>
                </div>
            </div>
            <div class="grid grid-cols-2">
                <div class="col-span-2">
                    <x-label for="testimonials_description" class="block text-sm font-medium mb-1.5">{{ __('Description') }}</x-label>
                    <x-textarea.textarea name="testimonials_description" id="testimonials_description" placeholder="{{ __('Enter Description') }}" rows="3" class="w-full"></x-textarea.textarea>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <x-label for="testimonials_user" class="block text-sm font-medium mb-1.5">{{ __('User Name') }} <x-required></x-required></x-label>
                    <x-input.input type="text" name="testimonials_user" id="testimonials_user" value="" placeholder="{{ __('Enter User Name') }}" class="w-full" required />
                </div>

                <div>
                    <x-label for="testimonials_designation" class="block text-sm font-medium mb-1.5">{{ __('Designation') }} <x-required></x-required></x-label>
                    <x-input.input type="text" name="testimonials_designation" id="testimonials_designation" value="" placeholder="{{ __('Enter Designation') }}" class="w-full" required />
                </div>
            </div>
            <div>
                <x-label for="testimonials_user_avtar" class="block text-sm font-medium mb-1.5">{{ __('User Avatar') }}</x-label>
                <x-file-upload.compact name="testimonials_user_avtar">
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