@props(['user', 'roles'])

<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Edit User') }}</x-dialog.title>
    </x-dialog.header>

    <x-form.index action="{{ route('users.update', $user->id) }}" method="PUT" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 py-4">
            <div class="grid grid-cols-1 items-center">
                <x-label for="name" class="block text-sm font-medium mb-1.5">{{ __('Name') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="name" id="name" value="{{ $user->name }}" placeholder="{{ __('Enter Name') }}" class="w-full" required />
            </div>
            <div class="grid grid-cols-1 items-center">
                <x-label for="email" class="block text-sm font-medium mb-1.5">{{ __('Email') }} <x-required></x-required></x-label>
                <x-input.input type="email" name="email" id="email" value="{{ $user->email }}" placeholder="{{ __('Enter Email') }}" class="w-full" required />
            </div>
            <div class="grid grid-cols-1 items-center">
                <x-label for="role" class="block text-sm font-medium mb-1.5">{{ __('User Role') }} <x-required></x-required></x-label>
                <x-select id="role" name="role" class="mt-1 block w-full" :value="$user->roles->first()->id">
                    <x-select.option value="">{{ __('Select Role') }}</x-select.option>
                    @foreach ($roles as $key => $role)
                        <x-select.option value="{{ $key }}">{{ $role }}</x-select.option>
                    @endforeach
                </x-select>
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
