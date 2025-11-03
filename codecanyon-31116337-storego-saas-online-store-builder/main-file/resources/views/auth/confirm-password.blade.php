@extends('layouts-1.auth')

@section('page-title')
    {{ __('Confirm Password') }}
@endsection

@section('content')
    <div class="w-full max-w-md">
        <!-- Confirm Password Card -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl dark:shadow-2xl p-8 transition-all duration-300 hover:shadow-2xl">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-2">{{ __('Confirm Password') }}</h2>
                <p class="text-gray-600 dark:text-gray-400">{{ __('Please confirm your password before continuing.') }}</p>
            </div>

            <form method="POST" action="{{ route('password.confirm') }}" class="space-y-6 needs-validation" novalidate>
                @csrf

                <!-- Password Field -->
                <div class="group">
                    <x-label for="password" class="mb-2">{{ __('Password') }}</x-label>
                    <x-input.input 
                        id="password"
                        name="password"
                        type="password"
                        required
                        placeholder="{{ __('Enter your password') }}"
                        :error="$errors->has('password')"
                    />
                    @error('password')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-400 animate-shake">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <x-button.index type="submit" size="lg" class="w-full py-3 px-4 rounded-lg transition-all duration-200 transform hover:scale-[1.02] active:scale-[0.98] shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed">
                    {{ __('Confirm Password') }}
                </x-button.index>

                <!-- Forgot Password Link -->
                @if (Route::has('password.request'))
                    <div class="text-center pt-6 border-t border-gray-200 dark:border-gray-700">
                        <a href="{{ route('password.request') }}" class="text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200 transition-colors hover:underline">
                            {{ __('Forgot Your Password?') }}
                        </a>
                    </div>
                @endif
            </form>
        </div>
    </div>
@endsection