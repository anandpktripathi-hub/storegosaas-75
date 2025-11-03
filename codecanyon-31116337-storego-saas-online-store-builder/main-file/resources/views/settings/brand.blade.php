<div class="bg-card border rounded-lg p-6 shadow-sm">
    <h2 class="text-2xl font-semibold mb-6">{{ __('Brand Settings') }}</h2>
    @php
        if ($user->type == "super admin") {
            $dark_logo     = (isset($logo_img) && !empty($logo_img) ? $logo_img : 'logo-dark.png');
            $light_logo    = 'logo-light.png';
            $favicon_image = 'favicon.png';
        } else {
            $dark_logo     = (isset($logo_dark) && !empty($logo_dark) ? $logo_dark : 'logo-dark.png');
            $light_logo    = (isset($logo_light) && !empty($logo_light) ? $logo_light : 'logo-light.png');
            $favicon_image = (isset($company_favicon) && !empty($company_favicon) ? $company_favicon : 'favicon.png');
        }
    @endphp
    <x-form.index action="{{ route('business.setting') }}" method="POST" enctype="multipart/form-data">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <!-- Logo Dark -->
            <div class="col-span-1">
                <x-label class="mb-1.5">{{ __('Logo Dark') }}</x-label>
                <div x-data="{ previewUrl: '{{ $logo . '/' . $dark_logo . '?timestamp='. time() }}' }">
                    <div class="flex flex-wrap items-center gap-4 mb-2">
                        <div class="size-22 rounded-md border flex items-center justify-center bg-muted overflow-hidden">
                            <a :href="previewUrl" target="_blank">
                                <img :src="previewUrl" alt="Logo Dark Preview" class="max-h-full max-w-full object-contain p-1">
                            </a>
                        </div>
                        <div class="flex-1">
                            <input type="file" name="logo_dark" id="logo_dark" class="hidden"
                                @change="const file = $event.target.files[0]; 
                                        if(file) { 
                                            previewUrl = URL.createObjectURL(file);
                                        }">
                            <x-button.index type="button" variant="outline" size="sm" @click="document.getElementById('logo_dark').click()">
                                {{ __('Choose File') }}
                            </x-button.index>
                        </div>
                    </div>
                    {{-- <p class="text-xs text-muted-foreground">{{ __('Recommended size: 200x60px') }}</p> --}}
                </div>
            </div>
            
            <!-- Logo Light -->
            <div class="col-span-1">
                <x-label class="mb-1.5">{{ __('Logo Light') }}</x-label>
                <div x-data="{ previewUrl: '{{ $logo . '/' . $light_logo . '?timestamp='. time() }}' }">
                    <div class="flex flex-wrap items-center gap-4 mb-2">
                        <div class="size-22 rounded-md border flex items-center justify-center bg-muted overflow-hidden">
                            <a :href="previewUrl" target="_blank">
                                <img :src="previewUrl" alt="Logo Light Preview" class="max-h-full max-w-full object-contain p-1">
                            </a>
                        </div>
                        <div class="flex-1">
                            <input type="file" name="logo_light" id="logo_light" class="hidden"
                                @change="const file = $event.target.files[0]; 
                                        if(file) { 
                                            previewUrl = URL.createObjectURL(file);
                                        }">
                            <x-button.index type="button" variant="outline" size="sm" @click="document.getElementById('logo_light').click()">
                                {{ __('Choose File') }}
                            </x-button.index>
                        </div>
                    </div>
                    {{-- <p class="text-xs text-muted-foreground">{{ __('Recommended size: 200x60px') }}</p> --}}
                </div>
            </div>
            
            <!-- Favicon -->
            <div class="col-span-1">
                <x-label class="mb-1.5">{{ __('Favicon') }}</x-label>
                <div x-data="{ previewUrl: '{{ $logo . '/' . $favicon_image . '?timestamp='. time() }}' }">
                    <div class="flex flex-wrap items-center gap-4 mb-2">
                        <div class="size-22 rounded-md border flex items-center justify-center bg-muted overflow-hidden">
                            <a :href="previewUrl" target="_blank">
                                <img :src="previewUrl" alt="Favicon Preview" class="max-h-full max-w-full object-contain p-1">
                            </a>
                        </div>
                        <div class="flex-1">
                            <input type="file" name="favicon" id="favicon" class="hidden"
                                @change="const file = $event.target.files[0]; 
                                        if(file) { 
                                            previewUrl = URL.createObjectURL(file);
                                        }">
                            <x-button.index type="button" variant="outline" size="sm" @click="document.getElementById('favicon').click()">
                                {{ __('Choose File') }}
                            </x-button.index>
                        </div>
                    </div>
                    {{-- <p class="text-xs text-muted-foreground">{{ __('Recommended size: 32x32px') }}</p> --}}
                </div>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
            <!-- Title Text -->
            <div class="col-span-1">
                <x-label for="title_text" class="mb-1.5">{{ __('Title Text') }}</x-label>
                <x-input.input type="text" name="title_text" id="title_text" value="{{ $settings['title_text'] ?? '' }}" placeholder="{{ __('Enter Title Text') }}" class="w-full" />
            </div>
            
            <!-- Footer Text -->
            <div class="col-span-1">
                <x-label for="footer_text" class="mb-1.5">{{ __('Footer Text') }}</x-label>
                <x-input.input type="text" name="footer_text" id="footer_text" value="{{ $settings['footer_text'] ?? '' }}" placeholder="{{ __('Enter Footer Text') }}" class="w-full" />
            </div>
            
            @if ($user->type == "super admin")
                <!-- Currency Symbol -->
                <div class="col-span-1">
                    <x-label for="currency_symbol" class="mb-1.5">{{ __('Currency Symbol') }} <x-required></x-required></x-label>
                    <x-input.input type="text" name="currency_symbol" id="currency_symbol" value="{{ $settings['currency_symbol'] ?? '$' }}" placeholder="{{ __('Enter Currency Symbol') }}" class="w-full" />
                    <p class="text-xs text-muted-foreground mt-1">{{ __('Note: This value will be automatically assigned whenever a new store is created.') }}</p>
                </div>
                
                <!-- Currency -->
                <div class="col-span-1">
                    <x-label for="currency" class="mb-1.5">{{ __('Currency') }} <x-required></x-required></x-label>
                    <x-input.input type="text" name="currency" id="currency" value="{{ $settings['currency'] ?? 'USD' }}" placeholder="{{ __('Enter Currency') }}" class="w-full" />
                    <p class="text-xs text-muted-foreground mt-1">
                        {{ __('Note: This value will be automatically assigned whenever a new store is created.') }} &nbsp;
                        <a href="https://stripe.com/docs/currencies" class="text-primary" target="_blank">{{ __('You can find out how to do that here.') }}</a>
                    </p>
                </div>

                <!-- Default Language -->
                <div class="col-span-1">
                    <x-label for="default_language" class="mb-1.5">{{ __('Default Language') }}</x-label>
                    <x-select.index name="default_language" id="default_language" value="{{ $settings['default_language'] ?? 'en' }}" class="w-full">
                        @foreach ($languages as $code => $language)
                            <x-select.option value="{{ $code }}">{{ ucFirst($language) }}</x-select.option>
                        @endforeach
                    </x-select.index>
                </div>
            @endif
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
            @if ($user->type == "super admin")
                <!-- Enable Landing Page -->
                <div class="col-span-1">
                    <x-label class="mb-1.5">{{ __('Enable Landing Page') }}</x-label>
                    <div class="flex items-center gap-2">
                        <x-switch name="display_landing_page" :checked="($settings['display_landing_page'] ?? 'off') == 'on'" />
                        <span class="text-sm">{{ __('Show landing page to visitors') }}</span>
                    </div>
                </div>
            @else
                <!-- Date Format -->
                <div class="col-span-1">
                    <x-label for="site_date_format" class="mb-1.5">{{ __('Date Format') }}</x-label>
                    <x-select.index name="site_date_format" id="site_date_format" value="{{ $settings['site_date_format'] ?? '' }}" class="w-full">
                        <x-select.option value="M j, Y">Jan 1,2015</x-select.option>
                        <x-select.option value="d-m-Y">d-m-Y</x-select.option>
                        <x-select.option value="m-d-Y">m-d-y</x-select.option>
                        <x-select.option value="Y-m-d">y-m-d</x-select.option>
                    </x-select.index>
                </div>

                <!-- Time Format -->
                <div class="col-span-1">
                    <x-label for="site_time_format" class="mb-1.5">{{ __('Time Format') }}</x-label>
                    <x-select.index name="site_time_format" id="site_time_format" value="{{ $settings['site_time_format'] ?? '' }}" class="w-full">
                        <x-select.option value="g:i A">10:30 PM</x-select.option>
                        <x-select.option value="g:i a">10:30 pm</x-select.option>
                        <x-select.option value="H:i">22:30</x-select.option>
                    </x-select.index>
                </div>

                <!-- Timezone -->
                <div class="col-span-1">
                    <x-label for="timezone" class="mb-1.5">{{ __('Timezone') }}</x-label>
                    <x-select.index name="timezone" id="timezone" value="{{ $settings['timezone'] ?? '' }}" class="w-full">
                        @foreach ($timezones as $key => $timezone)
                            <x-select.option value="{{ $key }}">{{ $timezone }}</x-select.option>
                        @endforeach
                    </x-select.index>
                </div>
            @endif
            
            <!-- Enable RTL -->
            <div class="col-span-1">
                <x-label class="mb-1.5">{{ __('Enable RTL') }}</x-label>
                <div class="flex items-center gap-2">
                    <x-switch name="SITE_RTL" id="SITE_RTL" :checked="($settings['SITE_RTL'] ?? 'off') == 'on'" />
                    <span class="text-sm">{{ __('Enable right-to-left layout') }}</span>
                </div>
            </div>
            
            @if ($user->type == "super admin")
                <!-- Enable Sign-Up Page -->
                <div class="col-span-1">
                    <x-label class="mb-1.5">{{ __('Enable Sign-Up Page') }}</x-label>
                    <div class="flex items-center gap-2">
                        <x-switch name="signup_button" :checked="(\App\Models\Utility::getValByName('signup_button') ?? 'off') == 'on'" />
                        <span class="text-sm">{{ __('Allow new user registration') }}</span>
                    </div>
                </div>
                
                <!-- Enable Email Verification -->
                <div class="col-span-1">
                    <x-label class="mb-1.5">{{ __('Enable Email Verification') }}</x-label>
                    <div class="flex items-center gap-2">
                        <x-switch name="email_verification" :checked="(\App\Models\Utility::getValByName('email_verification') ?? 'off') == 'on'" />
                        <span class="text-sm">{{ __('Require email verification for new users') }}</span>
                    </div>
                </div>
            @endif
        </div>
        
        <!-- Theme Customizer -->
        <div class="mt-8 p-6 bg-muted/30 rounded-md border">
            <h3 class="text-lg font-medium mb-4">{{ __('Theme Customizer') }}</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Primary Color Settings -->
                <div class="col-span-1">
                    <x-label class="mb-3">{{ __('Primary Color Settings') }}</x-label>
                    <div class="flex flex-wrap gap-2 mb-4">
                        <input type="hidden" name="color" id="store_theme_color" value="{{ $color ?? '#16a34a' }}">
                        <input type="hidden" name="color_flag" id="color_flag" value="{{ $flag }}">
                        <div class="flex flex-wrap gap-3">
                            <button type="button" 
                                class="theme-preset size-10 rounded-full border-2 shadow-sm hover:scale-105 transition-transform flex items-center justify-center" 
                                style="background-color: #2563eb"
                                data-color="#2563eb"
                                onclick="setThemeColor('#2563eb', this)">
                                <svg class="check-icon hidden" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </button>
                            <button type="button" 
                                class="theme-preset size-10 rounded-full border-2 shadow-sm hover:scale-105 transition-transform flex items-center justify-center" 
                                style="background-color: #9333ea"
                                data-color="#9333ea"
                                onclick="setThemeColor('#9333ea', this)">
                                <svg class="check-icon hidden" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </button>
                            <button type="button" 
                                class="theme-preset size-10 rounded-full border-2 shadow-sm hover:scale-105 transition-transform flex items-center justify-center" 
                                style="background-color: #db2777"
                                data-color="#db2777"
                                onclick="setThemeColor('#db2777', this)">
                                <svg class="check-icon hidden" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </button>
                            <button type="button" 
                                class="theme-preset size-10 rounded-full border-2 shadow-sm hover:scale-105 transition-transform flex items-center justify-center" 
                                style="background-color: #ea580c"
                                data-color="#ea580c"
                                onclick="setThemeColor('#ea580c', this)">
                                <svg class="check-icon hidden" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </button>
                            <button type="button" 
                                class="theme-preset size-10 rounded-full border-2 shadow-sm hover:scale-105 transition-transform flex items-center justify-center" 
                                style="background-color: #16a34a"
                                data-color="#16a34a"
                                onclick="setThemeColor('#16a34a', this)">
                                <svg class="check-icon hidden" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </button>
                            <button type="button" 
                                class="theme-preset size-10 rounded-full border-2 shadow-sm hover:scale-105 transition-transform flex items-center justify-center" 
                                style="background-color: #1e293b"
                                data-color="#1e293b"
                                onclick="setThemeColor('#1e293b', this)">
                                <svg class="check-icon hidden" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            </button>
                        </div>
                    </div>
                    @php
                        $color_picker = $flag == 'true' ? $color : '#000000';
                    @endphp
                    <input type="color" name="custom_color" id="color-picker" data-color="{{ $color_picker }}" value="{{ $color_picker }}" onclick="setThemeColor('{{ $color_picker }}', this)" class="w-full h-10 rounded border theme-preset">
                    {{-- <input type="hidden" name="color_flag" value="{{ $flag }}"> --}}
                </div>
                
                <!-- Sidebar Settings -->
                <div class="col-span-1 flex flex-col gap-6">
                    <div>
                        <x-label for="cust_theme_bg" class="mb-3">{{ __('Sidebar Settings') }}</x-label>
                        <div class="flex items-center gap-2">
                            <x-switch name="cust_theme_bg" id="cust-theme-bg" :checked="($settings['cust_theme_bg'] ?? 'off') == 'on'" />
                            <span class="text-sm">{{ __('Transparent layout') }}</span>
                        </div>
                    </div>

                    <div>
                        <x-label for="cust_darklayout" class="mb-3">{{ __('Layout Settings') }}</x-label>
                        <div class="flex items-center gap-2">
                            <x-switch name="cust_darklayout" id="cust-darklayout" :checked="($settings['cust_darklayout'] ?? 'off') == 'on'" />
                            <span class="text-sm">{{ __('Dark Layout') }}</span>
                        </div>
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
        function setThemeColor(color, button) {
            const colorInput = document.getElementById('store_theme_color');
            const colorFlag = document.getElementById('color_flag');
            if (!colorInput || !button) return;
            console.log(colorInput , color);
            
            const colorPicker = document.getElementById('color-picker');
            
            if (colorPicker) {
                if (colorPicker.getAttribute('data-color') === color) {
                    // Update hidden inputs
                    colorInput.value = color;
                    colorFlag.value = 'true';
                } else {
                    // Update hidden inputs
                    colorInput.value = color;
                    colorFlag.value = 'false';
                }
            } else {
                // Update hidden inputs
                colorInput.value = color;
                colorFlag.value = 'false';
            }
            
            // Reset all buttons
            const buttons = document.querySelectorAll('.theme-preset');
            buttons.forEach(btn => {
                btn.classList.remove('border-primary', 'ring-2', 'ring-primary/30');
                btn.classList.add('border-transparent');
                const checkIcon = btn.querySelector('.check-icon');
                if (checkIcon) {
                    checkIcon.classList.add('hidden');
                }
            });
            
            // Style the selected button
            button.classList.remove('border-transparent');
            button.classList.add('border-primary', 'ring-2', 'ring-primary/30');
            const checkIcon = button.querySelector('.check-icon');
            if (checkIcon) {
                checkIcon.classList.remove('hidden');
            }

            // Update global theme color
            window.themeColor = color;
            document.documentElement.style.setProperty('--color-primary', color);
            
            // Apply color directly to elements with !important flag
            document.querySelectorAll('.bg-primary').forEach(el => {
                el.style.setProperty('background-color', color, 'important');
            });
            document.querySelectorAll('.text-primary').forEach(el => {
                el.style.setProperty('color', color, 'important');
            });
            document.querySelectorAll('.border-primary').forEach(el => {
                el.style.setProperty('border-color', color, 'important');
            });
            document.querySelectorAll('.accent-primary').forEach(el => {
                el.style.setProperty('accent-color', color, 'important');
            });
            
            // Target switch components
            document.querySelectorAll('[role="switch"]').forEach(el => {
                if (el.getAttribute('data-state') === 'checked') {
                    el.style.setProperty('background-color', color, 'important');
                } else {
                    el.style.removeProperty('background-color');
                }
                
                // Add event listener to handle state changes
                el.addEventListener('click', function() {
                    setTimeout(() => {
                        if (this.getAttribute('data-state') === 'checked') {
                            this.style.setProperty('background-color', color, 'important');
                        } else {
                            this.style.removeProperty('background-color');
                        }
                    }, 50);
                });
            });
            
            // Update test elements
            document.querySelectorAll('[style*="background-color:"]').forEach(el => {
                if (el.style.backgroundColor && el.textContent.includes('primary color')) {
                    el.style.backgroundColor = color;
                }
            });
        }
        
        // Initialize theme color selection
        document.addEventListener('DOMContentLoaded', function() {
            const colorInput = document.getElementById('store_theme_color');
            if (!colorInput) return;
            
            const initialColor = colorInput.value;
            const buttons = document.querySelectorAll('.theme-preset');
            
            // Find and activate the matching button
            let found = false;
            buttons.forEach(button => {
                if (button.getAttribute('data-color') === initialColor) {
                    setThemeColor(initialColor, button);
                    found = true;
                }
            });
        
            // Add event listener for color picker
            const colorPicker = document.getElementById('color-picker');
            if (colorPicker) {
                colorPicker.addEventListener('input', function() {
                    const color = this.value;
                    window.themeColor = color;
                    document.documentElement.style.setProperty('--color-primary', color);
                    document.getElementById('store_theme_color').value = color;
                    document.getElementById('color_flag').value = 'true';

                    // Apply color directly to elements with !important flag
                    document.querySelectorAll('.bg-primary').forEach(el => {
                        el.style.setProperty('background-color', color, 'important');
                    });
                    document.querySelectorAll('.text-primary').forEach(el => {
                        el.style.setProperty('color', color, 'important');
                    });
                    document.querySelectorAll('.border-primary').forEach(el => {
                        el.style.setProperty('border-color', color, 'important');
                    });
                    document.querySelectorAll('.accent-primary').forEach(el => {
                        el.style.setProperty('accent-color', color, 'important');
                    });
                    
                    // Target switch components
                    document.querySelectorAll('[role="switch"]').forEach(el => {
                        if (el.getAttribute('data-state') === 'checked') {
                            el.style.setProperty('background-color', color, 'important');
                        } else {
                            el.style.removeProperty('background-color');
                        }
                        
                        // Add event listener to handle state changes
                        el.addEventListener('click', function() {
                            setTimeout(() => {
                                if (this.getAttribute('data-state') === 'checked') {
                                    this.style.setProperty('background-color', color, 'important');
                                } else {
                                    this.style.removeProperty('background-color');
                                }
                            }, 50);
                        });
                    });
                    
                    // Update test elements
                    document.querySelectorAll('[style*="background-color:"]').forEach(el => {
                        if (el.style.backgroundColor && el.textContent.includes('primary color')) {
                            el.style.backgroundColor = color;
                        }
                    });
                });
            }
        });
    </script>
    <script>
        var custthemebg = document.querySelector("#cust-theme-bg");
        custthemebg.addEventListener("click", function() {
            if (custthemebg.checked) {
                document.querySelector(".dash-sidebar").classList.add("transprent-bg");
                document
                    .querySelector(".dash-header:not(.dash-mob-header)")
                    .classList.add("transprent-bg");
            } else {
                document.querySelector(".dash-sidebar").classList.remove("transprent-bg");
                document
                    .querySelector(".dash-header:not(.dash-mob-header)")
                    .classList.remove("transprent-bg");
            }
        });
        
        if("{{$user->type == 'super admin'}}"){
            var light_logo = "{{ $logo . '/logo-light.png?timestamp='. time() }}";
            var dark_logo = "{{ $logo . '/logo-dark.png?timestamp='. time() }}";
        }else{
            var light_logo = "{{ $logo . '/' . (isset($logo_light) && !empty($logo_light) ? $logo_light : 'logo-light.png') . '?timestamp='. time() }}";
            var dark_logo = "{{ $logo . '/' . (isset($logo_dark) && !empty($logo_dark) ? $logo_dark : 'logo-dark.png') . '?timestamp='. time() }}";
        }
        var custdarklayout = document.querySelector("#cust-darklayout");
        custdarklayout.addEventListener("click", function() {
            // Toggle dark mode class on html element for immediate feedback
            document.documentElement.classList.toggle('dark', custdarklayout.checked);
            
            setTimeout(() => {
                var cust_darklayout = $(this).find('input[name="cust_darklayout"]').val() === 'on' ? 1 : 0;
                
                document.querySelectorAll('.brand-logo').forEach(el => {
                    if(cust_darklayout){
                        el.setAttribute('src', light_logo);
                    }else{
                        el.setAttribute('src', dark_logo);
                    }
                });
            }, 50);
        });

        // var siteRtl = document.querySelector("#SITE_RTL");
        // siteRtl.addEventListener("click", function() {
        //     setTimeout(() => {
        //         var site_rtl = $(this).find('input[name="SITE_RTL"]').val() === 'on' ? 1 : 0;
                
        //         document.querySelectorAll('.brand-logo').forEach(el => {
        //             if(site_rtl){
        //                 document.documentElement.setAttribute('dir', 'rtl');
        //             }else{
        //                 document.documentElement.setAttribute('dir', '');
        //             }
        //         });
        //     }, 50);
        // });
    </script>
@endpush