@extends('layouts-1.admin')

@php
    $pageTitle = __('Landing Page');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Landing Page'), 'active' => true]
    ];

    $lang = \App\Models\Utility::getValByName('default_language');
    $logo=\App\Models\Utility::get_file('uploads/logo');
    $logo_light = \App\Models\Utility::getValByName('logo_light');
    $logo_dark = \App\Models\Utility::getValByName('logo_dark');
    $company_favicon = \App\Models\Utility::getValByName('company_favicon');
    $setting = \App\Models\Utility::colorset();
    $color = (!empty($setting['color'])) ? $setting['color'] : '#16a34a';
    $SITE_RTL= isset($setting['SITE_RTL'])?$setting['SITE_RTL']:'off';
    $meta_image = \App\Models\Utility::get_file('uploads/meta/');
@endphp

@section('content')
    <div class="flex flex-col lg:flex-row gap-6">

        @include('landingpage::layouts.tab')

        <div class="flex-1">
            <x-form.index action="{{ route('pricing_plan.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                <x-card>
                    <x-card.header>
                        <div class="flex flex-col flex-row justify-between items-center w-full">
                            <x-card.title>{{ __('Plan Section') }}</x-card.title>
            
                            <div class="flex justify-center {{ isset($site_settings['SITE_RTL']) && $site_settings['SITE_RTL'] == 'on' ? 'text-start' : 'text-end' }}">
                                <x-switch name="plan_status" id="plan_status" :checked="$settings['plan_status'] == 'on'" />
                            </div>
                        </div>
                    </x-card.header>
            
                    <x-card.content>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-label for="plan_title" class="mb-1.5">{{ __('Title') }}</x-label>
                                <x-input.input type="text" name="plan_title" id="plan_title" :value="$settings['plan_title'] ?? ''" placeholder="{{ __('Enter Title') }}" />
                            </div>
            
                            <div>
                                <x-label for="plan_heading" class="mb-1.5">{{ __('Heading') }}</x-label>
                                <x-input.input type="text" name="plan_heading" id="plan_heading" :value="$settings['plan_heading'] ?? ''" placeholder="{{ __('Enter Heading') }}" />
                            </div>
                        </div>
            
                        <div class="mt-6">
                            <x-label for="plan_description" class="mb-1.5">{{ __('Description') }}</x-label>
                            <x-input.input type="text" name="plan_description" id="plan_description" :value="$settings['plan_description'] ?? ''" placeholder="{{ __('Enter Description') }}" />
                        </div>
            
                        <div class="mt-8 flex justify-end">
                            <x-button.index type="submit" class="px-6">
                                {{ __('Save Changes') }}
                            </x-button.index>
                        </div>
                    </x-card.content>
            
                </x-card>
            </x-form.index>
        </div>
    </div>
@endsection

