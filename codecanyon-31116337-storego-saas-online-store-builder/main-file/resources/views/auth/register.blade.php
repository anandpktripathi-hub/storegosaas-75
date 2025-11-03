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
    
    $landingPageSettings = \Modules\LandingPage\Entities\LandingPageSetting::settings();
    $keyArray = [];
    if (is_array(json_decode($landingPageSettings['menubar_page'])) || is_object(json_decode($landingPageSettings['menubar_page']))) {
        foreach (json_decode($landingPageSettings['menubar_page']) as $key => $value) {
            if (in_array($value->menubar_page_name, ['Terms and Conditions']) || in_array($value->menubar_page_name, ['Privacy Policy'])) {
                $keyArray[] = $value->menubar_page_name;
            }
        }
    }
@endphp

@section('content')
    <div class="w-full max-w-md">
        <!-- Session Status -->
        @if (session('status'))
            <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg animate-fade-in">
                <p class="text-sm text-red-600 dark:text-red-400">{{ __('Email SMTP settings does not configured so please contact to your site admin.') }}</p>
            </div>
        @endif

        <!-- Register Card -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl dark:shadow-2xl p-8 transition-all duration-300 hover:shadow-2xl">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-2">{{ __('Register') }}</h2>
                <p class="text-gray-600 dark:text-gray-400">{{ __('Create your account to get started') }}</p>
            </div>

            <form method="POST" id="registerForm" action="{{ route('register', ['plan' => $plan]) }}" class="space-y-6 needs-validation" novalidate>
                @csrf

                <!-- Name Field -->
                <div class="group">
                    <x-label for="name" class="mb-2">{{ __('Name') }}</x-label>
                    <x-input.input 
                        id="name"
                        name="name"
                        type="text"
                        required
                        autofocus
                        value="{{ old('name') }}"
                        placeholder="{{ __('Enter Your Name') }}"
                        :error="$errors->has('name')"
                    />
                    @error('name')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-400 animate-shake">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Store Name Field -->
                <div class="group">
                    <x-label for="store_name" class="mb-2">{{ __('Store Name') }}</x-label>
                    <x-input.input 
                        id="store_name"
                        name="store_name"
                        type="text"
                        required
                        value="{{ old('store_name') }}"
                        placeholder="{{ __('Enter Store Name') }}"
                        :error="$errors->has('store_name')"
                    />
                    @error('store_name')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-400 animate-shake">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email Field -->
                <div class="group">
                    <x-label for="email" class="mb-2">{{ __('Email') }}</x-label>
                    <x-input.input 
                        id="email"
                        name="email"
                        type="email"
                        required
                        value="{{ old('email') }}"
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
                    <x-label for="password-confirm" class="mb-2">{{ __('Confirm password') }}</x-label>
                    <x-input.input 
                        id="password-confirm"
                        name="password_confirmation"
                        type="password"
                        required
                        placeholder="{{ __('Enter Confirm Password') }}"
                        :error="$errors->has('password_confirmation')"
                    />
                    @error('password_confirmation')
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

                <!-- Terms & Conditions -->
                @if (isset($keyArray) && count($keyArray) > 0)
                    <div class="flex items-start space-x-3">
                        <input 
                            type="checkbox"
                            id="termsCheckbox"
                            name="terms_condition_check"
                            required
                            class="mt-1 h-4 w-4 text-slate-600 focus:ring-slate-500 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 rounded transition-colors @error('terms_condition_check') border-red-500 dark:border-red-400 @enderror"
                        >
                        <input type="hidden" name="terms_condition" id="terms_condition" value="off">
                        <label for="termsCheckbox" class="text-sm text-gray-600 dark:text-gray-400 leading-5">
                            {{ __('I agree to the ') }}
                            @foreach (json_decode($landingPageSettings['menubar_page']) as $key => $value)
                                @if (in_array($value->menubar_page_name, ['Terms and Conditions']) && isset($value->template_name))
                                    <a href="{{ $value->template_name == 'page_content' ? route('custom.page', $value->page_slug) : $value->page_url }}" target="_blank" class="text-slate-600 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200 underline">{{ $value->menubar_page_name }}</a>
                                @endif
                            @endforeach
                            @if (count($keyArray) == 2)
                                {{ __('and the ') }}
                            @endif
                            @foreach (json_decode($landingPageSettings['menubar_page']) as $key => $value)
                                @if (in_array($value->menubar_page_name, ['Privacy Policy']) && isset($value->template_name))
                                    <a href="{{ $value->template_name == 'page_content' ? route('custom.page', $value->page_slug) : $value->page_url }}" target="_blank" class="text-slate-600 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200 underline">{{ $value->menubar_page_name }}</a>
                                @endif
                            @endforeach
                        </label>
                    </div>
                    @error('terms_condition_check')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-400 animate-shake">{{ __('Please check this box if you want to proceed.') }}</p>
                    @enderror
                @endif

                <!-- Register Button -->
                <input type="hidden" name="ref_code" value="{{ $ref }}">

                <x-button.index type="submit" size="lg" class="w-full py-3 px-4 rounded-lg transition-all duration-200 transform hover:scale-[1.02] active:scale-[0.98] shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed">
                    {{ __('Register') }}
                </x-button.index>

                <!-- Login Link -->
                @if(App\Models\Utility::getValByName('signup_button')=='on')
                    <div class="text-center pt-6 border-t border-gray-200 dark:border-gray-700">
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            {{ __("Already have an account?") }}
                            <a href="{{ route('login', $lang) }}" class="font-medium text-slate-600 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200 transition-colors hover:underline">
                                {{ __('Login') }}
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
    
    @if (isset($keyArray) && count($keyArray) > 0)
        <script>
            $('#registerForm').on('submit', function() {
                if ($('#termsCheckbox').prop('checked')) {
                    $('#terms_condition').val('on');
                }
            });
        </script>
    @endif
@endpush