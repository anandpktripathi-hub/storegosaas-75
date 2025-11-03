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
        $('.cp_link').on('click', function() {
            var value = $(this).attr('data-link');
            var $temp = $("<input>");
            $("body").append($temp);
            $temp.val(value).select();
            document.execCommand("copy");
            $temp.remove();
            show_toastr('Success', '{{ __('Link Copy on Clipboard') }}', 'success')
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
                                <x-tabs.trigger value="guideline" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                    <x-icons name="payout-request" width="14" height="14" />
                                    <span>{{ __('GuideLine') }}</span>
                                </x-tabs.trigger>
                                <x-tabs.trigger value="referral-transaction" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                    <x-icons name="credit-card" width="14" height="14" />
                                    <span>{{ __('Referral Transaction') }}</span>
                                </x-tabs.trigger>
                                <x-tabs.trigger value="payout" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                    <x-icons name="payment" width="14" height="14" />
                                    <span>{{ __('Payout') }}</span>
                                </x-tabs.trigger>
                            </div>
                        </x-tabs.index>
                    </div>
                </div>
            </div>

            <!-- Settings Content -->
            <div class="flex-1">
                <div class="space-y-8">
                    <section id="guideline" class="scroll-mt-16 scrollspy-section">
                        <div class="bg-card border rounded-lg p-6 shadow-sm">
                            <h2 class="text-2xl font-semibold mb-6">{{ __('GuideLine') }}</h2>
                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                <!-- Icon Card 1 -->
                                <div class="bg-white dark:bg-gray-800 rounded-xl overflow-hidden border rounded-lg shadow">
                                    <div class="p-5">
                                        <div class="">
                                            <h4 class="font-medium">{{ __('Refer ') . \Auth::user()->name . __(' and earn ') . $currency . (isset($setting) ? $setting->minimum_threshold_amount : '') . __(' per paid signup!') }}</h4>

                                            {!! isset($setting) ? $setting->guideline : '' !!}
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Icon Card 2 -->
                                <div class="">
                                    <div class="p-5">
                                        <h4 class="text-center font-medium mb-2">{{ __('Share Your Link') }}</h4>
                                        <div class="flex justify-center items-center">
                                            <x-tooltip.index>
                                                <x-tooltip.trigger>
                                                    <a href="javascript::void(0);" class="cp_link flex items-center justify-between gap-2 w-full max-w-full px-3 py-2 bg-background dark:bg-input/30 border dark:border-input rounded-md text-sm font-medium text-gray-800 dark:text-white shadow-xs hover:bg-accent hover:text-accent-foreground transition-all"
                                                        data-link="{{ route('register', ['ref_id' => \Auth::user()->referral_code]) }}">
                                                        {{ route('register', ['ref' => \Auth::user()->referral_code]) }}
                                                        <button class="ml-2 text-gray-400 hover:text-gray-600 flex-shrink-0">
                                                            <x-icons name="clipboard" class="h-4 w-4" />
                                                        </button>
                                                    </a>
                                                </x-tooltip.trigger>
                                                <x-tooltip.content side="bottom">
                                                    {{ __('Click to copy referral link') }}
                                                </x-tooltip.content>
                                            </x-tooltip.index>
                                        </div>
                                        @if(isset($setting) && $setting->is_enable == 0 || !isset($setting))
                                            <h6 class="text-end text-red-500 text-sm mt-2">{{ __('Note : super admin has disabled the referral program.') }}</h6>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <section id="referral-transaction" class="scroll-mt-16 scrollspy-section">
                        <div class="bg-card border rounded-lg p-6 shadow-sm">
                            <h2 class="text-2xl font-semibold mb-6">{{ __('Referral Transaction') }}</h2>
                            <x-table :data="$transactions" :columns="$columns" :pagination="$transactions" />
                        </div>
                    </section>
                    <section id="payout" class="scroll-mt-16 scrollspy-section">
                        <div class="bg-card border rounded-lg p-6 shadow-sm mb-8">
                            <div class="flex justify-between">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('Payout') }}</h2>
                                <div class="flex justify-end gap-2">
                                    @if (\Auth::user()->commission_amount > $paidAmount)
                                        @if ($paymentRequest == null)
                                            <x-dialog>
                                                <x-dialog.trigger>
                                                    <x-tooltip.index>
                                                        <x-tooltip.trigger>
                                                            <a data-url = "{{ route('request.amount.sent', [$paidAmount]) }}"
                                                            data-ajax-popup="true"
                                                            data-title="{{ __('Send Request') }}">
                                                                <x-button.index type="button" size="sm" class="flex-1">
                                                                    <x-icons name="arrow-corner-up-right" width="14" height="14" />
                                                                </x-button.index>
                                                            </a>
                                                        </x-tooltip.trigger>
                                                        <x-tooltip.content>
                                                            {{ __('Send Request') }}
                                                        </x-tooltip.content>
                                                    </x-tooltip.index>
                                                </x-dialog.trigger>
                                                {{-- <x-referral-program.request_amount :paidAmount="$paidAmount ?? 0" :objUser="$objUser ?? []" /> --}}
                                                @component('referral-program.request_amount', ['paidAmount' => $paidAmount, 'objUser' => $objUser])
                                                @endcomponent
                                            </x-dialog>                                        
                                        @else
                                            <x-tooltip.index>
                                                <x-tooltip.trigger>
                                                    <a href="{{ route('request.amount.cancel', \Auth::user()->id) }}" data-title="{{ __('Cancel Request') }}">
                                                        <x-button.index type="button" variant="destructive" size="sm" class="flex-1">
                                                            <x-icons name="x" width="14" height="14" />
                                                        </x-button.index>
                                                    </a>
                                                </x-tooltip.trigger>
                                                <x-tooltip.content>
                                                    {{ __('Cancel Request') }}
                                                </x-tooltip.content>
                                            </x-tooltip.index>
                                        @endif
                                    @endif
                                </div>
                            </div>
                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                <div class="bg-white dark:bg-gray-800 rounded-xl overflow-hidden shadow">
                                    <div class="p-5">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 bg-indigo-500 rounded-md p-3">
                                                <x-icons name="dollar-sign" class="h-6 w-6 text-white" />
                                            </div>
                                            <div class="ml-5">
                                                <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">{{ __('Total Commission Amount') }}</p>
                                                <div class="flex items-baseline">
                                                    <p class="text-2xl font-semibold text-gray-900 dark:text-white">{{ $currency . \Auth::user()->commission_amount }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-white dark:bg-gray-800 rounded-xl overflow-hidden shadow">
                                    <div class="p-5">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 bg-emerald-500 rounded-md p-3">
                                                <x-icons name="payment" class="h-6 w-6 text-white" />
                                            </div>
                                            <div class="ml-5">
                                                <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">{{ __('Paid Commission Amount') }}</p>
                                                <div class="flex items-baseline">
                                                    <p class="text-2xl font-semibold text-gray-900 dark:text-white">{{ $currency . $paidAmount }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-card border rounded-lg p-6 shadow-sm">
                            <h2 class="text-2xl font-semibold mb-6">{{ __('Payout History') }}</h2>
                            <div class="border rounded-md overflow-auto shadow-sm">
                                <table class="w-full text-sm">
                                    <thead>
                                        <tr class="bg-muted/50">
                                            <th class="px-4 py-3 text-left font-medium">#</th>
                                            <th class="px-4 py-3 text-left font-medium">{{ __('Owner Name') }}</th>
                                            <th class="px-4 py-3 text-left font-medium">{{ __('Requested Date')}}</th>
                                            <th class="px-4 py-3 text-left font-medium">{{ __('Status') }}</th>
                                            <th class="px-4 py-3 text-left font-medium">{{ __('Requested Amount') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y">
                                        @forelse($transactionsOrder as $key => $transaction)
                                            <tr>
                                                <td class="px-4 py-3"> {{( ++ $key)}} </td>
                                                <td class="px-4 py-3">{{ \Auth::user()->name }}</td>
                                                <td class="px-4 py-3">{{ $transaction->date }}</td>
                                                <td class="px-4 py-3">
                                                    @if ($transaction->status == 0)
                                                        <x-badge variant="destructive">
                                                            {{ __(\App\Models\ReferralTransactionOrder::$status[$transaction->status]) }}
                                                        </x-badge>
                                                    @elseif($transaction->status == 1)
                                                        <x-badge variant="secondary">
                                                            {{ __(\App\Models\ReferralTransactionOrder::$status[$transaction->status]) }}
                                                        </x-badge>
                                                    @elseif($transaction->status == 2)
                                                        <x-badge>
                                                            {{ __(\App\Models\ReferralTransactionOrder::$status[$transaction->status]) }}
                                                        </x-badge>
                                                    @endif
                                                </td>
                                                <td class="px-4 py-3">{{ $currency . $transaction->req_amount }}</td>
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
                </div>
            </div>
        </div>
    </div>
</main>

@endsection
