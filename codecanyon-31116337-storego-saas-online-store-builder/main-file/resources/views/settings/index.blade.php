@extends('layouts-1.admin')

@php
    $storagesetting = \App\Models\Utility::StorageSettings();
    $logo = $storagesetting['storage_setting'] == 'wasabi' || $storagesetting['storage_setting'] == 's3' 
        ? \App\Models\Utility::get_file('uploads/logo') 
        : \App\Models\Utility::get_file('uploads/logo/');

    $s_logo = \App\Models\Utility::get_file('uploads/store_logo/');
    $settings = App\Models\Utility::settings();
    $languages = \App\Models\Utility::languages();
    $setting_color = App\Models\Utility::colorset();
    $color = !empty($setting_color['color']) ? $setting_color['color'] : '#16a34a';
    $flag = !empty($settings['color_flag']) ? $settings['color_flag'] : 'false';
    $plan = \App\Models\Plan::find($user->plan);

    $logo_img = \App\Models\Utility::getValByName('company_logo');
    
    if ($user->type != 'super admin') {
        $theme_name = isset($store_settings) ? $store_settings->theme_dir : 'theme1';
        $brand_logo = \App\Models\Utility::get_file('uploads/'. $theme_name .'/brand_logo/');

        $store_lang = $store_settings->lang;
        $logo_light = \App\Models\Utility::getValByName('company_logo_light');
        $logo_dark = \App\Models\Utility::getValByName('company_logo_dark');
        $company_favicon = \App\Models\Utility::getValByName('company_favicon');
        $metaimage = Utility::get_file('uploads/metaImage/');
    }

    $pageTitle = $user->type == 'super admin' ? __('Settings') : __('Store Settings');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => $pageTitle, 'active' => true]
    ];
    $store    = $user->current_store;

    $file_type = config('files_types');

    $local_storage_validation = $settings['local_storage_validation'];
    $local_storage_validations = explode(',', $local_storage_validation);

    $s3_storage_validation = $settings['s3_storage_validation'];
    $s3_storage_validations = explode(',', $s3_storage_validation);

    $wasabi_storage_validation = $settings['wasabi_storage_validation'];
    $wasabi_storage_validations = explode(',', $wasabi_storage_validation);
@endphp

@section('page-title')
    {{ $pageTitle }}
@endsection

