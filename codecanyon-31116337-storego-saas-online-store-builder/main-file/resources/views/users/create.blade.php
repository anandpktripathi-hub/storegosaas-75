@props(['roles'])

<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Create New User') }}</x-dialog.title>
    </x-dialog.header>

    <x-form.index action="{{ route('users.store') }}" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 py-4">
            <div class="grid grid-cols-1 items-center">
                <x-label for="name" class="block text-sm font-medium mb-1.5">{{ __('Name') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="name" id="name" placeholder="{{ __('Enter Name') }}" class="w-full" required />
            </div>
            <div class="grid grid-cols-1 items-center">
                <x-label for="email" class="block text-sm font-medium mb-1.5">{{ __('Email') }} <x-required></x-required></x-label>
                <x-input.input type="email" name="email" id="email" placeholder="{{ __('Enter Email') }}" class="w-full" required />
            </div>
            <div class="grid grid-cols-1 items-center">
                <x-label for="role" class="block text-sm font-medium mb-1.5">{{ __('User Role') }} <x-required></x-required></x-label>
                <x-select id="role" name="role" class="mt-1 block w-full">
                    <x-select.option value="">{{ __('Select Role') }}</x-select.option>
                    @foreach ($roles as $key => $role)
                        <x-select.option value="{{ $key }}">{{ $role }}</x-select.option>
                    @endforeach
                </x-select>
            </div>
            <div class="grid grid-cols-2 items-center">
                <div class="flex justify-between">
                    <x-label for="password_switch" class="block text-sm font-medium mb-1.5">{{ __('Login is enable') }}</x-label>
                    <x-switch name="password_switch" id="password_switch" :checked="false" class="" />
                </div>
            </div>
            <div class="grid grid-cols-1 items-center ps_div hidden">
                <x-label for="password" class="block text-sm font-medium mb-1.5">{{ __('Password') }} <x-required></x-required></x-label>
                <x-input.input type="password" name="password" id="password" placeholder="{{ __('Enter Password') }}" class="w-full" required />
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