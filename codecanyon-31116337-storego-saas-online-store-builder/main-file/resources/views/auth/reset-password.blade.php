@extends('layouts-1.auth')

@section('page-title')
    {{ __('Reset Password') }}
@endsection

@section('content')
    <div class="w-full max-w-md">
        <!-- Reset Password Card -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl dark:shadow-2xl p-8 transition-all duration-300 hover:shadow-2xl">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-2">{{ __('Reset Password') }}</h2>
                <p class="text-gray-600 dark:text-gray-400">{{ __('Enter your new password') }}</p>
            </div>

            <form method="POST" action="{{ route('password.update') }}" class="space-y-6 needs-validation" novalidate>
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <!-- Email Field -->
                <div class="group">
                    <x-label for="email" class="mb-2">{{ __('E-Mail Address') }}</x-label>
                    <x-input.input 
                        id="email"
                        name="email"
                        type="email"
                        required
                        autofocus
                        value="{{ $email ?? old('email') }}"
                        placeholder="{{ __('Enter Email') }}"
                        :error="$errors->has('email')"
                    />
                    @error('email')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-400 animate-shake">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Field -->
                <div class="group">
                    <x-label for="password" class="mb-2">{{ __('Password') }}</x-label>
                    <x-input.input 
                        id="password"
                        name="password"
                        type="password"
                        required
                        placeholder="{{ __('Enter Password') }}"
                        :error="$errors->has('password')"
                    />
                    @error('password')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-400 animate-shake">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password Field -->
                <div class="group">
                    <x-label for="password-confirm" class="mb-2">{{ __('Confirm Password') }}</x-label>
                    <x-input.input 
                        id="password-confirm"
                        name="password_confirmation"
                        type="password"
                        required
                        placeholder="{{ __('Enter Confirm Password') }}"
                    />
                </div>

                <!-- Submit Button -->
                <x-button.index type="submit" size="lg" class="w-full py-3 px-4 rounded-lg transition-all duration-200 transform hover:scale-[1.02] active:scale-[0.98] shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed">
                    {{ __('Reset Password') }}
                </x-button.index>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('custom/libs/jquery/dist/jquery.min.js') }}"></script>
@endpush