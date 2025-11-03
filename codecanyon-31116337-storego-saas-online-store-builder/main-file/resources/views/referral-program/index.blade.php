@extends('layouts-1.admin')

@php
    $pageTitle = __('Referral Program');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Referral Program'), 'active' => true]
    ];
@endphp

@push('css-page')
    {{-- <link rel="stylesheet" href="{{ asset('custom/libs/summernote/summernote-bs4.css') }}"> --}}
    <style>
        /* Custom styles for active tab */
        [data-slot="tabs-trigger"].active {
            background-color: var(--muted);
            font-weight: 500;
        }
    </style>
@endpush

@push('script-page')
{{-- <script src="{{ asset('custom/libs/summernote/summernote-bs4.js') }}"></script> --}}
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
        function toggleReferralSettings(event) {
            const enableSwitch = document.getElementById('enable_referral');
            let enabled;
            if (event && typeof event.detail !== 'undefined') {
                enabled = event.detail;
            } else {
                enabled = enableSwitch.getAttribute('aria-checked') === 'true';
            }

            const settingsDiv = document.getElementById('referral-settings');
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
            const enableSwitch = document.getElementById('enable_referral');
            if (enableSwitch) {
                enableSwitch.addEventListener('input', toggleReferralSettings);
                toggleReferralSettings(); 
            }
        });
    </script>
@endpush

@section('content')
<!-- Main Content -->
<main class="flex-1">
    <div class="flex flex-col gap-4">
        
        <div class="flex flex-col md:flex-row gap-6">
            <!-- Vertical Tabs Navigation -->
            <div class="w-full md:w-72 shrink-0">
                <div class="sticky top-4">
                    <div class="bg-card border rounded-lg overflow-hidden shadow-sm">
                        <div class="p-4 border-b bg-muted/40">
                            <h3 class="font-medium flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5">
                                    <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                {{ __('Referral Program Navigation') }}
                            </h3>
                        </div>
                        <x-tabs.index class="w-full" id="settings-tabs">
                            <div class="p-2 space-y-1">
                                <x-tabs.trigger value="transaction" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                    <x-icons name="credit-card" width="14" height="14" />
                                    <span>{{ __('Transaction') }}</span>
                                </x-tabs.trigger>
                                <x-tabs.trigger value="payout-request" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                    <x-icons name="payout-request" width="14" height="14" />
                                    <span>{{ __('Payout Request') }}</span>
                                </x-tabs.trigger>
                                <x-tabs.trigger value="settings" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                    <x-icons name="settings" width="14" height="14" />
                                    <span>{{ __('Settings') }}</span>
                                </x-tabs.trigger>
                            </div>
                        </x-tabs.index>
                    </div>
                </div>
            </div>

            <!-- Settings Content -->
            <div class="flex-1">
                <div class="space-y-8">
                    <section id="transaction" class="scroll-mt-16 scrollspy-section">
                        <div class="bg-card border rounded-lg p-6 shadow-sm">
                            <h2 class="text-2xl font-semibold mb-6">{{ __('Transaction') }}</h2>
                            <x-table :data="$transactions" :columns="$columns" :pagination="$transactions" />
                        </div>
                    </section>
                    
                    <section id="payout-request" class="scroll-mt-16 scrollspy-section">
                        <div class="bg-card border rounded-lg p-6 shadow-sm">
                            <h2 class="text-2xl font-semibold mb-6">{{ __('Payout Request') }}</h2>
                            <div class="border rounded-md overflow-auto shadow-sm">
                                <table class="w-full text-sm">
                                    <thead>
                                        <tr class="bg-muted/50">
                                            <th class="px-4 py-3 text-left font-medium">#</th>
                                            <th class="px-4 py-3 text-left font-medium">{{ __('Owner Name') }}</th>
                                            <th class="px-4 py-3 text-left font-medium">{{ __('Requested Date')}}</th>
                                            <th class="px-4 py-3 text-left font-medium">{{ __('Requested Amount') }}</th>
                                            <th class="px-4 py-3 text-left font-medium">{{ __('Action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y">
                                        @forelse($payRequests as $key => $transaction)
                                            <tr>
                                                <td class="px-4 py-3"> {{( ++ $key)}} </td>
                                                <td class="px-4 py-3">{{ !empty( $transaction->getCompany) ? $transaction->getCompany->name : '-'}}</td>
                                                <td class="px-4 py-3">{{ $transaction->date }}</td>
                                                <td class="px-4 py-3">{{ $currency . $transaction->req_amount }}</td>
                                                <td class="px-4 py-3 text-right">
                                                    <div class="flex justify-end gap-2">
                                                        <x-tooltip.index>
                                                            <x-tooltip.trigger>
                                                                <a href="{{route('amount.request',[$transaction->id,1])}}">
                                                                    <x-button.index type="button" variant="outline" size="sm" class="flex-1">
                                                                        <x-icons name="check" width="14" height="14" />
                                                                    </x-button.index>
                                                                </a>
                                                            </x-tooltip.trigger>
                                                            <x-tooltip.content>
                                                                {{ __('Approve') }}
                                                            </x-tooltip.content>
                                                        </x-tooltip.index>
                                                        <x-tooltip.index>
                                                            <x-tooltip.trigger>
                                                                <a href="{{route('amount.request',[$transaction->id,0])}}">
                                                                    <x-button.index type="button" variant="destructive" size="sm" class="flex-1">
                                                                        <x-icons name="x" width="14" height="14" />
                                                                    </x-button.index>
                                                                </a>
                                                            </x-tooltip.trigger>
                                                            <x-tooltip.content>
                                                                {{ __('Reject') }}
                                                            </x-tooltip.content>
                                                        </x-tooltip.index>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="p-4 text-center text-muted-foreground">
                                                    {{ __('No records found') }}
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </section>
                    
                    <section id="settings" class="scroll-mt-16 scrollspy-section">
                        <div class="bg-card border rounded-lg p-6 shadow-sm">
                            <h2 class="text-2xl font-semibold mb-6">{{ __('Settings') }}</h2>
                            
                            <x-form.index action="{{ route('referral-program.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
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

                                        <div class="col-span-1 md:col-span-2">
                                            <x-summernote name="guideline" label="{{ __('GuideLines') }}" :value="(isset($setting) ? $setting->guideline : '')" required />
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
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
