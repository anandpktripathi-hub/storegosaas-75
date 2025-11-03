@extends('layouts-1.auth')

@section('page-title')
    {{ __('Reset Password') }}
@endsection

@php
    $languages = App\Models\Utility::languages();
    $settings = App\Models\Utility::settings();
    
    if (isset($settings['RECAPTCHA_MODULE']) && $settings['RECAPTCHA_MODULE'] == 'yes') {
        config([
            'captcha.secret' => $settings['NOCAPTCHA_SECRET'],
            'captcha.sitekey' => $settings['NOCAPTCHA_SITEKEY'],
            'options' => ['timeout' => 30],
        ]);
    }
@endphp

@section('content')
    <div class="w-full max-w-md">
        <!-- Session Status -->
        @if (session('status'))
            <div class="mb-6 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg animate-fade-in">
                <p class="text-sm text-green-600 dark:text-green-400">{{ session('status') }}</p>
            </div>
        @endif

        <!-- Forgot Password Card -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl dark:shadow-2xl p-8 transition-all duration-300 hover:shadow-2xl">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-2">{{ __('Forgot Password') }}</h2>
                <p class="text-gray-600 dark:text-gray-400">{{ __('Enter your email to receive a password reset link') }}</p>
            </div>

            <form method="POST" action="{{ route('password.email') }}" class="space-y-6 needs-validation" novalidate>
                @csrf

                <!-- Email Field -->
                <div class="group">
                    <x-label for="email" class="mb-2">{{ __('Email') }}</x-label>
                    <x-input.input 
                        id="email"
                        name="email"
                        type="email"
                        required
                        autofocus
                        value="{{ old('email') }}"
                        placeholder="{{ __('Enter Email') }}"
                        :error="$errors->has('email')"
                    />
                    @error('email')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-400 animate-shake">{{ $message }}</p>
                    @enderror
                </div>

                <!-- reCAPTCHA -->
                @if (isset($settings['RECAPTCHA_MODULE']) && $settings['RECAPTCHA_MODULE'] == 'yes')
                    @if (isset($settings['google_recaptcha_version']) && $settings['google_recaptcha_version'] == 'v2')
                        <div class="mb-4">
                            {!! NoCaptcha::display($settings['cust_darklayout']=='on' ? ['data-theme' => 'dark'] : []) !!}
                            @error('g-recaptcha-response')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    @else
                        <input type="hidden" id="g-recaptcha-response" name="g-recaptcha-response">
                        @error('g-recaptcha-response')
                            <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    @endif
                @endif

                <!-- Submit Button -->
                <x-button.index type="submit" size="lg" class="w-full py-3 px-4 rounded-lg transition-all duration-200 transform hover:scale-[1.02] active:scale-[0.98] shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed">
                    {{ __('Send Password Reset Link') }}
                </x-button.index>

                <!-- Back to Login -->
                <div class="text-center pt-6 border-t border-gray-200 dark:border-gray-700">
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        {{ __('Back to') }}
                        <a href="{{ route('login', $lang) }}" class="font-medium text-slate-600 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200 transition-colors hover:underline">
                            {{ __('Login') }}
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('custom/libs/jquery/dist/jquery.min.js') }}"></script>
    
    @if (isset($settings['RECAPTCHA_MODULE']) && $settings['RECAPTCHA_MODULE'] == 'yes')
        @if (isset($settings['google_recaptcha_version']) && $settings['google_recaptcha_version'] == 'v2')
            {!! NoCaptcha::renderJs() !!}
        @else
            <script src="https://www.google.com/recaptcha/api.js?render={{ $settings['NOCAPTCHA_SITEKEY'] }}"></script>
            <script>
                $(document).ready(function() {
                    grecaptcha.ready(function() {
                        grecaptcha.execute('{{ $settings['NOCAPTCHA_SITEKEY'] }}', {
                            action: 'submit'
                        }).then(function(token) {
                            $('#g-recaptcha-response').val(token);
                        });
                    });
                });
            </script>
        @endif
    @endif
@endpush