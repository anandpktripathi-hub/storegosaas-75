@extends('layouts-1.admin')

@php
    $pageTitle = $emailTemplate->name;
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Email Template'), 'url' => 'email_templates', 'active' => false],
        ['title' => $emailTemplate->name, 'active' => true]
    ];

    $user = \Auth::user();
@endphp

@section('page-buttons')
    <x-tooltip.index>
        <x-tooltip.trigger>
            <a href="{{ route('email_templates.index') }}">
                <x-button.index size="sm">
                    <x-icons name="arrow-back-up" class="w-4 h-4" />
                </x-button.index>
            </a>
        </x-tooltip.trigger>
        <x-tooltip.content>
            {{ __('Return') }}
        </x-tooltip.content>
    </x-tooltip.index>
@endsection

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="col-span-1 bg-white rounded-lg border p-6">
            <div class="mb-4">
                <h3 class="text-lg font-semibold">{{ __('Global Settings') }}</h3>
            </div>
            <x-form.index action="{{ route('email_templates.update', $emailTemplate->id) }}" method="PUT" enctype="multipart/form-data" class="needs-validation" novalidate>
                <div class="grid grid-cols-1 gap-6">
                    <div class="space-y-4">
                        <div>
                            <x-label for="subject" class="block text-sm font-medium mb-1.5">{{ __('Subject') }} <x-required></x-required></x-label>
                            <x-input.input type="text" name="subject" id="subject" value="{{ isset($emailTemplate) ? $emailTemplate->name : '' }}" placeholder="{{ __('Enter Subject') }}" class="w-full" required disabled />
                        </div>
    
                        <div>
                            <x-label for="from" class="block text-sm font-medium mb-1.5">{{ __('From') }} <x-required></x-required></x-label>
                            <x-input.input type="text" name="from" id="from" value="{{ isset($emailTemplate) ? $emailTemplate->from : '' }}" placeholder="{{ __('Enter From') }}" class="w-full" required />
                        </div>
                    </div>
                
                    <div class="flex justify-end">
                        <x-button.index type="submit" class="px-6">
                            {{ __('Save Settings') }}
                        </x-button.index>
                    </div>
                </div>
            </x-form.index>
        </div>
        <div class="col-span-1 md:col-span-2 bg-white rounded-lg border p-6">
            <div class="mb-4">
                <h3 class="text-lg font-semibold">{{ __('Variables') }}</h3>
                <p class="text-sm text-gray-500">{{ __('Use these variables in your email templates') }}</p>
            </div>
            <div class="max-h-48 overflow-y-auto p-4 bg-gray-100 rounded-md border">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    @if($emailTemplate->name != "Owner And Store Created")
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{app_name}</span>
                            <span class="text-sm text-gray-500">{{ __('App Name') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{order_name}</span>
                            <span class="text-sm text-gray-500">{{ __('Order Name') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{order_status}</span>
                            <span class="text-sm text-gray-500">{{ __('Order Status') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{order_url}</span>
                            <span class="text-sm text-gray-500">{{ __('Order URL') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{order_id}</span>
                            <span class="text-sm text-gray-500">{{ __('Order Id') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{order_date}</span>
                            <span class="text-sm text-gray-500">{{ __('Order Date') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{owner_name}</span>
                            <span class="text-sm text-gray-500">{{ __('Owner Name') }}</span>
                        </div>
                    @else
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{app_name}</span>
                            <span class="text-sm text-gray-500">{{ __('App Name') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{app_url}</span>
                            <span class="text-sm text-gray-500">{{ __('App URL') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{owner_name}</span>
                            <span class="text-sm text-gray-500">{{ __('Owner Name') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{owner_email}</span>
                            <span class="text-sm text-gray-500">{{ __('Owner Email') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{owner_password}</span>
                            <span class="text-sm text-gray-500">{{ __('Owner Password') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-sm bg-gray-200 px-1.5 py-0.5 rounded">{store_url}</span>
                            <span class="text-sm text-gray-500">{{ __('Store URL') }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg border p-6">
        <div class="mb-4">
            <h3 class="text-lg font-semibold">{{ __('Email Template Content') }}</h3>
            <p class="text-sm text-gray-500">{{ __('Manage email templates in different languages') }}</p>
        </div>
        
        <div x-data="{ 
        activeTab: '{{ $tempLang ?? $user->lang }}',
        init() {
            this.$watch('activeTab', val => console.log('Language switched to:', val));
        } }">
            <div class="mb-6 flex flex-wrap items-center gap-4">
                <x-label for="language-select" class="text-sm font-medium">{{ __('Select Language') }}:</x-label>
                <select id="language-select" class="rounded-md border px-3 py-2 text-sm" x-model="activeTab">
                    @foreach($languages as $key => $lang)
                        <option value="{{ $key }}">{{ Str::ucfirst($lang) }}</option>
                    @endforeach
                </select>
            </div>
            
            @foreach($currEmailTempData as $code => $emailTemp)
                <div x-show="activeTab === '{{ $emailTemp->lang }}'" class="mt-6" x-cloak>
                    <x-form.index action="{{ route('updateEmail.settings', $emailTemplate->id) }}" method="PUT" enctype="multipart/form-data" class="needs-validation" novalidate>
                        @csrf
                        <input type="hidden" name="lang" value="{{ $emailTemp->lang }}">
                        
                        <div class="space-y-4">
                            <div>
                                <x-label for="subject" class="block text-sm font-medium mb-1">{{ __('Subject') }} <x-required></x-required></x-label>
                                <x-input.input type="text" name="subject" id="subject" value="{{ $emailTemp->subject ?? '' }}" placeholder="{{ __('Enter Subject') }}" class="w-full" required />
                            </div>
                            
                            <div>
                                <x-summernote name="content" id="content_{{ $code }}" label="{{ __('Email Message') }}" :value="$emailTemp->content ?? ''" placeholder="{{ __('Enter Email Message') }}" required />
                            </div>
                            
                            <div class="flex justify-end items-center pt-4">
                                <x-button.index type="submit" class="px-6">
                                    {{ __('Save Template') }}
                                </x-button.index>
                            </div>
                        </div>
                    </x-form.index>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
