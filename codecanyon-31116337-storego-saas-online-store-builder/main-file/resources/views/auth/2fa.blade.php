@extends('layouts-1.auth')

@section('page-title')
    {{ __('Two-Factor Authentication') }}
@endsection

@section('content')
    <div class="w-full max-w-md">
        <!-- 2FA Card -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl dark:shadow-2xl p-8 transition-all duration-300 hover:shadow-2xl">
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-blue-100 dark:bg-blue-900/20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>
                <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-2">{{ __('Two-Factor Authentication') }}</h2>
                <p class="text-gray-600 dark:text-gray-400">{{ __('Please enter the OTP generated on your Authenticator App. Ensure you submit the current one because it refreshes every 30 seconds.') }}</p>
            </div>

            <form method="POST" action="{{ route('2faVerify') }}" class="space-y-6 needs-validation" novalidate>
                @csrf
                <input type="hidden" name="2fa_referrer" value="{{ request()->get('2fa_referrer') ?? URL()->current() }}">

                <!-- OTP Field -->
                <div class="group">
                    <x-label for="one_time_password" class="mb-2">{{ __('One Time Password') }}</x-label>
                    <x-input.input 
                        id="one_time_password"
                        name="one_time_password"
                        type="password"
                        required
                        autofocus
                        placeholder="{{ __('Enter 6-digit code') }}"
                        :error="$errors->any()"
                        class="text-center text-lg tracking-widest"
                    />
                    @if ($errors->any())
                        <div class="mt-2">
                            @foreach ($errors->all() as $error)
                                <p class="text-sm text-red-600 dark:text-red-400 animate-shake">{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Action Buttons -->
                <div class="space-y-3">
                    <!-- Login Button -->
                    <x-button.index type="submit" size="lg" class="w-full py-3 px-4 rounded-lg transition-all duration-200 transform hover:scale-[1.02] active:scale-[0.98] shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed">
                        {{ __('Verify & Login') }}
                    </x-button.index>

                    <!-- Logout Button -->
                    <x-button.index type="button" variant="destructive" size="lg" onclick="event.preventDefault(); document.getElementById('frm-logout').submit();" class="w-full py-3 px-4 rounded-lg transition-all duration-200 transform hover:scale-[1.02] active:scale-[0.98] shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed">
                        {{ __('Logout') }}
                    </x-button.index>
                </div>
            </form>

            <!-- Hidden Logout Form -->
            <form id="frm-logout" action="{{ route('logout') }}" method="POST" class="hidden">
                @csrf
            </form>
        </div>
    </div>
@endsection