@props(['slug', 'id'])

<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Create New Review') }}</x-dialog.title>
    </x-dialog.header>

    <x-form.index action="{{ route('stor_rating',[$slug,$id]) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 py-4">
            <div class="grid grid-cols-1 items-center">
                <x-label for="name" class="block text-sm font-medium mb-1.5">{{ __('Name') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="name" id="name" value="" placeholder="{{ __('Enter Name') }}" class="w-full" required />
            </div>

            <div class="grid grid-cols-1 items-center">
                <x-label for="title" class="block text-sm font-medium mb-1.5">{{ __('Title') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="title" id="title" value="" placeholder="{{ __('Enter Title') }}" class="w-full" required />
            </div>

            <div class="grid grid-cols-1 items-center">
                <x-label for="rate" class="block text-sm font-medium mb-1.5">{{ __('Rating') }} <x-required></x-required></x-label>
                <x-radio.index name="rate" id="rate">
                    <x-radio.star value="1" maxStars="5" color="yellow"></x-radio.star>
                </x-radio.index>
            </div>

            <div class="grid grid-cols-1 items-center">
                <x-label for="description" class="block text-sm font-medium mb-1.5">{{ __('Description') }}</x-label>
                <x-textarea.textarea name="description" id="description" placeholder="{{ __('Enter Description') }}" rows="3" class="w-full"></x-textarea.textarea>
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
