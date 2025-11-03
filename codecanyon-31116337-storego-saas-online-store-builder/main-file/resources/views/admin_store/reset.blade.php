@props(['user'])

<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Reset Password') }}</x-dialog.title>
    </x-dialog.header>

    <x-form.index action="{{ route('user.password.update', $user->id) }}" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 py-4">
            <div class="grid grid-cols-1 items-center">
                <x-label for="password" class="block text-sm font-medium mb-1.5">{{ __('Password') }} <x-required></x-required></x-label>
                <x-input.input type="password" name="password" id="password" autocomplete="new-password" placeholder="{{ __('Enter Password') }}" class="w-full" required />
            </div>

            <div class="grid grid-cols-1 items-center">
                <x-label for="password_confirmation" class="block text-sm font-medium mb-1.5">{{ __('Confirm Password') }} <x-required></x-required></x-label>
                <x-input.input type="password" name="password_confirmation" id="password-confirm" autocomplete="new-password" placeholder="{{ __('Enter Confirm Password') }}" class="w-full" required />
            </div>

            <div class="grid grid-cols-1 items-center">
                <div class="login_field d-none"></div>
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
