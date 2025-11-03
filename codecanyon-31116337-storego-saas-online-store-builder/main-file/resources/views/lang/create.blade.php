<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Create New Language') }}</x-dialog.title>
    </x-dialog.header>

    <x-form.index action="{{ route('store.language') }}" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 py-4">
            <div class="grid grid-cols-1 items-center">
                <x-label for="code" class="block text-sm font-medium mb-1.5">{{ __('Language Code') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="code" id="code" placeholder="{{ __('Enter Language Code') }}" class="w-full" required />
            </div>

            <div class="grid grid-cols-1 items-center">
                <x-label for="fullname" class="block text-sm font-medium mb-1.5">{{ __('Language Full Name') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="fullname" id="fullname" placeholder="{{ __('Enter Language Full Name') }}" class="w-full" required />
            </div>

            <div class="grid grid-cols-1 items-center">
                <div class="login_field d-none"></div>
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


