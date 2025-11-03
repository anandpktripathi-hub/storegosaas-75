<div class="bg-card border rounded-lg p-6 shadow-sm">
    <x-form.index action="{{ route('recaptcha.settings.store') }}" method="POST">
        <div class="flex justify-between">
            <div>
                <h2 class="text-2xl font-semibold mb-1">{{ __('ReCaptcha Settings') }}</h2>
                <a href="https://phppot.com/php/how-to-get-google-recaptcha-site-and-secret-key/"
                    target="_blank" class="text-xs text-primary mb-6">
                    {{ __('(How to Get Google reCaptcha Site and Secret key.)') }}
                </a>
            </div>
        </div>
    
        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
            <!-- Enable ReCaptcha -->
            <div class="col-span-1 md:col-span-2">
                <x-label class="mb-1.5">{{ __('Enable ReCaptcha') }}</x-label>
                <div class="flex items-center gap-2">
                    <x-switch name="recaptcha_module" :checked="($settings['RECAPTCHA_MODULE'] ?? 'no') == 'yes'" />
                    <span class="text-sm">{{ __('Enable Google ReCaptcha protection') }}</span>
                </div>
            </div>
            
            <!-- ReCaptcha Version -->
            <div class="col-span-1">
                <x-label for="google_recaptcha_version" class="mb-1.5">{{ __('Google Recaptcha Version') }}</x-label>
                <x-select.index name="google_recaptcha_version" id="google_recaptcha_version" value="{{ $settings['google_recaptcha_version'] ?? 'v2' }}" class="w-full">
                    <x-select.option value="v2">{{ __('v2') }}</x-select.option>
                    <x-select.option value="v3">{{ __('v3') }}</x-select.option>
                </x-select.index>
            </div>
            
            <!-- Site Key -->
            <div class="col-span-1">
                <x-label for="google_recaptcha_key" class="mb-1.5">{{ __('Google Recaptcha Key') }}</x-label>
                <x-input.input type="text" name="google_recaptcha_key" id="google_recaptcha_key" value="{{ $settings['NOCAPTCHA_SITEKEY'] ?? '' }}" placeholder="{{ __('Enter Google Recaptcha Key') }}" class="w-full" />
            </div>
            
            <!-- Secret Key -->
            <div class="col-span-1 md:col-span-2">
                <x-label for="google_recaptcha_secret" class="mb-1.5">{{ __('Google Recaptcha Secret') }}</x-label>
                <x-input.input type="text" name="google_recaptcha_secret" id="google_recaptcha_secret" value="{{ $settings['NOCAPTCHA_SECRET'] ?? '' }}" placeholder="{{ __('Enter Google Recaptcha Secret') }}" class="w-full" />
            </div>
        </div>
        
        <div class="mt-8 flex justify-end">
            <x-button.index type="submit" class="px-6">
                {{ __('Save Changes') }}
            </x-button.index>
        </div>
    </x-form.index>
</div>