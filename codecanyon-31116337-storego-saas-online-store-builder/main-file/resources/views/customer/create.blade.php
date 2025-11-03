<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Create New Customer') }}</x-dialog.title>
    </x-dialog.header>

    <!-- Form -->
    <x-form.index action="{{ route('customer.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="space-y-4 py-4 ">
            <!-- Full Name -->
            <div>
                <x-label for="name" class="mb-1.5">
                    {{ __('Full Name') }}<x-required></x-required>
                </x-label>
                <x-input.input 
                    type="text" 
                    name="name" 
                    id="name"
                    placeholder="{{ __('Enter Full Name') }}" 
                    required 
                    class="w-full" />
                @error('name')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <x-label for="email" class="mb-1.5">
                    {{ __('Email') }}<x-required></x-required>
                </x-label>
                <x-input.input 
                    type="email" 
                    name="email" 
                    id="email"
                    placeholder="{{ __('Enter Email') }}" 
                    required 
                    class="w-full" />
                @error('email')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Phone Number -->
            <div>
                <x-label for="phone_number" class="mb-1.5">
                    {{ __('Phone Number') }}<x-required></x-required>
                </x-label>
                <x-input.input 
                    type="tel" 
                    name="phone_number" 
                    id="phone_number"
                    placeholder="{{ __('Enter Phone Number') }}" 
                    required 
                    class="w-full" />
                @error('phone_number')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <x-label for="password" class="mb-1.5">
                    {{ __('Password') }}<x-required></x-required>
                </x-label>
                <x-input.input 
                    type="password" 
                    name="password" 
                    id="password"
                    placeholder="{{ __('Enter Password') }}" 
                    required 
                    class="w-full" />
                @error('password')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div>
                <x-label for="password_confirmation" class="mb-1.5">
                    {{ __('Confirm Password') }}<x-required></x-required>
                </x-label>
                <x-input.input 
                    type="password" 
                    name="password_confirmation" 
                    id="password_confirmation"
                    placeholder="{{ __('Enter Confirm Password') }}" 
                    required 
                    class="w-full" />
                @error('password_confirmation')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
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