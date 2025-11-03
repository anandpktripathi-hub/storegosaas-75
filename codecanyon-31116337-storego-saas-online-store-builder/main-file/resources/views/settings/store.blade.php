<div class="bg-card border rounded-lg p-6 shadow-sm">
    <h2 class="text-2xl font-semibold mb-6">{{ __('Store Settings') }}</h2>
    
    <x-form.index action="{{ route('settings.store', $store_settings['id']) }}" method="POST" enctype="multipart/form-data">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
            <!-- Store Logo -->
            <div class="col-span-1">
                <x-label class="mb-1.5">{{ __('Store Logo') }}</x-label>
                <div x-data="{ previewUrl: '{{ $store_settings->logo ? $s_logo . $store_settings->logo : $brand_logo . 'brand_logo.png' }}' }">
                    <div class="flex items-center gap-4 mb-2">
                        <div class="size-22 rounded-md border flex items-center justify-center bg-muted overflow-hidden">
                            <a :href="previewUrl" target="_blank">
                                <img :src="previewUrl" alt="Store Logo Preview" class="max-h-20 max-w-20 object-contain">
                            </a>
                        </div>
                        <div class="flex-1">
                            <input type="file" name="store_logo" id="store_logo" class="hidden"
                                @change="const file = $event.target.files[0]; 
                                        if(file) { 
                                            previewUrl = URL.createObjectURL(file);
                                        }">
                            <x-button.index type="button" variant="outline" size="sm" @click="document.getElementById('store_logo').click()">
                                {{ __('Choose File') }}
                            </x-button.index>
                        </div>
                    </div>
                    {{-- <p class="text-xs text-muted-foreground">{{ __('Recommended size: 200x60px') }}</p> --}}
                </div>
            </div>

            <!-- Invoice Logo -->
            <div class="col-span-1">
                <x-label class="mb-1.5">{{ __('Invoice Logo') }}</x-label>
                <div x-data="{ previewUrl: '{{ $store_settings->invoice_logo ? $s_logo . $store_settings->invoice_logo : $brand_logo . 'brand_logo.png' }}' }">
                    <div class="flex items-center gap-4 mb-2">
                        <div class="size-22 rounded-md border flex items-center justify-center bg-muted overflow-hidden">
                            <a :href="previewUrl" target="_blank">
                                <img :src="previewUrl" alt="Invoice Logo Preview" class="max-h-18 max-w-18 object-contain">
                            </a>
                        </div>
                        <div class="flex-1">
                            <input type="file" name="invoice_logo" id="invoice_logo" class="hidden"
                                @change="const file = $event.target.files[0]; 
                                        if(file) { 
                                            previewUrl = URL.createObjectURL(file);
                                        }">
                            <x-button.index type="button" variant="outline" size="sm" @click="document.getElementById('invoice_logo').click()">
                                {{ __('Choose File') }}
                            </x-button.index>
                        </div>
                    </div>
                    {{-- <p class="text-xs text-muted-foreground">{{ __('Recommended size: 200x60px') }}</p> --}}
                </div>
            </div>

            <!-- Store Name -->
            <div class="col-span-1">
                <x-label for="name" class="mb-1.5">{{ __('Store Name') }}</x-label>
                <x-input.input type="text" name="name" id="name" value="{{ $store_settings->name ?? '' }}" placeholder="{{ __('Enter Store Name') }}" class="w-full" />
            </div>
            
            <!-- Store Email -->
            <div class="col-span-1">
                <x-label for="email" class="mb-1.5">{{ __('Store Email') }}</x-label>
                <x-input.input type="email" name="email" id="email" value="{{ $store_settings->email ?? '' }}" placeholder="{{ __('Enter Store Email') }}" class="w-full" />
            </div>
            
            
            @if ($plan->enable_custdomain == 'on' || $plan->enable_custsubdomain == 'on')
                <!-- Domain Configuration Section -->
                <div class="col-span-1 md:col-span-2" x-data="{
                    selectedOption: '{{ $store_settings['enable_storelink'] == 'on' ? 'storelink' : ($store_settings['enable_domain'] == 'on' ? 'domain' : ($store_settings['enable_subdomain'] == 'on' ? 'subdomain' : 'storelink')) }}',
                    domainSwitchEnabled: {{ isset($store_settings['domain_switch']) && $store_settings['domain_switch'] == 'on' ? 'true' : 'false' }},
                    copySuccess: false,
                    
                    copyToClipboard(text) {
                        navigator.clipboard.writeText(text).then(() => {
                            this.copySuccess = true;
                            setTimeout(() => this.copySuccess = false, 2000);
                        });
                    }
                }">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
                        <div>
                            <x-label class="mb-2">{{ __('Store Access') }}</x-label>
                            <div class="flex flex-wrap gap-2">
                            <label class="flex-1 cursor-pointer">
                                <input type="radio" name="enable_domain" value="enable_storelink" id="enable_storelink"
                                    class="sr-only peer" @change="selectedOption = 'storelink'"
                                    {{ $store_settings['enable_storelink'] == 'on' ? 'checked' : '' }}>
                                <div class="flex items-center gap-2 p-2 border rounded-lg transition-all
                                            peer-checked:border-primary peer-checked:bg-primary/5
                                            hover:border-primary/50 border-border">
                                    <div class="w-4 h-4 rounded-full bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                                        <svg class="w-2.5 h-2.5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                                        </svg>
                                    </div>
                                    <span class="text-sm font-medium">{{ __('Store Link') }}</span>
                                </div>
                            </label>
                            
                            @if ($plan->enable_custdomain == 'on')
                                <label class="flex-1 cursor-pointer">
                                    <input type="radio" name="enable_domain" value="enable_domain" id="enable_domain"
                                        class="sr-only peer" @change="selectedOption = 'domain'"
                                        {{ $store_settings['enable_domain'] == 'on' ? 'checked' : '' }}>
                                    <div class="flex items-center gap-2 p-2 border rounded-lg transition-all
                                                peer-checked:border-primary peer-checked:bg-primary/5
                                                hover:border-primary/50 border-border">
                                        <div class="w-4 h-4 rounded-full bg-green-100 dark:bg-green-900/30 flex items-center justify-center">
                                            <svg class="w-2.5 h-2.5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9v-9m0-9v9"></path>
                                            </svg>
                                        </div>
                                        <span class="text-sm font-medium">{{ __('Domain') }}</span>
                                    </div>
                                </label>
                            @endif
                            
                            @if ($plan->enable_custsubdomain == 'on')
                                <label class="flex-1 cursor-pointer">
                                    <input type="radio" name="enable_domain" value="enable_subdomain" id="enable_subdomain"
                                        class="sr-only peer" @change="selectedOption = 'subdomain'"
                                        {{ $store_settings['enable_subdomain'] == 'on' ? 'checked' : '' }}>
                                    <div class="flex items-center gap-2 p-2 border rounded-lg transition-all
                                                peer-checked:border-primary peer-checked:bg-primary/5
                                                hover:border-primary/50 border-border">
                                        <div class="w-4 h-4 rounded-full bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center">
                                            <svg class="w-2.5 h-2.5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                            </svg>
                                        </div>
                                        <span class="text-sm font-medium">{{ __('Sub Domain') }}</span>
                                    </div>
                                </label>
                            @endif
                            </div>
                        </div>
                    
                        <div class="bg-muted/30 rounded-lg min-h-[60px] flex items-center" x-cloak>
                            <!-- Store Link Section -->
                            <div x-show="selectedOption === 'storelink'" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="w-full">
                                <x-label for="store_link" class="mb-2">{{ __('Store Link') }}</x-label>
                                <div class="flex gap-2">
                                    <x-input.input type="text" value="{{ $store_settings['store_url'] }}" readonly class="flex-1" />
                                    <x-button.index type="button" variant="outline" @click="copyToClipboard('{{ $store_settings['store_url'] }}')">
                                        <svg x-show="!copySuccess" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                        </svg>
                                        <svg x-show="copySuccess" class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        <span x-text="copySuccess ? '{{ __('Copied!') }}' : '{{ __('Copy') }}'"></span>
                                    </x-button.index>
                                </div>
                            </div>
                        
                            @if ($plan->enable_custdomain == 'on')
                                <!-- Custom Domain Section -->
                                <div x-show="selectedOption === 'domain'" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="w-full">
                                    <div class="space-y-3">
                                        <!-- Domain Switch -->
                                        <div class="grid grid-cols-3 gap-4 items-start">
                                            <div class="col-span-1">
                                                <x-label for="domain_switch" class="mb-2">{{ __('Custom Domain') }}</x-label>
                                                <label class="relative inline-flex items-center cursor-pointer">
                                                    <input type="hidden" name="domain_switch" :value="domainSwitchEnabled ? 'on' : 'off'">
                                                    <input type="checkbox" name="domain_switch" id="domain_switch" class="sr-only peer" x-model="domainSwitchEnabled" {{ isset($store_settings['domain_switch']) && $store_settings['domain_switch'] == 'on' ? 'checked' : '' }}>
                                                    <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary"></div>
                                                </label>
                                            </div>
                                            
                                            <!-- Domain Input -->
                                            <div class="col-span-2" x-show="domainSwitchEnabled" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0">
                                                <x-label for="domains" class="mb-2">{{ __('Domain Name') }}</x-label>
                                                <x-input.input type="text" name="domains" id="domains" value="{{ $store_settings['domains'] }}" placeholder="{{ __('example.com') }}" />
                                                @if($request_msg)
                                                    <p class="text-xs text-muted-foreground mt-1">{{ $request_msg }}</p>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        <!-- DNS Status -->
                                        @if ($domainPointing == 1)
                                            <div class="text-xs p-2 rounded bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-200">
                                                <span class="font-medium text-green-600">{{ __('Note : Before add Custom Domain, your domain A record is pointing to our server IP :') }}{{ $serverIp }}| {{ __('Your Custom Domain IP Is This: ') }}{{ $domainip }}</span>
                                            </div>
                                        @else
                                            <div class="text-xs p-2 rounded bg-yellow-100 text-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-200">
                                                <span class="font-medium">{{ __('Note : Before add Custom Domain, your domain A record is pointing to our server IP :') }}{{ $serverIp }}|</span>
                                                <span class="font-medium text-red-600">{{ __('Your Custom Domain IP Is This: ') }}{{ $domainip }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                            
                            @if ($plan->enable_custsubdomain == 'on')
                                <!-- Subdomain Section -->
                                <div x-show="selectedOption === 'subdomain'" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="w-full">
                                    <div class="space-y-3">
                                        <x-label for="subdomain" class="mb-2">{{ __('Sub Domain') }}</x-label>
                                        <div class="flex">
                                            <x-input.input type="text" name="subdomain" id="subdomain" value="{{ $store_settings['slug'] }}" readonly class="rounded-r-none" />
                                            <span class="inline-flex items-center px-3 rounded-r-md border border-l-0 border-input bg-muted text-muted-foreground text-sm">
                                                .{{ $subdomain_name }}
                                            </span>
                                        </div>
                                        
                                        <!-- Subdomain DNS Status -->
                                        @if ($subdomainPointing == 1)
                                            <div class="text-xs p-2 rounded bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-200">
                                                <span class="font-medium text-green-600">{{ __('Note : Before add Sub Domain, your domain A record is pointing to our server IP :') }}{{ $serverIp }}| {{ __('Your Sub Domain IP Is This: ') }}{{ $domainip }}</span>
                                            </div>
                                        @else
                                            <div class="text-xs p-2 rounded bg-yellow-100 text-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-200">
                                                <span class="font-medium">{{ __('Note : Before add Sub Domain, your domain A record is pointing to our server IP :') }}{{ $serverIp }}|</span>
                                                <span class="font-medium text-red-600">{{ __('Your Sub Domain IP Is This: ') }}{{ $domainip }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @else
                <!-- Simple Store Link -->
                <div class="col-span-1">
                    <x-label class="mb-2">{{ __('Store Link') }}</x-label>
                    <div class="flex gap-2" x-data="{ copySuccess: false }">
                        <x-input.input type="text" value="{{ $store_settings['store_url'] }}" readonly class="flex-1" />
                        <x-button.index type="button" variant="outline" size="sm" @click="navigator.clipboard.writeText('{{ $store_settings['store_url'] }}').then(() => { copySuccess = true; setTimeout(() => copySuccess = false, 2000); })">
                            <svg x-show="!copySuccess" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                            </svg>
                            <svg x-show="copySuccess" class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span x-text="copySuccess ? '{{ __('Copied!') }}' : '{{ __('Copy') }}'"></span>
                        </x-button.index>
                    </div>
                </div>
            @endif
            
            <!-- Store Tagline -->
            <div class="col-span-1">
                <x-label for="tagline" class="mb-1.5">{{ __('Tagline') }}</x-label>
                <x-input.input type="tel" name="tagline" id="tagline" value="{{ $store_settings->tagline ?? '' }}" placeholder="{{ __('Enter Store Tagline') }}" class="w-full" />
            </div>
            
            <!-- Store Address -->
            <div class="col-span-1">
                <x-label for="address" class="mb-1.5">{{ __('Address') }}</x-label>
                <x-input.input type="text" name="address" id="address" value="{{ $store_settings->address ?? '' }}" placeholder="{{ __('Enter Store Address') }}" class="w-full" />
            </div>
            
            <!-- Store City -->
            <div class="col-span-1">
                <x-label for="city" class="mb-1.5">{{ __('City') }}</x-label>
                <x-input.input type="text" name="city" id="city" value="{{ $store_settings->city ?? '' }}" placeholder="{{ __('Enter Store City') }}" class="w-full" />
            </div>
            
            <!-- Store State -->
            <div class="col-span-1">
                <x-label for="state" class="mb-1.5">{{ __('State') }}</x-label>
                <x-input.input type="text" name="state" id="state" value="{{ $store_settings->state ?? '' }}" placeholder="{{ __('Enter Store State') }}" class="w-full" />
            </div>
            
            <!-- Store Zipcode -->
            <div class="col-span-1">
                <x-label for="zipcode" class="mb-1.5">{{ __('Zipcode') }}</x-label>
                <x-input.input type="text" name="zipcode" id="zipcode" value="{{ $store_settings->zipcode ?? '' }}" placeholder="{{ __('Enter Store Zipcode') }}" class="w-full" />
            </div>
            
            <!-- Store Country -->
            <div class="col-span-1">
                <x-label for="country" class="mb-1.5">{{ __('Country') }}</x-label>
                <x-input.input type="text" name="country" id="country" value="{{ $store_settings->country ?? '' }}" placeholder="{{ __('Enter Store Country') }}" class="w-full" />
            </div>

            <!-- Store Default Language -->
            <div class="col-span-1">
                <x-label for="store_default_language" class="mb-1.5">{{ __('Store Default Language') }}</x-label>
                <x-select.index name="store_default_language" id="store_default_language" value="{{ $store_lang ?? 'en' }}" class="w-full">
                    @foreach ($languages as $code => $language)
                        <x-select.option value="{{ $code }}">{{ ucFirst($language) }}</x-select.option>
                    @endforeach
                </x-select.index>
            </div>
            
            <!-- Store Decimal Number Format -->
            <div class="col-span-1">
                <x-label for="decimal_number" class="mb-1.5">{{ __('Decimal Number Format') }}</x-label>
                <x-input.input type="number" name="decimal_number" id="decimal_number" value="{{ $store_settings->decimal_number ?? '2' }}" placeholder="{{ __('Enter Decimal Number Format') }}" class="w-full" />
            </div>

            <!-- Checkout Login Required -->
            <div class="col-span-1">
                <div class="flex items-center gap-2">
                    <x-switch name="is_checkout_login_required" id="is_checkout_login_required" :checked="($store_settings->is_checkout_login_required ?? 'on') == 'on'" />
                    <span class="text-sm">{{ __('Is Checkout Login Required') }}</span>
                </div>
            </div>

            @if ($plan->blog == 'on')
                <!-- Enable Blog -->
                <div class="col-span-1">
                    <div class="flex items-center gap-2">
                        <x-switch name="blog_enable" id="blog_enable" :checked="($store_settings->blog_enable ?? 'off') == 'on'" />
                        <span class="text-sm">{{ __('Blog Menu Dispay') }}</span>
                    </div>
                </div>
            @endif

            @if ($plan->shipping_method == 'on')
                <!-- Enable Shipping Method -->
                <div class="col-span-1">
                    <div class="flex items-center gap-2">
                        <x-switch name="enable_shipping" id="enable_shipping" :checked="($store_settings->enable_shipping ?? 'on') == 'on'" />
                        <span class="text-sm">{{ __('Shipping Method Enable') }}</span>
                    </div>
                </div>
            @endif
            
            <!-- Enable Product Ratting -->
            <div class="col-span-1">
                <div class="flex items-center gap-2">
                    <x-switch name="enable_rating" id="enable_rating" :checked="($store_settings->enable_rating ?? 'off') == 'on'" />
                    <span class="text-sm">{{ __('Product Rating Display') }}</span>
                </div>
            </div>
            
            <!-- Google Analytic -->
            <div class="col-span-1">
                <x-label for="google_analytic" class="mb-1.5">{{ __('Google Analytic') }}</x-label>
                <x-input.input type="text" name="google_analytic" id="google_analytic" value="{{ $store_settings->google_analytic ?? '' }}" placeholder="UA-XXXXXXXXX-X" class="w-full" />
            </div>
            
            <!-- Facebook Pixel -->
            <div class="col-span-1">
                <x-label for="fbpixel_code" class="mb-1.5">{{ __('Facebook Pixel') }}</x-label>
                <x-input.input type="text" name="fbpixel_code" id="fbpixel_code" value="{{ $store_settings->fbpixel_code ?? '' }}" placeholder="UA-0000000-0" class="w-full" />
            </div>
        </div>
        
        <!-- Store Custom JS -->
        <div class="mt-6">
            <x-label for="storejs" class="mb-1.5">{{ __('Store Custom JS') }}</x-label>
            <x-textarea.textarea name="storejs" id="storejs" rows="4" value="{{ $store_settings->storejs ?? '' }}" placeholder="{{ __('Enter Store Custom JS') }}" class="w-full"></x-textarea.textarea>
        </div>
        
        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
            <div class="grid grid-cols-1 gap-x-6 gap-y-5">
                <!-- Store Meta Keywords -->
                <div class="col-span-1">
                    <x-label for="metakeyword" class="mb-1.5">{{ __('Meta Keywords') }}</x-label>
                    <x-input.input type="text" name="metakeyword" id="metakeyword" value="{{ $store_settings->metakeyword ?? '' }}" placeholder="{{ __('Enter Store Meta Keyword') }}" class="w-full" />
                </div>
                
                <!-- Store Meta Description -->
                <div class="col-span-1">
                    <x-label for="metadesc" class="mb-1.5">{{ __('Meta Description') }}</x-label>
                    <x-textarea.textarea name="metadesc" id="metadesc" rows="4" value="{{ $store_settings->metadesc ?? '' }}" placeholder="{{ __('Enter Store Meta Description') }}" class="w-full"></x-textarea.textarea>
                </div>
            </div>

            <!-- Store Meta Image -->
            <div class="col-span-1">
                <x-label class="mb-1.5">{{ __('Meta Image') }}</x-label>
                <div x-data="{ previewUrl: '{{ $metaimage . ($store_settings->metaimage ?? 'default.png') }}' }">
                    <div class="flex items-center gap-4 mb-2">
                        <div class="size-34 rounded-md border flex items-center justify-center bg-muted overflow-hidden">
                            <a :href="previewUrl" target="_blank">
                                <img :src="previewUrl" alt="Meta Image Preview" class="max-h-30 max-w-30 object-contain">
                            </a>
                        </div>
                        <div class="flex-1">
                            <input type="file" name="metaimage" id="metaimage" class="hidden"
                                @change="const file = $event.target.files[0]; 
                                        if(file) { 
                                            previewUrl = URL.createObjectURL(file);
                                        }">
                            <x-button.index type="button" variant="outline" size="sm" @click="document.getElementById('metaimage').click()">
                                {{ __('Choose File') }}
                            </x-button.index>
                        </div>
                    </div>
                    <p class="text-xs text-muted-foreground">{{ __('Recommended size: 200x60px') }}</p>
                </div>
            </div>
        </div>
        
        <div class="mt-8 flex flex-wrap justify-end gap-3">
            <x-dialog>
                <x-dialog.trigger>
                    <x-tooltip.index>
                        <x-tooltip.trigger>
                            <x-button.index type="button" variant="destructive">
                                {{ __('Delete Store') }}
                            </x-button.index>
                        </x-tooltip.trigger>
                        <x-tooltip.content>{{ __('Delete') }}</x-tooltip.content>
                    </x-tooltip.index>
                </x-dialog.trigger>
                <x-dialog.content>
                    <x-dialog.header>
                        <x-dialog.title>{{ __('Confirm Deletion') }}</x-dialog.title>
                    </x-dialog.header>
                    <div class="py-4">
                        {{ __('Are you sure you want to delete this store? This action cannot be undone.') }}
                    </div>
                    <x-dialog.footer>
                        <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
                        <x-button.index type="button" variant="destructive" onclick="event.preventDefault(); document.getElementById('delete-store-{{ $store_settings->id }}').submit();">
                            {{ __('Yes, Delete') }}
                        </x-button.index>
                    </x-dialog.footer>
                </x-dialog.content>
            </x-dialog>
            <x-button.index type="submit" class="px-6">
                {{ __('Save Changes') }}
            </x-button.index>
        </div>
    </x-form.index>

    <form method="POST" action="{{ route('ownerstore.destroy', $store_settings->id) }}" id="delete-store-{{ $store_settings->id }}" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
</div>


@push('script-page')
    <style>
        [x-cloak] { display: none !important; }
    </style>
    <script>
        function myFunction() {
            var copyText = document.getElementById("myInput");
            copyText.select();
            copyText.setSelectionRange(0, 99999)
            document.execCommand("copy");
            show_toastr('Success', "{{ __('Link copied') }}", 'success');
        }
    </script>
@endpush