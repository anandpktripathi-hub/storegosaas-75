@extends('layouts-1.auth')

@section('page-title')
    {{ __('Login') }}
@endsection

@php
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

        <!-- Login Card -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl dark:shadow-2xl p-8 transition-all duration-300 hover:shadow-2xl">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-2">{{ __('Login') }}</h2>
                <p class="text-gray-600 dark:text-gray-400">{{ __('Sign in to access your dashboard') }}</p>
            </div>

            <form method="POST" action="{{ route('login') }}" id="form_data" class="space-y-6 needs-validation" novalidate>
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
                        placeholder="{{ __('Enter your email') }}"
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
                        placeholder="{{ __('Enter your password') }}"
                        :error="$errors->has('password')"
                    />
                    @error('password')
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

                <!-- Forgot Password -->
                <div class="flex items-center justify-end">
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request', $lang) }}" class="text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200 transition-colors hover:underline">
                            {{ __('Forgot Your Password?') }}
                        </a>
                    @endif
                </div>

                <!-- Login Button -->
                <x-button.index type="submit" id="login_button" size="lg" class="w-full py-3 px-4 rounded-lg transition-all duration-200 transform hover:scale-[1.02] active:scale-[0.98] shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed">
                    {{ __('Login') }}
                </x-button.index>
                {{-- <button type="submit" id="login_button" class="w-full bg-slate-900 dark:bg-slate-700 hover:bg-slate-800 dark:hover:bg-slate-600 text-white font-medium py-3 px-4 rounded-lg transition-all duration-200 transform hover:scale-[1.02] active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-500 dark:focus:ring-offset-gray-800 shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed">
                    {{ __('Login') }}
                </button> --}}

                <!-- Register Link -->
                @if(App\Models\Utility::getValByName('signup_button')=='on')
                    <div class="text-center pt-6 border-t border-gray-200 dark:border-gray-700">
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            {{ __("Don't have an account?") }}
                            <a href="{{ route('register', [0, $lang]) }}" class="font-medium text-slate-600 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200 transition-colors hover:underline">
                                {{ __('Register') }}
                            </a>
                        </p>
                        
                        <!-- Copyright -->
                        <p class="text-xs text-gray-500 dark:text-gray-500 mt-4">
                            &copy; {{ date('Y') }}
                            {{ App\Models\Utility::getValByName('footer_text') ? App\Models\Utility::getValByName('footer_text') : config('app.name', 'Storego Saas') }}
                        </p>
                    </div>
                @endif
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('custom/libs/jquery/dist/jquery.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $("#form_data").submit(function(e) {
                $("#login_button").attr("disabled", true);
                setInterval(() => {
                    $("#login_button").attr("disabled", false);
                }, 1000);
            });
        });
    </script>
    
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