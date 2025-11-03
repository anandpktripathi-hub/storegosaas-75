@extends('layouts-1.admin')

@php
    $pageTitle = __('Landing Page');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Landing Page'), 'active' => true]
    ];

    $logo=\App\Models\Utility::get_file('uploads/logo');
    $settings = \Modules\LandingPage\Entities\LandingPageSetting::settings();
    $site_settings = Utility::settings();
@endphp

@section('content')
    <div class="flex flex-col lg:flex-row gap-6">

        @include('landingpage::layouts.tab')

        <div class="flex-1">
            <x-form.index action="{{ route('landingpage.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                <x-card>
                    <x-card.header>
                        <div class="flex justify-between items-center w-full">
                            <x-card.title>{{ __('Top Bar') }}</x-card.title>

                            <div class="flex justify-center {{ isset($site_settings['SITE_RTL']) && $site_settings['SITE_RTL'] == 'on' ? 'text-start' : 'text-end' }}">
                                <x-switch name="topbar_status" id="topbar_status" :checked="isset($settings) && $settings['topbar_status'] == 'on' ? true : false" />
                            </div>
                        </div>
                    </x-card.header>
                
                    <x-card.content>

                        <x-summernote name="topbar_notification_msg" label="{{ __('Message') }}" :value="(isset($settings) ? $settings['topbar_notification_msg'] : '')" required />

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


