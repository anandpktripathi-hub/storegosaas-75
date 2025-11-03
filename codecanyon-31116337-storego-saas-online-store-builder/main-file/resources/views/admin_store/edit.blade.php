@props(['user'])

<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Edit Store') }}</x-dialog.title>
    </x-dialog.header>

    <x-form.index action="{{ route('store-resource.update', $user->id) }}" method="PUT" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 py-4">
            <div class="grid grid-cols-1 items-center">
                <x-label for="name" class="block text-sm font-medium mb-1.5">{{ __('Name') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="name" id="name" value="{{ $user->name }}" placeholder="{{ __('Enter Name') }}" class="w-full" required />
            </div>

            <div class="grid grid-cols-1 items-center">
                <x-label for="email" class="block text-sm font-medium mb-1.5">{{ __('Email') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="email" id="email" value="{{ $user->email }}" placeholder="{{ __('Enter Email') }}" class="w-full" required />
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
