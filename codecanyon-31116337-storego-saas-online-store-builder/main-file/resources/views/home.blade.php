@php

$logo=\App\Models\Utility::get_file('uploads/logo/');
$profile=\App\Models\Utility::get_file('uploads/profile/');
$logo1=\App\Models\Utility::get_file('uploads/is_cover_image/');
$setting = App\Models\Utility::settings();
$company_logo = \App\Models\Utility::getValByName('company_logo');
@endphp

@extends('layouts-1.admin')

@php
    $pageTitle = __('Dashboard');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Dashboard'), 'active' => true]
    ];
@endphp

@push('script-page')
    <script>
        var timezone = '{{ !empty($setting['timezone']) ? $setting['timezone'] : 'Asia/Kolkata' }}';

        let today = new Date(new Date().toLocaleString("en-US", {
            timeZone: timezone
        }));
        var curHr = today.getHours()
        var target = document.getElementById("greetings");

        if (curHr < 12) {
            target.innerHTML = "Good Morning,";
        } else if (curHr < 17) {
            target.innerHTML = "Good Afternoon,";
        } else {
            target.innerHTML = "Good Evening,";
        }

    </script>
    <script>
        $(document).on('click', '#code-generate', function() {
            var length = 10;
            var result = '';
            var characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
            var charactersLength = characters.length;
            for (var i = 0; i < length; i++) {
                result += characters.charAt(Math.floor(Math.random() * charactersLength));
            }
            $('#auto-code').val(result);
        });
    </script>
