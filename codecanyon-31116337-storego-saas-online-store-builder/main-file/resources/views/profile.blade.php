@extends('layouts-1.admin')

@php
    $pageTitle = __('Profile');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Profile'), 'active' => true]
    ];
@endphp

@push('css-page')
    <style>
        /* Custom styles for active tab */
        [data-slot="tabs-trigger"].active {
            background-color: var(--muted);
            font-weight: 500;
        }
    </style>
@endpush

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
                        // Smooth scroll to the section
                        targetSection.scrollIntoView({ behavior: 'smooth' });
                    }
                });
            });
            
            // ScrollSpy functionality
            function setActiveTab() {
                let currentSection = '';
                
                sections.forEach(section => {
                    const sectionTop = section.offsetTop;
                    const sectionHeight = section.clientHeight;
                    
                    // Check if we've scrolled to this section (with some offset for better UX)
                    if (window.scrollY >= (sectionTop - 100)) {
                        currentSection = section.getAttribute('id');
                    }
                });
                
                // Update active tab
                if (currentSection) {
                    tabs.forEach(tab => {
                        // Remove active class from all tabs
                        tab.classList.remove('bg-muted', 'font-medium');
                        
                        // Add active class to current tab
                        if (tab.getAttribute('data-value') === currentSection) {
                            tab.classList.add('bg-muted', 'font-medium');
                        }
                    });
                }
            }
            
            // Set active tab on page load
            setActiveTab();
            
            // Set active tab on scroll
            window.addEventListener('scroll', setActiveTab);
        });
    </script>
    <script>
        document.getElementById('file-1').addEventListener('change', function (e) {
            const [file] = e.target.files;
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    document.getElementById('blah').src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
@endpush

@section('content')
<!-- Main Content -->
<main class="flex-1">
    <div class="flex flex-col gap-4">
        
        <div class="flex flex-col lg:flex-row gap-6">
            <div class="w-full md:w-72 shrink-0">
                <div class="sticky top-4">
                    <div class="bg-card border rounded-lg overflow-hidden shadow-sm">
                        <div class="p-4 border-b bg-muted/40">
                            <h3 class="font-medium flex items-center gap-2">
                                <x-icons name="settings" width="14" height="14" />
                                {{ __('Profile Navigation') }}
                            </h3>
                        </div>
                        <x-tabs.index class="w-full" id="settings-tabs">
                            <div class="p-2 space-y-1">
                                <x-tabs.trigger value="personal_info" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                    <x-icons name="user" width="14" height="14" />
                                    <span>{{ __('Personal Info') }}</span>
                                </x-tabs.trigger>
                                <x-tabs.trigger value="change_password" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                    <x-icons name="key" width="14" height="14" />
                                    <span>{{ __('Change Password') }}</span>
                                </x-tabs.trigger>
                                @if($userDetail->type == 'super admin' || $userDetail->type == 'Owner')
                                    <x-tabs.trigger value="two_factor_authentication" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <x-icons name="lock" width="14" height="14" />
                                        <span>{{ __('Two Factor Authentication') }}</span>
                                    </x-tabs.trigger>
                                @endif
                            </div>
                        </x-tabs.index>
                    </div>
                </div>
            </div>
            
            <div class="flex-1">
                <div class="space-y-8">
                    <section id="personal_info" class="scroll-mt-16 scrollspy-section">
                        <div class="bg-card border rounded-lg p-6 shadow-sm">
                            <h2 class="text-2xl font-semibold mb-6">{{ __('Personal Info') }}</h2>
                            
                            <x-form.index action="{{ route('update.account') }}" method="PUT" enctype="multipart/form-data" class="needs-validation" novalidate>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    <!-- Avatar Upload Section -->
                                    <div class="flex flex-col items-center text-center gap-4 col-span-1">
                                        <h4 class="text-lg font-semibold">{{ __('Picture') }}</h4>
                                        <div class="w-24 h-24 rounded-full border-2 border-primary overflow-hidden">
                                            <img id="blah" src="{{ !empty($userDetail->avatar) ? $profile . '/' . $userDetail->avatar : $profile . '/avatar.png' }}" alt="avatar" class="object-cover w-full h-full user-img" />
                                        </div>
                                
                                        <div class="w-full text-center">
                                            <label for="file-1" class="cursor-pointer inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-primary rounded hover:bg-primary/90 gap-2">
                                                <x-icons name="upload-image" class="w-4 h-4" /> {{ __('Choose file here') }}
                                                <input type="file" id="file-1" name="profile" class="hidden file" data-filename="profile_update">
                                            </label>
                                        </div>
                                    </div>
                                
                                    <!-- Name & Email Fields -->
                                    <div class="md:col-span-2 grid grid-cols-1 gap-4">
                                        <div class="col-span-1">
                                            <x-label for="name" class="mb-1.5">{{ __('Name') }} <x-required></x-required></x-label>
                                            <x-input.input type="text" name="name" id="name" value="{{ isset($userDetail) ? $userDetail->name : '' }}" placeholder="{{ __('Enter Name') }}" class="w-full" required />
                                        </div>
                                        <div class="col-span-1">
                                            <x-label for="email" class="mb-1.5">{{ __('Email') }} <x-required></x-required></x-label>
                                            <x-input.input type="text" name="email" id="email" value="{{ isset($userDetail) ? $userDetail->email : '' }}" placeholder="{{ __('Enter Email') }}" class="w-full" required />
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mt-8 flex justify-end">
                                    <x-button.index type="submit" class="px-6">
                                        {{ __('Save Settings') }}
                                    </x-button.index>
                                </div>
                            </x-form.index>
                        </div>
                    </section>

                    <section id="change_password" class="scroll-mt-16 scrollspy-section">
                        <div class="bg-card border rounded-lg p-6 shadow-sm">
                            <h2 class="text-2xl font-semibold mb-6">{{ __('Change Password') }}</h2>
                            
                            <x-form.index action="{{ route('update.password', $userDetail->id) }}" method="PUT" enctype="multipart/form-data" class="needs-validation" novalidate>
                                <div class="grid grid-cols-1 gap-x-6 gap-y-5">
                                    <div class="grid grid-cols-1 gap-x-6 gap-y-5">
                                        <div class="col-span-1">
                                            <x-label for="current_password" class="mb-1.5">{{ __('Current Password') }} <x-required></x-required></x-label>
                                            <x-input.input type="password" name="current_password" id="current_password" value="" placeholder="{{ __('Enter Current Password') }}" class="w-full" required />
                                        </div>
                                        <div class="col-span-1">
                                            <x-label for="new_password" class="mb-1.5">{{ __('New Password') }} <x-required></x-required></x-label>
                                            <x-input.input type="password" name="new_password" id="new_password" value="" placeholder="{{ __('Enter New Password') }}" class="w-full" required />
                                        </div>

                                        <div class="col-span-1">
                                            <x-label for="confirm_password" class="mb-1.5">{{ __('Re-type New Password') }} <x-required></x-required></x-label>
                                            <x-input.input type="password" name="confirm_password" id="confirm_password" value="" placeholder="{{ __('Enter Re-type New Password') }}" class="w-full" required />
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mt-8 flex justify-end">
                                    <x-button.index type="submit" class="px-6">
                                        {{ __('Save Settings') }}
                                    </x-button.index>
                                </div>
                            </x-form.index>
                        </div>
                    </section>

                    @if($userDetail->type == 'super admin' || $userDetail->type == 'Owner')
                        <section id="two_factor_authentication" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('Two Factor Authentication') }}</h2>
                                
                                <p class="text-sm text-gray-700 mb-4">
                                    {{ __('Two factor authentication (2FA) strengthens access security by requiring two methods (also referred to as factors) to verify your identity. Two factor authentication protects against phishing, social engineering and password brute force attacks and secures your logins from attackers exploiting weak or stolen credentials.') }}
                                </p>
                        
                                @if ($userDetail->google2fa_secret == null)
                                    <form method="POST" action="{{ route('generate2faSecret') }}" class="text-center">
                                        @csrf
                                        <x-button.index type="submit">
                                            {{ __('Generate Secret Key to Enable 2FA') }}
                                        </x-button.index>
                                    </form>
                        
                                @elseif ($userDetail->google2fa_secret != null && $userDetail->google2fa_enable == 0)
                                    @php
                                        $svg_base64 = base64_encode($userDetail->google2fa_url);
                                        $data_uri = 'data:image/svg+xml;base64,' . $svg_base64;
                                    @endphp
                        
                                    <ol class="text-sm text-gray-700 space-y-2 mb-4 list-decimal pl-5">
                                        <li>
                                            {{ __('Install "Google Authentication App" on your') }}
                                            <a href="https://apps.apple.com/us/app/google-authenticator/id388497605" target="_blank" class="text-primary">{{ __('iOS') }}</a>
                                            {{ __('or') }}
                                            <a href="https://play.google.com/store/apps/details?id=com.google.android.apps.authenticator2" target="_blank" class="text-primary">{{ __('Android phone.') }}</a>
                                        </li>
                                        <li>
                                            {{ __('Open the Google Authentication App and scan the QR code below.') }}
                                        </li>
                                    </ol>
                        
                                    <div class="mb-4">
                                        <img src="{{ $data_uri }}" alt="QR Code" class="w-40 h-40" />
                                    </div>
                        
                                    <p class="text-sm text-gray-700 mb-2">
                                        {{ __('Alternatively, you can use the code:') }}
                                        <code class="bg-gray-100 border border-gray-200 px-2 py-1 rounded text-xs ml-1">
                                            {{ $userDetail->google2fa_secret }}
                                        </code>
                                    </p>
                        
                                    <p class="text-sm text-gray-700 mb-3">{{ __('Enter the 6-digit Google Authentication code from the app:') }}</p>
                        
                                    <form method="POST" action="{{ route('enable2fa') }}" class="needs-validation" novalidate>
                                        @csrf
                                        <div class="mb-4">
                                            <x-label for="secret" class="mb-1.5">{{ __('Authenticator Code') }} <x-required></x-required></x-label>
                                            <x-input.input type="password" name="secret" id="secret" required class="w-full" placeholder="{{ __('Enter the code from your authenticator app') }}" />
                                        </div>
                                        <div class="text-center">
                                            <x-button.index type="submit" class="mt-2">
                                                {{ __('Enable 2FA') }}
                                            </x-button.index>
                                        </div>
                                    </form>
                        
                                @else
                                    <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded mb-4">
                                        {{ __('2FA is currently') }} <strong>{{ __('Enabled') }}</strong> {{ __('on your account.') }}
                                    </div>
                        
                                    <p class="text-sm text-gray-700 mb-4">
                                        {{ __('If you are looking to disable Two Factor Authentication, please confirm your password and click the Disable 2FA button.') }}
                                    </p>
                        
                                    <form method="POST" action="{{ route('disable2fa') }}" class="needs-validation" novalidate>
                                        @csrf
                                        <div class="mb-4">
                                            <x-label for="password" class="mb-1.5">{{ __('Current Password') }} <x-required></x-required></x-label>
                                            <x-input.input type="password" name="password" id="password" required class="w-full" placeholder="{{ __('Enter Your Current Password') }}" />
                                        </div>
                                        <div class="text-center">
                                            <x-button.index type="submit" class="mt-2">
                                                {{ __('Disable 2FA') }}
                                            </x-button.index>
                                        </div>
                                    </form>
                                @endif
                                {{-- <x-form.index action="{{ route('referral-program.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                                    <div class="grid grid-cols-1 gap-x-6 gap-y-5">
                                        <div class="col-span-1">
                                            <div class="flex items-center justify-between">
                                                <x-label for="is_enable" class="text-sm font-medium">{{ __('Enable Referral setting') }}</x-label>
                                                <x-switch name="is_enable" id="enable_referral" :checked="isset($setting) && $setting->is_enable == '1' ? true : false" onchange="toggleReferralSettings()" />
                                            </div>
                                            <p class="text-xs text-muted-foreground mt-1">{{ __('Enable or disable Referral setting') }}</p>
                                        </div>
                                        <hr class="border-t border-border" />
                
                                        <div id="referral-settings" class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
                                            <div class="col-span-1">
                                                <x-label for="percentage" class="block text-sm font-medium mb-1.5">{{ __('Commission Percentage (%)') }} <x-required></x-required></x-label>
                                                <x-input.input type="number" name="percentage" id="percentage" value="{{ isset($setting) ? $setting->percentage : '' }}" placeholder="{{ __('Enter Commission Percentage') }}" min="0" class="w-full" required />
                                            </div>

                                            <div class="col-span-1">
                                                <x-label for="minimum_threshold_amount" class="block text-sm font-medium mb-1.5">{{ __('Minimum Threshold Amount') }} <x-required></x-required></x-label>
                                                <x-input.input type="number" name="minimum_threshold_amount" id="minimum_threshold_amount" value="{{ isset($setting) ? $setting->minimum_threshold_amount : '' }}" placeholder="{{ __('Minimum Threshold Amount') }}" min="0" class="w-full" required />
                                            </div>

                                            <div class="col-span-2">
                                                <x-summernote name="guideline" label="{{ __('GuideLines') }}" :value="(isset($setting) ? $setting->guideline : '')" required />
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-8 flex justify-end">
                                        <x-button.index type="submit" class="px-6">
                                            {{ __('Save Settings') }}
                                        </x-button.index>
                                    </div>
                                </x-form.index> --}}
                            </div>
                        </section>
                    @endif
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@push('script-page')
    {{-- <script>
        $(document).on('click', '.list-group-item', function() {
            $('.list-group-item').removeClass('active');
            $('.list-group-item').removeClass('text-primary');
            setTimeout(() => {
                $(this).addClass('active').removeClass('text-primary');
            }, 10);
        });

        var type = window.location.hash.substr(1);
        $('.list-group-item').removeClass('active');
        $('.list-group-item').removeClass('text-primary');
        if (type != '') {
            $('a[href="#' + type + '"]').addClass('active').removeClass('text-primary');
        } else {
            $('.list-group-item:eq(0)').addClass('active').removeClass('text-primary');
        }




        var scrollSpy = new bootstrap.ScrollSpy(document.body, {
            target: '#useradd-sidenav',
            offset: 300
        })
    </script> --}}
@endpush
