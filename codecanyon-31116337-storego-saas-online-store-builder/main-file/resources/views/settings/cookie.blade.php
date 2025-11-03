<div class="bg-card border rounded-lg p-6 shadow-sm">
    <div class="flex justify-between">
        <h2 class="text-2xl font-semibold">{{ __('Cookie Settings') }}</h2>
    </div>

    <div class="main-form-data">
        @if(!empty($settings['chatgpt_key']) && $settings['enable_cookie'] == 'on')
            <div class="grid grid-cols-1 gap-6 my-4">
                <div class="grid grid-cols-1 items-center gap-4">
                    <div class="flex justify-end">
                        @php
                            $modalId = \Illuminate\Support\Str::uuid();
                            $templateName = \App\Models\Template::where('module', 'cookie')->get();
                            $currantLang = $user->lang; 
                        @endphp
                        <x-dialog>
                            <x-dialog.trigger>
                                <x-tooltip.index>
                                    <x-tooltip.trigger>
                                        <x-button.index type="button" class="generate_data" data-modal-id="{{ $modalId }}">
                                            <x-icons name="ai" class="mr-2" width="14" height="14" />
                                            {{ __('Generate with AI') }}
                                        </x-button.index>
                                    </x-tooltip.trigger>
                                    <x-tooltip.content>
                                        {{ __('Generate with AI') }}
                                    </x-tooltip.content>
                                </x-tooltip.index>
                            </x-dialog.trigger>
                            @component('generate', ['currantLang' => $currantLang, 'templateName' => $templateName, 'modalId' => $modalId])
                            @endcomponent
                        </x-dialog>
                    </div>
                </div>
            </div>
        @endif
        <x-form.index action="{{ route('cookie.setting') }}" method="POST">
            <div class="space-y-6">
                <!-- Enable Cookie -->
                <div class="p-4 bg-muted/30 rounded-md border">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-medium">{{ __('Enable Cookie') }}</h3>
                        </div>
                        <x-switch name="enable_cookie" id="enable_cookie" :checked="($settings['enable_cookie'] ?? 'on') == 'on'" onchange="toggleCookieSettings()" />
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6" id="cookie-toggle">
                    <div class="p-4 border rounded-lg">
                        <div class="flex items-center justify-between mb-2">
                            <h4 class="text-sm font-medium">{{ __('Enable logging') }}</h4>
                            <x-switch name="cookie_logging" :checked="($settings['cookie_logging'] ?? 'on') == 'on'" />
                        </div>
                        <p class="text-xs text-muted-foreground">{{ __('After enabling logging, user cookie data will be stored in CSV file.') }}</p>
                    </div>
                    <div class="p-4 border rounded-lg">
                        <div class="flex items-center justify-between mb-2">
                            <h4 class="text-sm font-medium">{{ __('Strictly necessary cookies') }}</h4>
                            <x-switch name="necessary_cookies" :checked="true" disabled />
                        </div>
                    </div>
                    <div>
                        <x-label for="cookie_title" class="mb-1.5">{{ __('Cookie Title') }}</x-label>
                        <x-input.input type="text" name="cookie_title" id="cookie_title" value="{{ $settings['cookie_title'] ?? __('We use cookies!') }}" placeholder="{{ __('Enter Cookie Title') }}" class="w-full" />
                    </div>
                    <div>
                        <x-label for="strictly_cookie_title" class="mb-1.5">{{ __('Strictly Cookie Title') }}</x-label>
                        <x-input.input type="text" name="strictly_cookie_title" id="strictly_cookie_title" value="{{ $settings['strictly_cookie_title'] ?? __('We use cookies!') }}" placeholder="{{ __('Enter Strictly Cookie Title') }}" class="w-full" />
                    </div>
                    <div>
                        <x-label for="cookie_description" class="mb-1.5">{{ __('Cookie Description') }}</x-label>
                        <x-textarea.textarea name="cookie_description" id="cookie_description" rows="3" value="{{ $settings['cookie_description'] ?? __('This website uses cookies to ensure you get the best experience on our website.') }}" placeholder="{{ __('Enter Cookie Description') }}" class="w-full"></x-textarea.textarea>
                    </div>
                    <div>
                        <x-label for="strictly_cookie_description" class="mb-1.5">{{ __('Strictly Cookie Description') }}</x-label>
                        <x-textarea.textarea name="strictly_cookie_description" id="strictly_cookie_description" rows="3" value="{{ $settings['strictly_cookie_description'] ?? __('This website uses cookies to ensure you get the best experience on our website.') }}" placeholder="{{ __('Enter Strictly Cookie Description') }}" class="w-full"></x-textarea.textarea>
                    </div>

                    <div class="col-span-1 md:col-span-2">
                        <h5>{{__('More Information')}}</h5>
                    </div>
                    <div>
                        <x-label for="more_information_description" class="mb-1.5">{{ __('Contact Us Description') }}</x-label>
                        <x-input.input type="text" name="more_information_description" id="more_information_description" value="{{ $settings['more_information_description'] ?? '' }}" placeholder="{{ __('Enter Contact Us Description') }}" class="w-full" />
                    </div>
                    <div>
                        <x-label for="contactus_url" class="mb-1.5">{{ __('Contact Us URL') }}</x-label>
                        <x-input.input type="text" name="contactus_url" id="contactus_url" value="{{ $settings['contactus_url'] ?? '' }}" placeholder="{{ __('Enter Contact Us URL') }}" class="w-full" />
                    </div>
                </div>
            </div>
            
            <div class="mt-8 flex justify-end">
                <x-button.index type="submit" class="px-6">
                    {{ __('Save Changes') }}
                </x-button.index>
            </div>
        </x-form.index>
    </div>
</div>

@push('script-page')
    <script>
        function toggleCookieSettings(event) {
            const enableSwitch = document.getElementById('enable_cookie');
            let enabled;
            if (event && typeof event.detail !== 'undefined') {
                enabled = event.detail;
            } else {
                enabled = enableSwitch.getAttribute('aria-checked') === 'true';
            }

            const settingsDiv = document.getElementById('cookie-toggle');
            const inputs = settingsDiv.querySelectorAll('input:not([type="hidden"]), select, textarea');
            if (enabled) {
                settingsDiv.classList.remove('opacity-50', 'pointer-events-none');
                inputs.forEach(input => {
                    input.readable = false;
                });
            } else {
                settingsDiv.classList.add('opacity-50', 'pointer-events-none');
                inputs.forEach(input => {
                    input.readable = true;
                });
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const enableSwitch = document.getElementById('enable_cookie');
            if (enableSwitch) {
                enableSwitch.addEventListener('input', toggleCookieSettings);
                toggleCookieSettings(); 
            }
        });
    </script>
@endpush