@endpush
@section('content')
@if (\Auth::user()->type == 'super admin')

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 flex items-center space-x-4">
            <div class="bg-violet-100 dark:bg-violet-900/30 p-3 rounded-lg">
                <x-icons name="user" class="h-8 w-8 text-violet-600 dark:text-violet-400" />
            </div>
            <div>
                <h3 class="text-lg font-medium text-gray-900 dark:text-white">{{ __('Total Store') }}</h3>
                <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $user->total_user }}</p>
            </div>
        </div>
        
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 flex items-center space-x-4">
            <div class="bg-emerald-100 dark:bg-emerald-900/30 p-3 rounded-lg">
                <x-icons name="shopping-cart" class="h-8 w-8 text-emerald-600 dark:text-emerald-400" />
            </div>
            <div>
                <h3 class="text-lg font-medium text-gray-900 dark:text-white">{{ __('Total Orders') }}</h3>
                <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $user->total_orders }}</p>
            </div>
        </div>
        
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 flex items-center space-x-4">
            <div class="bg-rose-100 dark:bg-rose-900/30 p-3 rounded-lg">
                <x-icons name="trophy" class="h-8 w-8 text-rose-600 dark:text-rose-400" />
            </div>
            <div>
                <h3 class="text-lg font-medium text-gray-900 dark:text-white">{{ __('Total Plans') }}</h3>
                <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $user['total_plan'] }}</p>
            </div>
        </div>
    </div>
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-2">
        <div class="col-span-2">
            <div class="rounded-lg border bg-card text-card-foreground shadow-sm">
                <div class="p-6">
                    <h3 class="text-lg font-medium">{{ __('Recent Orders') }}</h3>
                    <div class="mt-4">
                        <div class="bg-gray-50 dark:bg-gray-700/30 rounded-lg p-4 overflow-hidden">
                            <div id="plan_order" class="w-full"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@else

    <!-- Compact Greeting & Stats Section -->
    <div class="mb-6">
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-4">
            <!-- Greeting Card -->
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-800/80 dark:to-gray-700/80 rounded-xl border border-blue-100/50 dark:border-gray-700/50 p-5 relative shadow-sm">
                
                <div class="flex items-start justify-between relative">
                    <div class="flex-1">
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2 flex items-center">
                            <span id="greetings" class="mr-1">{{ __('Good Day') }}</span>
                            <span class="text-primary">{{ Auth::user()->name }}!</span>
                        </h1>
                        <p class="text-gray-600 dark:text-gray-300 mb-4 max-w-2xl">
                            {{ __('Have a nice day! Did you know that you can quickly add your favorite product or category to the store?') }}
                        </p>
                        <div class="flex flex-wrap gap-3">
                            <x-dropdown-menu>
                                <x-dropdown-menu.trigger>
                                    <x-button size="sm" class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-600/90 dark:hover:bg-blue-700/90">
                                        <x-icons name="plus" class="h-4 w-4 mr-1.5" />
                                        {{ __('Quick Add') }}
                                    </x-button>
                                </x-dropdown-menu.trigger>
                                <x-dropdown-menu.content>
                                    @can('Create Products')
                                        <a href="{{ route('product.create') }}">
                                            <x-dropdown-menu.item>
                                                {{ __('Add new product') }}
                                            </x-dropdown-menu.item>
                                        </a>
                                    @endcan
                                    @can('Create Product Tax')
                                        <x-dialog>
                                            <x-dialog.trigger>
                                                <x-dropdown-menu.item>
                                                    {{ __('Add new product tax') }}
                                                </x-dropdown-menu.item>
                                            </x-dialog.trigger>
                                            @component('producttax.create')
                                            @endcomponent
                                        </x-dialog>
                                    @endcan
                                    @can('Create Product category')
                                        <x-dialog>
                                            <x-dialog.trigger>
                                                <x-dropdown-menu.item>
                                                    {{ __('Add new product category') }}
                                                </x-dropdown-menu.item>
                                            </x-dialog.trigger>
                                            @component('product_category.create', ['product_category_image' => $product_category_image, 'plan' => $plan, 'templateName' => $categoryTemplateName, 'currantLang' => $currantLang])
                                            @endcomponent
                                        </x-dialog>
                                    @endcan
                                    @can('Create Product Coupan')
                                        <x-dialog>
                                            <x-dialog.trigger>
                                                <x-dropdown-menu.item>
                                                    {{ __('Add new product coupon') }}
                                                </x-dropdown-menu.item>
                                            </x-dialog.trigger>
                                            @component('product-coupon.create', ['plan' => $plan, 'templateName' => $coupanTemplateName, 'currantLang' => $currantLang])
                                            @endcomponent
                                        </x-dialog>
                                    @endcan
                                </x-dropdown-menu.content>
                            </x-dropdown-menu>
                            
                            <div class="relative">
                                <x-button variant="outline" size="sm" id="socialShareButton" class="">
                                    <x-icons name="share-2" class="h-4 w-4 mr-1.5" />
                                    {{ __('Share Store') }}
                                </x-button>
                            </div>
                            <div id="sharingButtonsContainer" class="absolute top-full left-0 mt-2 z-30 min-w-max" style="display: none;">
                                <div class="Demo1 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-lg p-4"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Stats Grid -->
            <div class="col-span-1 xl:col-span-2 grid grid-cols-2 md:grid-cols-4 gap-4">
                <!-- QR Code Card -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-4 h-full flex flex-col justify-center">
                    <div class="flex flex-col items-center">
                        <div class="w-28 h-28 p-2 bg-white dark:bg-gray-700 rounded-lg shadow-sm mb-3">
                            {!! QrCode::generate($store_id['store_url']) !!}
                        </div>
                        <div class="w-full">
                            <button class="w-full flex items-center justify-between p-2 border bg-background shadow-xs hover:bg-accent hover:text-accent-foreground dark:bg-input/30 dark:border-input dark:hover:bg-input/50 inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 [&_svg]:pointer-events-none [&_svg:not([class*=\'size-\'])]:size-4 shrink-0 [&_svg]:shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive cp_link" data-link="{{ $store_id['store_url'] }}" data-bs-toggle="tooltip" title="{{ __('Click to copy Store link') }}">
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300 truncate max-w-[140px]">{{ __('Store Link') }}</span>
                                <x-icons name="copy" class="h-4 w-4" />
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Products Card -->
                <div class="bg-gradient-to-br from-rose-50 via-pink-50 to-rose-100 dark:from-rose-900/30 dark:via-pink-900/20 dark:to-rose-800/20 rounded-lg shadow-sm border border-rose-100/50 dark:border-rose-800/30 p-4 relative overflow-hidden h-full">
                    <div class="relative z-10 h-full flex flex-col justify-between">
                        <!-- Top: Icon and Title -->
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-rose-100 dark:bg-rose-900/30 rounded-lg flex items-center justify-center">
                                <x-icons name="package" class="h-5 w-5 text-rose-600 dark:text-rose-400" />
                            </div>
                            <h3 class="text-base font-semibold text-gray-900 dark:text-white">
                                <a href="{{ route('product.index') }}">{{ __('Total Products') }}</a>
                            </h3>
                        </div>
                        
                        <!-- Middle: SVG -->
                        <div class="absolute inset-0 flex justify-center items-center pointer-events-none">
                            <svg width="165" height="45" viewBox="0 0 165 45" fill="none" xmlns="http://www.w3.org/2000/svg" class="h-24 w-auto transform scale-100">
                                <path d="M35.9138 6.63813C16.1729 6.7191 0 28.3567 0 28.3567V45H165V16.1529C165 16.1529 156.301 1.60222 143.655 1.26019C132.177 0.949749 132.069 11.8732 120.616 12.4297C107.214 13.081 106.242 -0.579603 92.8337 0.019128C75.4144 0.796974 88.5697 21.7871 71.4887 24.013C54.0891 26.2804 53.7049 6.56516 35.9138 6.63813Z" fill="url(#paint0_linear_2_52)" fill-opacity="0.3"></path>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M100.04 2.8398C98.0386 1.76323 95.7571 1.12153 92.7802 1.25332C90.8119 1.34045 89.3351 1.70574 88.1892 2.25881C87.0335 2.81663 86.1523 3.59567 85.465 4.56586C84.0719 6.53241 83.5655 9.14032 83.0551 11.9195C83.0435 11.9828 83.0319 12.0462 83.0202 12.1097C82.5303 14.7806 82.0156 17.5867 80.57 19.8673C79.0653 22.2412 76.4944 24.1318 71.8382 24.7334C67.1691 25.3366 63.5984 24.462 60.6706 22.8553C57.8092 21.285 55.5268 18.9962 53.324 16.7437C53.2287 16.6463 53.1336 16.5489 53.0385 16.4516C50.8987 14.2616 48.8005 12.1142 46.2367 10.4836C43.5933 8.80235 40.5283 7.71912 36.4975 7.73551C31.9321 7.75407 27.4926 9.0098 23.3509 10.9612C19.214 12.9102 15.4534 15.5166 12.2684 18.1449C9.08742 20.7698 6.5052 23.3959 4.71719 25.3677C3.82382 26.3529 3.13026 27.1731 2.66085 27.7459C2.42618 28.0323 2.24762 28.2567 2.12822 28.4089C2.06852 28.485 2.02362 28.543 1.99389 28.5817L1.96074 28.625L1.95279 28.6355L1.95063 28.6384C1.71648 28.9489 1.11069 29.0858 0.597554 28.9441C0.0844186 28.8024 -0.141742 28.4357 0.0924105 28.1251L1.02152 28.3817C0.0924104 28.1251 0.0921933 28.1254 0.0924105 28.1251L0.0960972 28.1203L0.105612 28.1077L0.141983 28.0602C0.17389 28.0187 0.221058 27.9578 0.283107 27.8787C0.407199 27.7205 0.590843 27.4897 0.831002 27.1967C1.31126 26.6106 2.01788 25.7751 2.92658 24.773C4.74271 22.7701 7.37218 20.095 10.6214 17.4138C13.8666 14.7358 17.7548 12.0311 22.0962 9.98567C26.4327 7.94253 31.3009 6.5204 36.4837 6.49933C41.2383 6.48 44.8099 7.78284 47.7164 9.63141C50.4458 11.3674 52.6527 13.627 54.7528 15.7774C54.8627 15.8899 54.9723 16.0022 55.0817 16.114C57.3181 18.4008 59.4508 20.5171 62.0426 21.9395C64.5681 23.3254 67.4889 24.0312 71.4118 23.5244C75.1904 23.0362 77.3216 21.5407 78.6629 19.4245C80.0132 17.2943 80.5035 14.6237 81.0073 11.8796L81.0251 11.7829C81.5257 9.05669 82.0512 6.24783 83.5877 4.07874C84.3652 2.98112 85.4233 2.01264 86.9157 1.2923C88.4181 0.567189 90.2986 0.123664 92.6312 0.020405C96.2754 -0.140915 99.0798 0.669418 101.397 1.91584C103.649 3.12738 105.482 4.77507 107.224 6.34073L107.274 6.38644C109.067 7.99774 110.77 9.51997 112.812 10.6128C114.81 11.6823 117.088 12.3151 120.063 12.1717C125.092 11.9295 127.686 9.47471 130.595 6.72161L130.651 6.66855C133.446 4.02401 136.604 1.06451 142.943 1.23446C146.388 1.32683 149.482 2.37547 152.14 3.81025C154.803 5.24712 157.107 7.11322 158.989 8.94135C160.874 10.7733 162.359 12.5905 163.372 13.9476C163.879 14.6269 164.269 15.1927 164.532 15.5898C164.664 15.7884 164.765 15.9449 164.833 16.0524C164.867 16.1062 164.893 16.1477 164.91 16.1761L164.93 16.2089L164.936 16.2176L164.937 16.2201C164.937 16.2204 164.938 16.2213 163.978 16.4332L164.938 16.2213C165.131 16.542 164.858 16.8968 164.329 17.0139C163.799 17.1309 163.212 16.9658 163.019 16.6451M163.019 16.6451L163.014 16.6369L162.997 16.6085C162.981 16.5831 162.957 16.5445 162.925 16.4939C162.861 16.3926 162.765 16.2427 162.637 16.0511C162.383 15.6677 162.004 15.1179 161.51 14.4564C160.522 13.1318 159.078 11.3665 157.255 9.59499C155.428 7.81967 153.242 6.06137 150.781 4.73287C148.316 3.40227 145.653 2.54453 142.853 2.46946C137.855 2.33547 135.292 4.57148 132.372 7.33466C132.285 7.41722 132.197 7.50028 132.109 7.58372C129.391 10.1616 126.279 13.1124 120.225 13.4041C116.582 13.5796 113.777 12.7796 111.459 11.5389C109.199 10.3293 107.361 8.67733 105.613 7.10679L105.58 7.0769C103.787 5.46541 102.084 3.93947 100.04 2.8398" fill="#FF4F79"></path>
                                <defs>
                                <linearGradient id="paint0_linear_2_52" x1="83" y1="-1.21666e-06" x2="86" y2="34.5" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#FF4F79" stop-opacity="0.16"></stop>
                                <stop offset="1" stop-color="#FFEBF0"></stop>
                                </linearGradient>
                                </defs>
                            </svg>
                        </div>
                        
                        <!-- Bottom: Value -->
                        <div class="flex items-center justify-between mt-auto">
                            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $newproduct }}</p>
                            <a href="{{ route('product.index') }}" class="opacity-60 dark:opacity-40 text-rose-600 hover:text-rose-700 dark:text-rose-400">
                                <svg class="h-12 w-12 text-rose-400/70 dark:text-rose-600/30" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M20.756 5.345A1.003 1.003 0 0020 5H6.5v-.691l2.642-.999a.5.5 0 00-.17-.97L3 3.995V12h1V4.897l1.5-.563v4.170l2.25-.846V4.61c0-.22.181-.4.401-.4h.094a.4.4 0 01.4.4v2.664l2.25-.846V4.902c0-.22.181-.4.401-.4h.094a.4.4 0 01.4.4v1.679l2.25-.846V4.122c0-.22.181-.4.401-.4h.094a.4.4 0 01.4.4v1.089l1.5-.563v1.032a1 1 0 01-.756.97L12 7.982v.522a.5.5 0 01-.5.5h-1a.5.5 0 01-.5-.5v-.522l-5-1.887v9.887a1 1 0 00.756.97l8.5 3.206c.158.059.328.059.486 0l8.5-3.206a1 1 0 00.756-.97V6.315a1 1 0 00-.742-.97z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Sales Card -->
                <div class="bg-gradient-to-br from-emerald-50 via-green-50 to-emerald-100 dark:from-emerald-900/30 dark:via-green-900/20 dark:to-emerald-800/20 rounded-lg shadow-sm border border-emerald-100/50 dark:border-emerald-800/30 p-4 relative overflow-hidden h-full">
                    <div class="relative z-10 h-full flex flex-col justify-between">
                        <!-- Top: Icon and Title -->
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-emerald-100 dark:bg-emerald-900/30 rounded-lg flex items-center justify-center">
                                <x-icons name="dollar-sign" class="h-5 w-5 text-emerald-600 dark:text-emerald-400" />
                            </div>
                            <h3 class="text-base font-semibold text-gray-900 dark:text-white">
                                <a href="{{ route('orders.index') }}">{{ __('Total Sales') }}</a>
                            </h3>
                        </div>
                        
                        <!-- Middle: SVG -->
                        <div class="absolute inset-0 flex justify-center items-center pointer-events-none">
                            <svg width="165" height="45" viewBox="0 0 165 45" fill="none" xmlns="http://www.w3.org/2000/svg" class="h-24 w-auto transform scale-100">
                                <path d="M35.9138 6.63813C16.1729 6.7191 0 28.3567 0 28.3567V45H165V16.1529C165 16.1529 156.301 1.60222 143.655 1.26019C132.177 0.949749 132.069 11.8732 120.616 12.4297C107.214 13.081 106.242 -0.579603 92.8337 0.019128C75.4144 0.796974 88.5697 21.7871 71.4887 24.013C54.0891 26.2804 53.7049 6.56516 35.9138 6.63813Z" fill="url(#paint0_linear_sales)" fill-opacity="0.3"></path>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M100.04 2.8398C98.0386 1.76323 95.7571 1.12153 92.7802 1.25332C90.8119 1.34045 89.3351 1.70574 88.1892 2.25881C87.0335 2.81663 86.1523 3.59567 85.465 4.56586C84.0719 6.53241 83.5655 9.14032 83.0551 11.9195C83.0435 11.9828 83.0319 12.0462 83.0202 12.1097C82.5303 14.7806 82.0156 17.5867 80.57 19.8673C79.0653 22.2412 76.4944 24.1318 71.8382 24.7334C67.1691 25.3366 63.5984 24.462 60.6706 22.8553C57.8092 21.285 55.5268 18.9962 53.324 16.7437C53.2287 16.6463 53.1336 16.5489 53.0385 16.4516C50.8987 14.2616 48.8005 12.1142 46.2367 10.4836C43.5933 8.80235 40.5283 7.71912 36.4975 7.73551C31.9321 7.75407 27.4926 9.0098 23.3509 10.9612C19.214 12.9102 15.4534 15.5166 12.2684 18.1449C9.08742 20.7698 6.5052 23.3959 4.71719 25.3677C3.82382 26.3529 3.13026 27.1731 2.66085 27.7459C2.42618 28.0323 2.24762 28.2567 2.12822 28.4089C2.06852 28.485 2.02362 28.543 1.99389 28.5817L1.96074 28.625L1.95279 28.6355L1.95063 28.6384C1.71648 28.9489 1.11069 29.0858 0.597554 28.9441C0.0844186 28.8024 -0.141742 28.4357 0.0924105 28.1251L1.02152 28.3817C0.0924104 28.1251 0.0921933 28.1254 0.0924105 28.1251L0.0960972 28.1203L0.105612 28.1077L0.141983 28.0602C0.17389 28.0187 0.221058 27.9578 0.283107 27.8787C0.407199 27.7205 0.590843 27.4897 0.831002 27.1967C1.31126 26.6106 2.01788 25.7751 2.92658 24.773C4.74271 22.7701 7.37218 20.095 10.6214 17.4138C13.8666 14.7358 17.7548 12.0311 22.0962 9.98567C26.4327 7.94253 31.3009 6.5204 36.4837 6.49933C41.2383 6.48 44.8099 7.78284 47.7164 9.63141C50.4458 11.3674 52.6527 13.627 54.7528 15.7774C54.8627 15.8899 54.9723 16.0022 55.0817 16.114C57.3181 18.4008 59.4508 20.5171 62.0426 21.9395C64.5681 23.3254 67.4889 24.0312 71.4118 23.5244C75.1904 23.0362 77.3216 21.5407 78.6629 19.4245C80.0132 17.2943 80.5035 14.6237 81.0073 11.8796L81.0251 11.7829C81.5257 9.05669 82.0512 6.24783 83.5877 4.07874C84.3652 2.98112 85.4233 2.01264 86.9157 1.2923C88.4181 0.567189 90.2986 0.123664 92.6312 0.020405C96.2754 -0.140915 99.0798 0.669418 101.397 1.91584C103.649 3.12738 105.482 4.77507 107.224 6.34073L107.274 6.38644C109.067 7.99774 110.77 9.51997 112.812 10.6128C114.81 11.6823 117.088 12.3151 120.063 12.1717C125.092 11.9295 127.686 9.47471 130.595 6.72161L130.651 6.66855C133.446 4.02401 136.604 1.06451 142.943 1.23446C146.388 1.32683 149.482 2.37547 152.14 3.81025C154.803 5.24712 157.107 7.11322 158.989 8.94135C160.874 10.7733 162.359 12.5905 163.372 13.9476C163.879 14.6269 164.269 15.1927 164.532 15.5898C164.664 15.7884 164.765 15.9449 164.833 16.0524C164.867 16.1062 164.893 16.1477 164.91 16.1761L164.93 16.2089L164.936 16.2176L164.937 16.2201C164.937 16.2204 164.938 16.2213 163.978 16.4332L164.938 16.2213C165.131 16.542 164.858 16.8968 164.329 17.0139C163.799 17.1309 163.212 16.9658 163.019 16.6451M163.019 16.6451L163.014 16.6369L162.997 16.6085C162.981 16.5831 162.957 16.5445 162.925 16.4939C162.861 16.3926 162.765 16.2427 162.637 16.0511C162.383 15.6677 162.004 15.1179 161.51 14.4564C160.522 13.1318 159.078 11.3665 157.255 9.59499C155.428 7.81967 153.242 6.06137 150.781 4.73287C148.316 3.40227 145.653 2.54453 142.853 2.46946C137.855 2.33547 135.292 4.57148 132.372 7.33466C132.285 7.41722 132.197 7.50028 132.109 7.58372C129.391 10.1616 126.279 13.1124 120.225 13.4041C116.582 13.5796 113.777 12.7796 111.459 11.5389C109.199 10.3293 107.361 8.67733 105.613 7.10679L105.58 7.0769C103.787 5.46541 102.084 3.93947 100.04 2.8398" fill="#10B981"></path>
                                <defs>
                                <linearGradient id="paint0_linear_sales" x1="83" y1="-1.21666e-06" x2="86" y2="34.5" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#10B981" stop-opacity="0.16"></stop>
                                <stop offset="1" stop-color="#ECFDF5"></stop>
                                </linearGradient>
                                </defs>
                            </svg>
                        </div>
                        
                        <!-- Bottom: Value -->
                        <div class="flex items-center justify-between mt-auto">
                            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ \App\Models\Utility::priceFormat($totle_sale) }}</p>
                            <a href="{{ route('orders.index') }}" class="opacity-60 dark:opacity-40 text-emerald-600 hover:text-emerald-700 dark:text-emerald-400">
                                <svg class="h-10 w-10 text-emerald-400/70 dark:text-emerald-600/30" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M8.9423 1.625C7.56473 1.625 6.44798 2.71631 6.44798 4.0625V5.6875H5.46568C4.17971 5.6875 3.10452 6.64289 2.9826 7.8939L1.63646 21.7064C1.49699 23.1374 2.64854 24.375 4.11954 24.375H8.39345C7.52666 23.6254 7.07105 22.4477 7.34737 21.2325L9.19498 13.1075C9.53315 11.6205 10.8828 10.5625 12.4416 10.5625H16.4253C16.5613 10.5625 16.6954 10.5705 16.8272 10.586L16.5648 7.8939C16.4429 6.64289 15.3677 5.6875 14.0818 5.6875H13.0995V4.0625C13.0995 2.71631 11.9828 1.625 10.6052 1.625H8.9423ZM11.4366 5.6875V4.0625C11.4366 3.61377 11.0644 3.25 10.6052 3.25H8.9423C8.48307 3.25 8.11086 3.61377 8.11086 4.0625V5.6875H11.4366Z" fill="#0CAF60"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M13.0995 13.8125C13.0995 12.4663 14.2162 11.375 15.5938 11.375H17.2567C18.6343 11.375 19.751 12.4663 19.751 13.8125V14.625H20.8821C22.0711 14.625 23.0948 15.4451 23.328 16.5845L24.3257 21.4594C24.6344 22.9678 23.4539 24.375 21.8798 24.375H10.9707C9.39665 24.375 8.21617 22.9677 8.52484 21.4595L9.52259 16.5845C9.75577 15.4451 10.7794 14.625 11.9685 14.625H13.0995V13.8125ZM18.0881 13.8125V14.625H14.7624V13.8125C14.7624 13.3638 15.1346 13 15.5938 13H17.2567C17.7159 13 18.0881 13.3638 18.0881 13.8125Z" fill="#0CAF60"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Orders Card -->
                <div class="bg-gradient-to-br from-amber-50 via-yellow-50 to-amber-100 dark:from-amber-900/30 dark:via-yellow-900/20 dark:to-amber-800/20 rounded-lg shadow-sm border border-amber-100/50 dark:border-amber-800/30 p-4 relative overflow-hidden h-full">
                    <div class="relative z-10 h-full flex flex-col justify-between">
                        <!-- Top: Icon and Title -->
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-amber-100 dark:bg-amber-900/30 rounded-lg flex items-center justify-center">
                                <x-icons name="shopping-cart" class="h-5 w-5 text-amber-600 dark:text-amber-400" />
                            </div>
                            <h3 class="text-base font-semibold text-gray-900 dark:text-white">
                                <a href="{{ route('orders.index') }}">{{ __('Total Orders') }}</a>
                            </h3>
                        </div>
                        
                        <!-- Middle: SVG -->
                        <div class="absolute inset-0 flex justify-center items-center pointer-events-none">
                            <svg width="165" height="45" viewBox="0 0 165 45" fill="none" xmlns="http://www.w3.org/2000/svg" class="h-24 w-auto transform scale-100">
                                <path d="M35.9138 6.63813C16.1729 6.7191 0 28.3567 0 28.3567V45H165V16.1529C165 16.1529 156.301 1.60222 143.655 1.26019C132.177 0.949749 132.069 11.8732 120.616 12.4297C107.214 13.081 106.242 -0.579603 92.8337 0.019128C75.4144 0.796974 88.5697 21.7871 71.4887 24.013C54.0891 26.2804 53.7049 6.56516 35.9138 6.63813Z" fill="url(#paint0_linear_orders)" fill-opacity="0.3"></path>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M100.04 2.8398C98.0386 1.76323 95.7571 1.12153 92.7802 1.25332C90.8119 1.34045 89.3351 1.70574 88.1892 2.25881C87.0335 2.81663 86.1523 3.59567 85.465 4.56586C84.0719 6.53241 83.5655 9.14032 83.0551 11.9195C83.0435 11.9828 83.0319 12.0462 83.0202 12.1097C82.5303 14.7806 82.0156 17.5867 80.57 19.8673C79.0653 22.2412 76.4944 24.1318 71.8382 24.7334C67.1691 25.3366 63.5984 24.462 60.6706 22.8553C57.8092 21.285 55.5268 18.9962 53.324 16.7437C53.2287 16.6463 53.1336 16.5489 53.0385 16.4516C50.8987 14.2616 48.8005 12.1142 46.2367 10.4836C43.5933 8.80235 40.5283 7.71912 36.4975 7.73551C31.9321 7.75407 27.4926 9.0098 23.3509 10.9612C19.214 12.9102 15.4534 15.5166 12.2684 18.1449C9.08742 20.7698 6.5052 23.3959 4.71719 25.3677C3.82382 26.3529 3.13026 27.1731 2.66085 27.7459C2.42618 28.0323 2.24762 28.2567 2.12822 28.4089C2.06852 28.485 2.02362 28.543 1.99389 28.5817L1.96074 28.625L1.95279 28.6355L1.95063 28.6384C1.71648 28.9489 1.11069 29.0858 0.597554 28.9441C0.0844186 28.8024 -0.141742 28.4357 0.0924105 28.1251L1.02152 28.3817C0.0924104 28.1251 0.0921933 28.1254 0.0924105 28.1251L0.0960972 28.1203L0.105612 28.1077L0.141983 28.0602C0.17389 28.0187 0.221058 27.9578 0.283107 27.8787C0.407199 27.7205 0.590843 27.4897 0.831002 27.1967C1.31126 26.6106 2.01788 25.7751 2.92658 24.773C4.74271 22.7701 7.37218 20.095 10.6214 17.4138C13.8666 14.7358 17.7548 12.0311 22.0962 9.98567C26.4327 7.94253 31.3009 6.5204 36.4837 6.49933C41.2383 6.48 44.8099 7.78284 47.7164 9.63141C50.4458 11.3674 52.6527 13.627 54.7528 15.7774C54.8627 15.8899 54.9723 16.0022 55.0817 16.114C57.3181 18.4008 59.4508 20.5171 62.0426 21.9395C64.5681 23.3254 67.4889 24.0312 71.4118 23.5244C75.1904 23.0362 77.3216 21.5407 78.6629 19.4245C80.0132 17.2943 80.5035 14.6237 81.0073 11.8796L81.0251 11.7829C81.5257 9.05669 82.0512 6.24783 83.5877 4.07874C84.3652 2.98112 85.4233 2.01264 86.9157 1.2923C88.4181 0.567189 90.2986 0.123664 92.6312 0.020405C96.2754 -0.140915 99.0798 0.669418 101.397 1.91584C103.649 3.12738 105.482 4.77507 107.224 6.34073L107.274 6.38644C109.067 7.99774 110.77 9.51997 112.812 10.6128C114.81 11.6823 117.088 12.3151 120.063 12.1717C125.092 11.9295 127.686 9.47471 130.595 6.72161L130.651 6.66855C133.446 4.02401 136.604 1.06451 142.943 1.23446C146.388 1.32683 149.482 2.37547 152.14 3.81025C154.803 5.24712 157.107 7.11322 158.989 8.94135C160.874 10.7733 162.359 12.5905 163.372 13.9476C163.879 14.6269 164.269 15.1927 164.532 15.5898C164.664 15.7884 164.765 15.9449 164.833 16.0524C164.867 16.1062 164.893 16.1477 164.91 16.1761L164.93 16.2089L164.936 16.2176L164.937 16.2201C164.937 16.2204 164.938 16.2213 163.978 16.4332L164.938 16.2213C165.131 16.542 164.858 16.8968 164.329 17.0139C163.799 17.1309 163.212 16.9658 163.019 16.6451M163.019 16.6451L163.014 16.6369L162.997 16.6085C162.981 16.5831 162.957 16.5445 162.925 16.4939C162.861 16.3926 162.765 16.2427 162.637 16.0511C162.383 15.6677 162.004 15.1179 161.51 14.4564C160.522 13.1318 159.078 11.3665 157.255 9.59499C155.428 7.81967 153.242 6.06137 150.781 4.73287C148.316 3.40227 145.653 2.54453 142.853 2.46946C137.855 2.33547 135.292 4.57148 132.372 7.33466C132.285 7.41722 132.197 7.50028 132.109 7.58372C129.391 10.1616 126.279 13.1124 120.225 13.4041C116.582 13.5796 113.777 12.7796 111.459 11.5389C109.199 10.3293 107.361 8.67733 105.613 7.10679L105.58 7.0769C103.787 5.46541 102.084 3.93947 100.04 2.8398" fill="#F59E0B"></path>
                                <defs>
                                <linearGradient id="paint0_linear_orders" x1="83" y1="-1.21666e-06" x2="86" y2="34.5" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#F59E0B" stop-opacity="0.16"></stop>
                                <stop offset="1" stop-color="#FEF3C7"></stop>
                                </linearGradient>
                                </defs>
                            </svg>
                        </div>
                        
                        <!-- Bottom: Value -->
                        <div class="flex items-center justify-between mt-auto">
                            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totle_order }}</p>
                            <a href="{{ route('orders.index') }}" class="opacity-60 dark:opacity-40 text-amber-600 hover:text-amber-700 dark:text-amber-400">
                                <svg class="h-10 w-10 text-amber-400/70 dark:text-amber-600/30" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M17.0625 1.625H15.2977C14.963 0.67925 14.0595 0 13 0C11.9405 0 11.037 0.67925 10.7006 1.625H8.9375C8.489 1.625 8.125 1.989 8.125 2.4375V5.6875C8.125 6.136 8.489 6.5 8.9375 6.5H17.0625C17.511 6.5 17.875 6.136 17.875 5.6875V2.4375C17.875 1.989 17.511 1.625 17.0625 1.625Z" fill="#FFA21D"></path>
                                    <path d="M21.125 3.25H19.5V5.6875C19.5 7.03137 18.4064 8.125 17.0625 8.125H8.9375C7.59363 8.125 6.5 7.03137 6.5 5.6875V3.25H4.875C3.97962 3.25 3.25 3.97962 3.25 4.875V24.375C3.25 25.2866 3.96338 26 4.875 26H21.125C22.0366 26 22.75 25.2866 22.75 24.375V4.875C22.75 3.96338 22.0366 3.25 21.125 3.25ZM12.7628 17.6378L9.51275 20.8878C9.3535 21.0454 9.1455 21.125 8.9375 21.125C8.7295 21.125 8.5215 21.0454 8.36225 20.8878L6.73725 19.2628C6.42037 18.9459 6.42037 18.4308 6.73725 18.1139C7.05412 17.797 7.56925 17.797 7.88613 18.1139L8.9375 19.1636L11.6122 16.4889C11.9291 16.172 12.4443 16.172 12.7611 16.4889C13.078 16.8058 13.0796 17.3193 12.7628 17.6378ZM12.7628 11.1378L9.51275 14.3878C9.3535 14.5454 9.1455 14.625 8.9375 14.625C8.7295 14.625 8.5215 14.5454 8.36225 14.3878L6.73725 12.7628C6.42037 12.4459 6.42037 11.9307 6.73725 11.6139C7.05412 11.297 7.56925 11.297 7.88613 11.6139L8.9375 12.6636L11.6122 9.98887C11.9291 9.672 12.4443 9.672 12.7611 9.98887C13.078 10.3057 13.0796 10.8193 12.7628 11.1378ZM18.6875 19.5H15.4375C14.989 19.5 14.625 19.136 14.625 18.6875C14.625 18.239 14.989 17.875 15.4375 17.875H18.6875C19.136 17.875 19.5 18.239 19.5 18.6875C19.5 19.136 19.136 19.5 18.6875 19.5ZM18.6875 13H15.4375C14.989 13 14.625 12.636 14.625 12.1875C14.625 11.739 14.989 11.375 15.4375 11.375H18.6875C19.136 11.375 19.5 11.739 19.5 12.1875C19.5 12.636 19.136 13 18.6875 13Z" fill="#FFA21D"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
  
            </div>
        </div>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="p-6">
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">{{ __('Storage Status') }}</h3>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600 dark:text-gray-400">{{ __('Used') }}: {{ $users->storage_limit }}MB</span>
                        <span class="text-gray-600 dark:text-gray-400">{{ __('Total') }}: {{ $plan->storage_limit }}MB</span>
                    </div>
                </div>
                
                <div class="flex items-center justify-center">
                    <div id="device-chart" class="w-full max-w-sm"></div>
                </div>
                
                <div class="mt-6 space-y-3">
                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="w-3 h-3 bg-green-600 rounded-full"></div>
                            <span class="text-sm font-medium text-gray-900 dark:text-white">{{ __('Used Storage') }}</span>
                        </div>
                        <span class="text-sm text-gray-600 dark:text-gray-400">{{ $users->storage_limit }}MB</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="w-3 h-3 bg-gray-300 dark:bg-gray-600 rounded-full"></div>
                            <span class="text-sm font-medium text-gray-900 dark:text-white">{{ __('Available Storage') }}</span>
                        </div>
                        <span class="text-sm text-gray-600 dark:text-gray-400">{{ $plan->storage_limit - $users->storage_limit }}MB</span>
                    </div>
                </div>
                
                @if($storage_limit > 80)
                    <div class="mt-4 p-3 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg">
                        <div class="flex items-center space-x-2">
                            <x-icons name="alert-triangle" class="h-4 w-4 text-yellow-600 dark:text-yellow-400" />
                            <span class="text-sm text-yellow-800 dark:text-yellow-200">{{ __('Storage is running low') }}</span>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('Top Products') }}</h3>
                    <a href="{{ route('product.index') }}">
                        <x-button variant="outline">
                            {{ __('View More') }}
                            <x-icons name="arrow-right" class="h-4 w-4" />
                        </x-button>
                    </a>
                </div>
                
                <!-- Column Headers -->
                <div class="grid grid-cols-12 gap-4 px-2 py-3 bg-gray-100 dark:bg-gray-700/30 rounded-lg mb-2">
                    <div class="col-span-6 flex items-center space-x-3">
                        <div class="w-12 flex-shrink-0"></div>
                        <span class="text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">{{ __('Product') }}</span>
                    </div>
                    <div class="col-span-2">
                        <span class="text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">{{ __('Quantity') }}</span>
                    </div>
                    <div class="col-span-2">
                        <span class="text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">{{ __('Price') }}</span>
                    </div>
                    <div class="col-span-2 text-center">
                        <span class="text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">{{ __('Sales') }}</span>
                    </div>
                </div>

                <!-- Product List -->
                <div class="space-y-2">
                    @if(!empty($item_id))
                        @foreach ($products as $product)
                            @foreach ($item_id as $k => $item)
                                @if ($product->id == $item)
                                    <div class="grid grid-cols-12 gap-4 p-2 bg-gray-50 dark:bg-gray-700/50 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                                        <div class="col-span-6 flex items-center space-x-3">
                                            <div class="w-12 h-12 rounded-lg overflow-hidden bg-gray-200 dark:bg-gray-600 flex-shrink-0">
                                                @if (!empty($product->is_cover))
                                                    <img src="{{ $logo1 . $product->is_cover }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                                @else
                                                    <img src="{{ asset(Storage::url('uploads/is_cover_image/default.jpg')) }}" alt="{{ $product->name }}" class="w-full h-full object-scale-down">
                                                @endif
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <a href="{{ route('product.show', $product->id) }}" class="text-sm font-medium text-gray-900 dark:text-white hover:text-primary dark:hover:text-primary truncate block">
                                                    {{ $product->name }}
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-span-2 flex items-center">
                                            <span class="text-sm text-gray-600 dark:text-gray-300">
                                                @if($product->enable_product_variant == 'on')
                                                    {{ __('In Variant') }}
                                                @else
                                                    {{ $product->quantity }}
                                                @endif
                                            </span>
                                        </div>
                                        <div class="col-span-2 flex items-center">
                                            <span class="text-sm font-medium text-gray-900 dark:text-white">
                                                @if($product->enable_product_variant == 'on')
                                                    {{ __('In Variant') }}
                                                @else
                                                    {{ \App\Models\Utility::priceFormat($product->price) }}
                                                @endif
                                            </span>
                                        </div>
                                        <div class="col-span-2 flex items-center justify-center">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400">
                                                {{ $totle_qty[$k] }} {{ __('Sold') }}
                                            </span>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        @endforeach
                    @else
                        <div class="text-center py-12">
                            <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center">
                                <x-icons name="package" class="h-8 w-8 text-gray-400" />
                            </div>
                            <p class="text-gray-500 dark:text-gray-400">{{ __('No data available in table.') }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="mb-8">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('Orders Overview') }}</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ __('Last 14 days order trends') }}</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="flex items-center space-x-2">
                            <div class="w-3 h-3 bg-orange-500 rounded-full"></div>
                            <span class="text-sm text-gray-600 dark:text-gray-400">{{ __('Orders') }}</span>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gray-50 dark:bg-gray-700/30 rounded-lg p-4 overflow-hidden">
                    <div id="traffic-chart" class="w-full"></div>
                </div>
                
                <div class="grid grid-cols-3 gap-4">
                    <div class="text-center p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                        <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totle_order }}</div>
                        <div class="text-sm text-gray-600 dark:text-gray-400">{{ __('Total Orders') }}</div>
                    </div>
                    <div class="text-center p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                        <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ \App\Models\Utility::priceFormat($totle_sale) }}</div>
                        <div class="text-sm text-gray-600 dark:text-gray-400">{{ __('Total Revenue') }}</div>
                    </div>
                    <div class="text-center p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                        <div class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $newproduct }}</div>
                        <div class="text-sm text-gray-600 dark:text-gray-400">{{ __('Products') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('Recent Orders') }}</h3>
                    <a href="{{ route('orders.index') }}">
                        <x-button variant="outline">
                            {{ __('View All') }}
                            <x-icons name="arrow-right" class="h-4 w-4" />
                        </x-button>
                    </a>
                </div>
                
                <div class="border rounded-md overflow-auto shadow-sm">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-muted/50">
                                <th class="px-4 py-3 text-left font-medium">#</th>
                                <th class="px-4 py-3 text-left font-medium">{{ __('Order ID') }}</th>
                                <th class="px-4 py-3 text-left font-medium">{{ __('Customer') }}</th>
                                <th class="px-4 py-3 text-left font-medium">{{ __('Date') }}</th>
                                <th class="px-4 py-3 text-left font-medium">{{ __('Amount') }}</th>
                                <th class="px-4 py-3 text-left font-medium">{{ __('Status') }}</th>
                                <th class="px-4 py-3 text-left font-medium">{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse($new_orders as $key => $order)
                                @if ($order->status != 'Cancel Order')
                                    <tr>
                                        <td class="px-4 py-3">{{ ++$key }}</td>
                                        <td class="px-4 py-3">
                                            <a href="{{ route('orders.show', \Illuminate\Support\Facades\Crypt::encrypt($order->id)) }}" class="text-primary hover:text-primary/80">
                                                {{ $order->order_id[0] == '#' ? $order->order_id : '#' . $order->order_id }}
                                            </a>
                                        </td>
                                        <td class="px-4 py-3">{{ $order->name }}</td>
                                        <td class="px-4 py-3">{{ \App\Models\Utility::dateFormat($order->created_at) }}</td>
                                        <td class="px-4 py-3">
                                            @php
                                                if (!empty($order->shipping_data)) {
                                                    $shipping_data = json_decode($order->shipping_data);
                                                } else {
                                                    $shipping_data = '';
                                                }
                                            @endphp
                                            @if(!empty($shipping_data))
                                                {{ \App\Models\Utility::priceFormat($order->price + $shipping_data->shipping_price) }}
                                            @else
                                                {{ \App\Models\Utility::priceFormat($order->price) }}
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            @php
                                                $variant = $order->status === 'Cancel Order' ? 'destructive'
                                                        : ($order->status === 'pending' ? 'secondary' : 'default');

                                                $label = match ($order->status) {
                                                    'pending' => __('Pending'),
                                                    'Cancel Order' => __('Cancel Order'),
                                                    default => __('Delivered'),
                                                };
                                            @endphp
                                            <x-badge :variant="$variant">{{ $label }}</x-badge>
                                        </td>
                                        <td class="px-4 py-3">
                                            @can('Show Orders')
                                                <a href="{{ route('orders.show', \Illuminate\Support\Facades\Crypt::encrypt($order->id)) }}">
                                                    <x-button.index variant="outline" size="sm">
                                                        <x-icons name="eye" class="w-4 h-4" />
                                                    </x-button.index>
                                                </a>
                                            @endcan
                                        </td>
                                    </tr>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="7" class="p-4 text-center text-muted-foreground">
                                        {{ __('No records found') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endif
@endsection

@push('script-page')
@if (\Auth::user()->type == 'super admin')
<script>
    (function() {
        if (document.querySelector("#plan_order")) {
            var options = {
                chart: {
                    height: 250,
                    type: 'area',
                    toolbar: {
                        show: false,
                    },
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    width: 2,
                    curve: 'smooth'
                },
                series: [{
                    name: "{{ __('Order') }}",
                    data: {!! json_encode($chartData['data']) !!}
                }],
                xaxis: {
                    axisBorder: {
                        show: false
                    },
                    type: "MMM",
                    categories: {!! json_encode($chartData['label']) !!},
                    title: {
                        text: '{{ __("Days") }}'
                    }
                },
                colors: ['#e83e8c'],
                grid: {
                    strokeDashArray: 4,
                },
                legend: {
                    show: false,
                },
                yaxis: {
                    tickAmount: 3,
                    title: {
                        text: '{{ __("Amount") }}'
                    },
                }
            };
            var chart = new ApexCharts(document.querySelector("#plan_order"), options);
            chart.render();
        }
    })();
</script>
@else
<script>
    $(document).on('click', '.cp_link', function() {
        var link = $(this).data('link');
        navigator.clipboard.writeText(link).then(function() {
            show_toastr('Success', '{{ __('Store link copied to clipboard') }}', 'success');
        }).catch(function(err) {
            console.error('Failed to copy: ', err);
            show_toastr('Error', '{{ __('Failed to copy link') }}', 'error');
        });
    });
    </script>
<script>
    (function () {
        var options = {
            chart: {
                height: 250,
                type: 'area',
                toolbar: {
                    show: false,
                },
            },
            dataLabels: {
                enabled: false
            },
            stroke: {
                width: 2,
                curve: 'smooth'
            },
            series: [{
                name: "{{ __('Order') }}",
                data: {!! json_encode($chartData['data']) !!}
            }],
            xaxis: {
                axisBorder: {
                    show: !1
                },
                type: "MMM",
                categories: {!! json_encode($chartData['label']) !!},
                title: {
                    text: '{{ __("Days") }}'
                }
            },
            colors: ['#ffa21d', '#FF3A6E'],

            grid: {
                strokeDashArray: 4,
            },
            legend: {
                show: false,
            },
            yaxis: {
                tickAmount: 3,
                title: {
                text: '{{ __("Amount") }}'
            },
            }
        };
        var chart = new ApexCharts(document.querySelector("#traffic-chart"), options);
        chart.render();
    })();
    (function () {
        if (document.querySelector("#TotalSales")) {
            var options = {
                chart: {
                    height: 80,
                    type: 'area',
                    toolbar: {
                        show: false,
                    },
                },
                dataLabels: {
                    enabled: false,
                    show:false,
                },
                stroke: {
                    width: 2,
                    curve: 'smooth',
                },
                series: [{
                    name: "{{ __('Sales') }}",
                    data: {!! json_encode($saleData['data']) !!}
                }],
                colors: ['#16a34a'],
                grid: {
                    strokeDashArray: 4,
                    show: false,
                },
                legend: {
                    show: false,
                },
                markers: {
                    enabled: false
                },
                yaxis: {
                    show: false,
                },
                xaxis: {
                    labels: {
                        show: false,
                    },
                    axisBorder: {
                        show: false,
                    },
                    axisTicks: {
                        show: false,
                    },
                    tooltip: {
                        enabled: false,
                    }
                },
                tooltip: {
                    enabled: false,
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shade: 'dark',
                        type: "horizontal",
                        shadeIntensity: 0,
                        gradientToColors: undefined,
                        inverseColors: true,
                        opacityFrom: 0,
                        opacityTo: 0,
                        stops: [0, 50, 100],
                        colorStops: []
                    }
                }
            };
            var chart = new ApexCharts(document.querySelector("#TotalSales"), options);
            chart.render();
        }
    })();
    (function () {
        if (document.querySelector("#TotalOrders")) {
            var options = {
                chart: {
                    height: 80,
                    type: 'area',
                    toolbar: {
                        show: false,
                    },
                },
                dataLabels: {
                    enabled: false,
                    show:false,
                },
                stroke: {
                    width: 2,
                    curve: 'smooth',
                },
                series: [{
                    name: "{{ __('Order') }}",
                    data: {!! json_encode($chartData['data']) !!}
                }],
                colors: ['#16a34a'],
                grid: {
                    strokeDashArray: 4,
                    show: false,
                },
                legend: {
                    show: false,
                },
                markers: {
                    enabled: false
                },
                yaxis: {
                    show: false,
                },
                xaxis: {
                    labels: {
                        show: false,
                    },
                    axisBorder: {
                        show: false,
                    },
                    axisTicks: {
                        show: false,
                    },
                    tooltip: {
                        enabled: false,
                    }
                },
                tooltip: {
                    enabled: false,
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shade: 'dark',
                        type: "horizontal",
                        shadeIntensity: 0,
                        gradientToColors: undefined,
                        inverseColors: true,
                        opacityFrom: 0,
                        opacityTo: 0,
                        stops: [0, 50, 100],
                        colorStops: []
                    }
                }
            };
            var chart = new ApexCharts(document.querySelector("#TotalOrders"), options);
            chart.render();
        }
    })();
    (function () {
        if (document.querySelector("#TotalProducts")) {
            var options = {
                chart: {
                    height: 80,
                    type: 'area',
                    toolbar: {
                        show: false,
                    },
                },
                dataLabels: {
                    enabled: false,
                    show:false,
                },
                stroke: {
                    width: 2,
                    curve: 'smooth',
                },
                series: [{
                    name: "{{ __('Order') }}",
                    data: []
                }],
                colors: ['#16a34a'],
                grid: {
                    strokeDashArray: 4,
                    show: false,
                },
                legend: {
                    show: false,
                },
                markers: {
                    enabled: false
                },
                yaxis: {
                    show: false,
                },
                xaxis: {
                    labels: {
                        show: false,
                    },
                    axisBorder: {
                        show: false,
                    },
                    axisTicks: {
                        show: false,
                    },
                    tooltip: {
                        enabled: false,
                    }
                },
                tooltip: {
                    enabled: false,
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shade: 'dark',
                        type: "horizontal",
                        shadeIntensity: 0,
                        gradientToColors: undefined,
                        inverseColors: true,
                        opacityFrom: 0,
                        opacityTo: 0,
                        stops: [0, 50, 100],
                        colorStops: []
                    }
                }
            };
            var chart = new ApexCharts(document.querySelector("#TotalProducts"), options);
            chart.render();
        }
    })();

    (function () {
        var options = {
            series: [{{ round($storage_limit,2) }}],
            chart: {
                height: 600,
                type: 'radialBar',
                offsetY: -20,
                sparkline: {
                    enabled: true
                }
            },
            plotOptions: {
                radialBar: {
                    startAngle: -90,
                    endAngle: 90,
                    track: {
                        background: "#e7e7e7",
                        strokeWidth: '97%',
                        margin: 5, // margin is in pixels
                    },
                    dataLabels: {
                        name: {
                            show: true
                        },
                        value: {
                            offsetY: -50,
                            fontSize: '20px'
                        }
                    }
                }
            },
            grid: {
                padding: {
                    top: -10
                }
            },
            colors: ["#16a34a"],
            labels: ['Used'],
            responsive: [{
                breakpoint: 1300, // Maximum screen width for this rule
                options: {
                    chart: {
                        width: '100%',
                        height:'400px'// Set width to 100% for responsiveness
                    },
                    legend: {
                        position: 'bottom' // Position legend at the bottom
                    }
                },
                // breakpoint: 380, // Maximum screen width for this rule
                // options: {
                //     chart: {
                //         width: '100%',
                //         height:'300px'// Set width to 100% for responsiveness
                //     },
                //     legend: {
                //         position: 'bottom' // Position legend at the bottom
                //     }
                // },

            }]
        };
        var chart = new ApexCharts(document.querySelector("#device-chart"), options);
        chart.render();
    })();


    //social sharing
    $(document).ready(function() {
        var customURL = {!! json_encode(url('/store/' . $store_id->slug)) !!};
        
        $('#socialShareButton').click(function(e) {
            e.preventDefault();
            $('#sharingButtonsContainer').toggle();
            
            // Create social sharing buttons if not already created
            if ($('.Demo1').children().length === 0) {
                var shareData = {
                    url: customURL,
                    title: $('meta[property="og:title"]').attr('content') || '{{ $store_id->name }}',
                    description: $('meta[property="og:description"]').attr('content') || '{{ __('Check out our store') }}'
                };
                
                var socialButtons = `
                    <div class="flex flex-col gap-2 min-w-[200px]">
                        <div class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('Share on:') }}</div>
                        <a href="https://wa.me/?text=${encodeURIComponent(shareData.title + ' - ' + shareData.url)}" target="_blank" class="flex items-center px-3 py-2 text-green-600 hover:bg-green-50 dark:hover:bg-green-900/20 rounded-md transition-colors text-sm">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.700"/></svg>
                            WhatsApp
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(shareData.url)}" target="_blank" class="flex items-center px-3 py-2 text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-md transition-colors text-sm">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            Facebook
                        </a>
                        <a href="https://twitter.com/intent/tweet?url=${encodeURIComponent(shareData.url)}&text=${encodeURIComponent(shareData.title)}" target="_blank" class="flex items-center px-3 py-2 text-sky-600 hover:bg-sky-50 dark:hover:bg-sky-900/20 rounded-md transition-colors text-sm">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                            Twitter
                        </a>
                        <a href="https://pinterest.com/pin/create/button/?url=${encodeURIComponent(shareData.url)}&description=${encodeURIComponent(shareData.title)}" target="_blank" class="flex items-center px-3 py-2 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-md transition-colors text-sm">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.174-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.741.099.12.112.225.085.347-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.402.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.357-.629-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24.009 12.017 24c6.624 0 11.99-5.367 11.99-12C24.007 5.367 18.641.001.012.017 0z"/></svg>
                            Pinterest
                        </a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(shareData.url)}" target="_blank" class="flex items-center px-3 py-2 text-blue-700 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-md transition-colors text-sm">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                            LinkedIn
                        </a>
                    </div>
                `;
                $('.Demo1').html(socialButtons).removeClass('hidden');
            }
        });
    });
</script>
@endif
@endpush