@section('content')
    <div class="flex flex-col md:flex-row gap-6">
        <!-- Settings Navigation -->
        <div class="w-full md:w-72 shrink-0">
            <div class="sticky top-19">
                <div class="bg-card border rounded-lg overflow-hidden shadow-sm">
                    <div class="p-4 border-b bg-muted/40">
                        <h3 class="font-medium flex items-center gap-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5">
                                <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                            {{ __('Settings Navigation') }}
                        </h3>
                    </div>
                    <x-tabs.index class="w-full" id="settings-tabs" default-value="brand-settings">
                        <div class="p-2 space-y-1">
                            @if ($user->type == 'super admin')
                                <x-tabs.trigger value="brand-settings" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link !gap-4">
                                    <x-icons name="layers" class="w-4 h-4" />
                                    <span>{{ __('Brand Settings') }}</span>
                                </x-tabs.trigger>
                                <x-tabs.trigger value="payment-settings" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link !gap-4">
                                    <x-icons name="credit-card" class="w-4 h-4" />
                                    <span>{{ __('Payment Settings') }}</span>
                                </x-tabs.trigger>
                                <x-tabs.trigger value="email-settings" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link !gap-4">
                                    <x-icons name="mail" class="w-4 h-4" />
                                    <span>{{ __('Email Settings') }}</span>
                                </x-tabs.trigger>
                                <x-tabs.trigger value="recaptcha-settings" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link !gap-4">
                                    <x-icons name="lock" class="w-4 h-4" />
                                    <span>{{ __('ReCaptcha Settings') }}</span>
                                </x-tabs.trigger>
                                <x-tabs.trigger value="storage-settings" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link !gap-4">
                                    <x-icons name="server" class="w-4 h-4" />
                                    <span>{{ __('Storage Settings') }}</span>
                                </x-tabs.trigger>
                                <x-tabs.trigger value="cache-settings" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link !gap-4">
                                    <x-icons name="recursive" class="w-4 h-4" />
                                    <span>{{ __('Cache Settings') }}</span>
                                </x-tabs.trigger>
                                <x-tabs.trigger value="cookie-settings" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link !gap-4">
                                    <x-icons name="cookie" class="w-4.5 h-4.5" />
                                    <span>{{ __('Cookie Settings') }}</span>
                                </x-tabs.trigger>
                                <x-tabs.trigger value="chatgpt-settings" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link !gap-4">
                                    <x-icons name="chat" class="w-4 h-4" />
                                    <span>{{ __('Chat GPT Settings') }}</span>
                                </x-tabs.trigger>
                            @else
                                <x-tabs.trigger value="brand-settings" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link !gap-4">
                                    <x-icons name="layers" class="w-4 h-4" />
                                    <span>{{ __('Brand Settings') }}</span>
                                </x-tabs.trigger>
                                <x-tabs.trigger value="store-settings" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link !gap-4">
                                    <x-icons name="shop" class="w-4.5 h-4.5" />
                                    <span>{{ __('Store Settings') }}</span>
                                </x-tabs.trigger>
                                <x-tabs.trigger value="payment-settings" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link !gap-4">
                                    <x-icons name="credit-card" class="w-4 h-4" />
                                    <span>{{ __('Payment Settings') }}</span>
                                </x-tabs.trigger>
                                <x-tabs.trigger value="email-settings" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link !gap-4">
                                    <x-icons name="mail" class="w-4 h-4" />
                                    <span>{{ __('Email Settings') }}</span>
                                </x-tabs.trigger>
                                <x-tabs.trigger value="whatsapp-settings" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link !gap-4">
                                    <x-icons name="chat" class="w-4 h-4" />
                                    <span>{{ __('Whatsapp Settings') }}</span>
                                </x-tabs.trigger>
                                <x-tabs.trigger value="twilio-settings" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link !gap-4">
                                    <x-icons name="phone" class="w-4.5 h-4.5" />
                                    <span>{{ __('Twilio Settings') }}</span>
                                </x-tabs.trigger>
                                <x-tabs.trigger value="pixel-settings" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link !gap-4">
                                    <x-icons name="image" class="w-4 h-4" />
                                    <span>{{ __('Pixel Settings') }}</span>
                                </x-tabs.trigger>
                                @if ($plan->pwa_store == 'on')
                                    <x-tabs.trigger value="pwa-settings" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link !gap-4">
                                        <x-icons name="screen" class="w-4 h-4" />
                                        <span>{{ __('PWA Settings') }}</span>
                                    </x-tabs.trigger>
                                @endif
                                <x-tabs.trigger value="webhook-settings" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link !gap-4">
                                    <x-icons name="share-2" class="w-4 h-4" />
                                    <span>{{ __('Webhook Settings') }}</span>
                                </x-tabs.trigger>
                            @endif
                        </div>
                    </x-tabs.index>
                </div>
            </div>
        </div>
        
        <!-- Settings Content -->
        <div class="flex-1">
            <div class="space-y-8">
                <!-- Brand Settings Section -->
                <section id="brand-settings" class="scroll-mt-16 scrollspy-section">
                    @include('settings.brand')
                </section>
                
                @if ($user->type != 'super admin')
                    <!-- Store Settings Section -->
                    <section id="store-settings" class="scroll-mt-16 scrollspy-section">
                        @include('settings.store')
                    </section>
                @endif
                
                <!-- Payment Settings Section -->
                <section id="payment-settings" class="scroll-mt-16 scrollspy-section">
                    @include('settings.payment')
                </section>
                
                <!-- Email Settings Section -->
                <section id="email-settings" class="scroll-mt-16 scrollspy-section">
                    @include('settings.email')
                </section>
                
                @if ($user->type == 'super admin')
                    <!-- ReCaptcha Settings Section -->
                    <section id="recaptcha-settings" class="scroll-mt-16 scrollspy-section">
                        @include('settings.recaptcha')
                    </section>
                    
                    <!-- Storage Settings Section -->
                    <section id="storage-settings" class="scroll-mt-16 scrollspy-section">
                        @include('settings.storage')
                    </section>
                    
                    <!-- Cache Settings Section -->
                    <section id="cache-settings" class="scroll-mt-16 scrollspy-section">
                        @include('settings.cache')
                    </section>
                    
                    <!-- Cookie Settings Section -->
                    <section id="cookie-settings" class="scroll-mt-16 scrollspy-section">
                        @include('settings.cookie')
                    </section>
                    
                    <!-- ChatGPT Settings Section -->
                    <section id="chatgpt-settings" class="scroll-mt-16 scrollspy-section">
                        @include('settings.chatgpt')
                    </section>
                @else
                    <!-- WhatsApp Settings Section -->
                    <section id="whatsapp-settings" class="scroll-mt-16 scrollspy-section">
                        @include('settings.whatsapp')
                    </section>
                    
                    <!-- Twilio Settings Section -->
                    <section id="twilio-settings" class="scroll-mt-16 scrollspy-section">
                        @include('settings.twilio')
                    </section>
                    
                    <!-- Pixel Settings Section -->
                    <section id="pixel-settings" class="scroll-mt-16 scrollspy-section">
                        @include('settings.pixel')
                    </section>
                    
                    @if ($plan->pwa_store == 'on')
                        <!-- PWA Settings Section -->
                        <section id="pwa-settings" class="scroll-mt-16 scrollspy-section">
                            @include('settings.pwa')
                        </section>
                    @endif
                    
                    <!-- Webhook Settings Section -->
                    <section id="webhook-settings" class="scroll-mt-16 scrollspy-section">
                        @include('settings.webhook')
                    </section>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('script-page')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle tab navigation with scrolling
        const tabs = document.querySelectorAll('[data-slot="tabs-trigger"]');
        const sections = document.querySelectorAll('.scrollspy-section');
        
        // Click handler for tabs
        tabs.forEach(tab => {
            tab.addEventListener('click', function() {
                const targetId = this.getAttribute('data-value');
                const targetSection = document.getElementById(targetId);
                
                if (targetSection) {
                    targetSection.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });
        
        // ScrollSpy functionality
        function setActiveTab() {
            let currentSection = '';
            
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                
                if (window.scrollY >= (sectionTop - 100)) {
                    currentSection = section.getAttribute('id');
                }
            });
            
            if (currentSection) {
                tabs.forEach(tab => {
                    tab.classList.remove('bg-muted', 'font-medium');
                    
                    if (tab.getAttribute('data-value') === currentSection) {
                        tab.classList.add('bg-muted', 'font-medium');
                    }
                });
            }
        }
        
        setActiveTab();
        window.addEventListener('scroll', setActiveTab);
    });

    // Theme color functionality
    function check_theme(color_val) {
        $('.theme-color').prop('checked', false);
        $('input[value="' + color_val + '"]').prop('checked', true);
    }

    // Storage setting toggle
    $(document).on('change', '[name=storage_setting]', function() {
        if ($(this).val() == 's3') {
            $('.s3-setting').removeClass('d-none');
            $('.wasabi-setting').addClass('d-none');
            $('.local-setting').addClass('d-none');
        } else if ($(this).val() == 'wasabi') {
            $('.s3-setting').addClass('d-none');
            $('.wasabi-setting').removeClass('d-none');
            $('.local-setting').addClass('d-none');
        } else {
            $('.s3-setting').addClass('d-none');
            $('.wasabi-setting').addClass('d-none');
            $('.local-setting').removeClass('d-none');
        }
    });

    // Domain switch toggle
    $(document).on('change', '#domain_switch', function() {
        if ($(this).is(':checked')) {
            $('.domain_text').show();
        } else {
            $('.domain_text').hide();
            $('.request_msg').hide();
        }
    });
</script>
@endpush