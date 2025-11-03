<div class="bg-card border rounded-lg p-6 shadow-sm">
    <h2 class="text-2xl font-semibold mb-6">{{ __('PWA Settings') }}</h2>
    
    <x-form.index action="{{ route('setting.pwa', $store_settings['id']) }}" method="POST" enctype="multipart/form-data">
        <div class="space-y-6">
            <!-- Enable PWA -->
            <div class="p-4 bg-muted/30 rounded-md border">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-medium">{{ __('Progressive Web App (PWA)') }}</h3>
                        {{-- <p class="text-sm text-muted-foreground">{{ __('Make your store installable as a Progressive Web App') }}</p> --}}
                    </div>
                    <x-switch name="pwa_store" id="pwa_store" :checked="($store_settings['enable_pwa_store'] ?? 'off') == 'on'" onchange="togglePwaSettings()" />
                </div>
            </div>
            
            <!-- PWA Configuration -->
            <div id="pwa-settings-data" class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
                <div class="col-span-1">
                    <x-label for="pwa_app_title" class="mb-1.5">{{ __('App Title') }}</x-label>
                    <x-input.input type="text" name="pwa_app_title" id="pwa_app_title" value="{{ $pwa_data->name ?? '' }}" placeholder="{{ __('Enter App Title') }}" class="w-full" />
                </div>
                <div class="col-span-1">
                    <x-label for="pwa_app_name" class="mb-1.5">{{ __('App Name') }}</x-label>
                    <x-input.input type="text" name="pwa_app_name" id="pwa_app_name" value="{{ $pwa_data->short_name ?? '' }}" placeholder="{{ __('Enter App Name') }}" class="w-full" maxlength="12" />
                </div>
                <div class="col-span-1">
                    <x-label for="pwa_app_background_color" class="mb-1.5">{{ __('App Background Color') }}</x-label>
                    <div class="flex items-center gap-2">
                        <input type="color" name="pwa_app_background_color" id="pwa_app_background_color" value="{{ $pwa_data->background_color ?? '#000000' }}" class="w-12 h-10 rounded border">
                        <x-input.input type="text" value="{{ $pwa_data->background_color ?? '#000000' }}" class="flex-1" readonly />
                    </div>
                </div>
                <div class="col-span-1">
                    <x-label for="pwa_app_theme_color" class="mb-1.5">{{ __('App Theme Color') }}</x-label>
                    <div class="flex items-center gap-2">
                        <input type="color" name="pwa_app_theme_color" id="pwa_app_theme_color" value="{{ $pwa_data->theme_color ?? '#000000' }}" class="w-12 h-10 rounded border">
                        <x-input.input type="text" value="{{ $pwa_data->theme_color ?? '#000000' }}" class="flex-1" readonly />
                    </div>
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

@push('script-page')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Update color input text when color picker changes
            document.getElementById('pwa_app_background_color').addEventListener('input', function() {
                this.nextElementSibling.value = this.value;
            });
            
            document.getElementById('pwa_app_theme_color').addEventListener('input', function() {
                this.nextElementSibling.value = this.value;
            });
        });
    </script>
    <script>
        function togglePwaSettings(event) {
            const enableSwitch = document.getElementById('pwa_store');
            let enabled;
            if (event && typeof event.detail !== 'undefined') {
                enabled = event.detail;
            } else {
                enabled = enableSwitch.getAttribute('aria-checked') === 'true';
            }

            const settingsDiv = document.getElementById('pwa-settings-data');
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
            const enableSwitch = document.getElementById('pwa_store');
            if (enableSwitch) {
                enableSwitch.addEventListener('input', togglePwaSettings);
                togglePwaSettings(); 
            }
        });
    </script>
@endpush