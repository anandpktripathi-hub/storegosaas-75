@php
    $settings = Utility::settings();
    $setting = App\Models\Utility::colorset();
    $languages = App\Models\Utility::languages();

    $color = !empty($setting['color']) ? $setting['color'] : 'theme-3';
    if(isset($setting['color_flag']) && $setting['color_flag'] == 'true')
    {
        $themeColor = 'custom-color';
    }
    else {
        $themeColor = $color;
    }
    $cust_darklayout = isset($settings['cust_darklayout']) && $settings['cust_darklayout'] == 'on';

    $company_logo = \App\Models\Utility::GetLogo();
    $logo = \App\Models\Utility::get_file('uploads/logo/');
    $lang = \App::getLocale('lang');
    if ($lang == 'ar' || $lang == 'he') {
        $setting['SITE_RTL'] = 'on';
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ isset($setting['SITE_RTL']) && $setting['SITE_RTL'] == 'on' ? 'rtl' : '' }}" class="{{ $cust_darklayout ? 'dark' : '' }}" style="--color-primary: {{ $color }}; --color-primary-foreground: #ffffff;" x-data>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="description" content="Dashboard Template Description" />
    <meta name="keywords" content="Dashboard Template" />
    <meta name="author" content="WorkDo" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>
        {{ \App\Models\Utility::getValByName('title_text') ? \App\Models\Utility::getValByName('title_text') : config('app.name', 'StoreGo SaaS') }} - @yield('page-title')
    </title>

    <!-- Favicon icon -->
    <link rel="icon" href="{{ $logo . '/favicon.png' . '?timestamp=' . time() }}" type="image/png">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    

    <style>
        @keyframes fade-in {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slide-in {
            from { opacity: 0; transform: translateX(30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        .animate-fade-in { animation: fade-in 0.8s ease-out forwards; }
        .animate-slide-in { animation: slide-in 0.6s ease-out forwards; }
        .animate-shake { animation: shake 0.5s ease-in-out; }
        /* Custom scrollbar */
        .scrollbar-thin::-webkit-scrollbar {
            width: 6px;
        }
        .scrollbar-thumb-gray-300::-webkit-scrollbar-thumb {
            background-color: rgb(209 213 219);
            border-radius: 3px;
        }
        .dark .scrollbar-thumb-gray-600::-webkit-scrollbar-thumb {
            background-color: rgb(75 85 99);
        }
        .scrollbar-track-gray-100::-webkit-scrollbar-track {
            background-color: rgb(243 244 246);
        }
        .dark .scrollbar-track-gray-800::-webkit-scrollbar-track {
            background-color: rgb(31 41 55);
        }


        /* Theme color variables */
        :root {
            --color-primary: <?= $color ?>;
            --color-primary-foreground: #ffffff;
        }
        
        /* Direct color application */
        .bg-primary {
            background-color: <?= $color ?> !important;
        }
        .text-primary {
            color: <?= $color ?> !important;
        }
        .border-primary {
            border-color: <?= $color ?> !important;
        }
        .ring-primary {
            --tw-ring-color: <?= $color ?> !important;
        }
    </style>
    
    <script>
        // Apply primary color on page load
        document.addEventListener('DOMContentLoaded', function() {
            const color = '{{ $color }}';
            
            // Apply color directly to elements
            document.querySelectorAll('.bg-primary').forEach(el => {
                el.style.backgroundColor = color;
            });
            document.querySelectorAll('.text-primary').forEach(el => {
                el.style.color = color;
            });
            document.querySelectorAll('.border-primary').forEach(el => {
                el.style.borderColor = color;
            });
            document.querySelectorAll('.accent-primary').forEach(el => {
                el.style.accentColor = color;
            });
            
            // Target switch components
            document.querySelectorAll('[role="switch"]').forEach(el => {
                if (el.getAttribute('data-state') === 'checked') {
                    el.style.backgroundColor = color;
                } else {
                    el.style.backgroundColor = '';
                }
                
                // Add event listener to handle state changes
                el.addEventListener('click', function() {
                    setTimeout(() => {
                        if (this.getAttribute('data-state') === 'checked') {
                            this.style.backgroundColor = color;
                        } else {
                            this.style.backgroundColor = '';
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
    </script>
    
    @stack('styles')
</head>
<body class="font-sans antialiased" x-data>
    <div class="min-h-screen bg-background">
        <!-- Header -->
        <header class="bg-white/95 dark:bg-gray-900/95 backdrop-blur-sm border-b border-gray-200/50 dark:border-gray-700/50 sticky top-0 z-50 transition-all duration-300">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <!-- Logo -->
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('login') }}">
                            <img src="{{ $logo . $company_logo . '?timestamp=' . time() }}"
                                alt="{{ config('app.name', 'Storego Saas') }}" alt="logo" loading="lazy"
                                class="" height="40px" width="165px"/>
                        </a>
                    </div>
                    
                    <!-- Navigation -->
                    <nav class="hidden md:flex items-center space-x-1">
                        @include('landingpage::layouts.buttons')
                        
                        <div class="w-px h-6 bg-gray-300 dark:bg-gray-600 mx-2"></div>
                        
                        <!-- Language Dropdown -->
                        <div class="relative">
                            <button onclick="toggleDropdown(event)" class="appearance-none bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 rounded-lg px-4 py-2 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-slate-500 focus:border-transparent transition-all duration-200 cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-700 flex items-center">
                                {{ ucFirst($languages[$lang] ?? 'English') }}
                                <svg class="w-4 h-4 ml-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div id="langDropdown" class="hidden absolute right-0 mt-2 w-48 max-h-55 overflow-y-auto bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 z-50 scrollbar-thin scrollbar-thumb-gray-300 dark:scrollbar-thumb-gray-600 scrollbar-track-gray-100 dark:scrollbar-track-gray-800">
                                @foreach($languages as $code => $language)
                                    <a href="{{ route(Route::currentRouteName(), array_merge(Route::current()->parameters(), ['lang' => $code])) }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 {{ $code == $lang ? 'bg-gray-100 dark:bg-gray-700' : '' }}">
                                        {{ ucFirst($language) }}
                                        <i class="fa-solid fa-check text-primary"></i>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </nav>
                    
                    <!-- Mobile menu button -->
                    <button id="mobile-menu-button" class="md:hidden p-2 text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg transition-all duration-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
                
                <!-- Mobile Navigation Menu -->
                <div id="mobile-menu" class="md:hidden hidden border-t border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900">
                    <div class="px-6 py-4 space-y-2">
                        @include('landingpage::layouts.buttons')
                        
                        <div class="pt-2 relative">
                            <button onclick="toggleMobileDropdown(event)" class="w-full appearance-none bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 rounded-lg px-4 py-2 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-slate-500 flex items-center justify-between gap-2">
                                {{ ucFirst($languages[$lang] ?? 'English') }}
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div id="mobileLangDropdown" class="hidden absolute top-full left-0 right-0 mt-2 max-h-45 overflow-y-auto bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 z-50 scrollbar-thin scrollbar-thumb-gray-300 dark:scrollbar-thumb-gray-600 scrollbar-track-gray-100 dark:scrollbar-track-gray-800">
                                @foreach($languages as $code => $language)
                                    <a href="{{ route(Route::currentRouteName(), array_merge(Route::current()->parameters(), ['lang' => $code])) }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 {{ $code == $lang ? 'bg-gray-100 dark:bg-gray-700' : '' }}">
                                        {{ ucFirst($language) }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="bg-gray-50 dark:bg-gray-900 flex transition-colors" style="min-height: calc(100vh - 81px);">
            <!-- Left Side - SVG Illustration -->
            <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-slate-800 to-slate-900 dark:from-slate-900 dark:to-black items-center justify-center p-16 relative overflow-hidden" style="background: linear-gradient(to bottom right, rgb(30 41 59), rgb(15 23 42));">
                <!-- Background Pattern -->
                <div class="absolute inset-0 opacity-10">
                    <div class="absolute top-10 left-10 w-40 h-40 border border-white rounded-full animate-pulse"></div>
                    <div class="absolute bottom-10 right-10 w-32 h-32 border border-white rounded-full animate-pulse" style="animation-delay: 1s"></div>
                    <div class="absolute top-1/2 left-5 w-20 h-20 border border-white rounded-full animate-pulse" style="animation-delay: 2s"></div>
                    <div class="absolute top-20 right-20 w-16 h-16 border border-white rounded-full animate-pulse" style="animation-delay: 0.5s"></div>
                </div>
                
                <div class="relative z-10 w-full max-w-2xl">
                    <svg class="w-full h-96 mx-auto" viewBox="0 0 500 350" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g transform="translate(175, 125)"><rect x="0" y="30" width="150" height="90" rx="8" fill="white" opacity="0.95"/><polygon points="0,30 75,5 150,30" fill="white" opacity="0.9"/><rect x="40" y="60" width="20" height="40" fill="rgb(71, 85, 105)"/><rect x="80" y="45" width="18" height="18" fill="rgb(71, 85, 105)" opacity="0.8"/><rect x="110" y="45" width="18" height="18" fill="rgb(71, 85, 105)" opacity="0.8"/><rect x="50" y="35" width="50" height="12" rx="3" fill="rgb(99, 102, 241)" opacity="0.9"/></g><g transform="translate(30, 30)"><rect x="0" y="15" width="50" height="35" rx="6" fill="white" opacity="0.9"/><circle cx="12" cy="60" r="7" fill="white"/><circle cx="38" cy="60" r="7" fill="white"/><path d="M-10 0h15l8 25h35l6-20" stroke="white" stroke-width="3" fill="none"/><rect x="8" y="22" width="10" height="10" rx="2" fill="rgb(34, 197, 94)"/><rect x="20" y="22" width="10" height="10" rx="2" fill="rgb(239, 68, 68)"/><rect x="32" y="22" width="10" height="10" rx="2" fill="rgb(59, 130, 246)"/><rect x="8" y="35" width="10" height="10" rx="2" fill="rgb(245, 158, 11)"/><rect x="20" y="35" width="10" height="10" rx="2" fill="rgb(139, 92, 246)"/></g><g transform="translate(380, 25)"><rect x="0" y="0" width="30" height="30" rx="4" fill="white" opacity="0.9"/><rect x="3" y="3" width="24" height="15" rx="2" fill="rgb(99, 102, 241)" opacity="0.8"/><rect x="3" y="20" width="15" height="3" fill="rgb(71, 85, 105)" opacity="0.5"/><rect x="3" y="25" width="20" height="2" fill="rgb(71, 85, 105)" opacity="0.4"/><rect x="-20" y="40" width="30" height="30" rx="4" fill="white" opacity="0.9"/><rect x="-17" y="43" width="24" height="15" rx="2" fill="rgb(16, 185, 129)" opacity="0.8"/><rect x="-17" y="60" width="15" height="3" fill="rgb(71, 85, 105)" opacity="0.5"/><rect x="-17" y="65" width="20" height="2" fill="rgb(71, 85, 105)" opacity="0.4"/><rect x="15" y="80" width="30" height="30" rx="4" fill="white" opacity="0.9"/><rect x="18" y="83" width="24" height="15" rx="2" fill="rgb(245, 158, 11)" opacity="0.8"/><rect x="18" y="100" width="15" height="3" fill="rgb(71, 85, 105)" opacity="0.5"/><rect x="18" y="105" width="20" height="2" fill="rgb(71, 85, 105)" opacity="0.4"/></g><g transform="translate(25, 240)"><rect x="0" y="0" width="90" height="60" rx="8" fill="white" opacity="0.9"/><rect x="3" y="3" width="84" height="18" rx="4" fill="rgba(71, 85, 105, 0.1)"/><circle cx="15" cy="12" r="3" fill="rgb(99, 102, 241)"/><rect x="22" y="8" width="6" height="8" fill="rgb(99, 102, 241)" opacity="0.7"/><rect x="30" y="6" width="6" height="10" fill="rgb(99, 102, 241)" opacity="0.7"/><rect x="38" y="9" width="6" height="7" fill="rgb(99, 102, 241)" opacity="0.7"/><rect x="10" y="35" width="8" height="15" fill="rgb(99, 102, 241)"/><rect x="20" y="30" width="8" height="20" fill="rgb(139, 92, 246)"/><rect x="30" y="25" width="8" height="25" fill="rgb(6, 182, 212)"/><rect x="40" y="32" width="8" height="18" fill="rgb(16, 185, 129)"/><rect x="50" y="28" width="8" height="22" fill="rgb(245, 158, 11)"/><rect x="60" y="37" width="8" height="13" fill="rgb(236, 72, 153)"/><rect x="70" y="31" width="8" height="19" fill="rgb(168, 85, 247)"/></g><g transform="translate(350, 230)"><rect x="0" y="0" width="80" height="85" rx="8" fill="white" opacity="0.9"/><rect x="3" y="3" width="74" height="15" rx="3" fill="rgba(71, 85, 105, 0.1)"/><rect x="10" y="6" width="12" height="9" rx="2" fill="rgb(71, 85, 105)" opacity="0.6"/><rect x="25" y="7" width="25" height="2" fill="rgb(71, 85, 105)" opacity="0.4"/><rect x="25" y="11" width="20" height="2" fill="rgb(71, 85, 105)" opacity="0.4"/><rect x="8" y="25" width="64" height="8" rx="2" fill="rgb(34, 197, 94)" opacity="0.3"/><rect x="8" y="36" width="56" height="8" rx="2" fill="rgb(59, 130, 246)" opacity="0.3"/><rect x="8" y="47" width="60" height="8" rx="2" fill="rgb(245, 158, 11)" opacity="0.3"/><rect x="8" y="58" width="52" height="8" rx="2" fill="rgb(239, 68, 68)" opacity="0.3"/><rect x="8" y="69" width="62" height="8" rx="2" fill="rgb(139, 92, 246)" opacity="0.3"/><circle cx="68" cy="29" r="3" fill="rgb(34, 197, 94)"/><circle cx="68" cy="40" r="3" fill="rgb(251, 191, 36)"/><circle cx="68" cy="51" r="3" fill="rgb(34, 197, 94)"/><circle cx="68" cy="62" r="3" fill="rgb(239, 68, 68)"/><circle cx="68" cy="73" r="3" fill="rgb(59, 130, 246)"/></g><g transform="translate(15, 140)"><rect x="0" y="0" width="70" height="45" rx="6" fill="white" opacity="0.9"/><rect x="0" y="10" width="70" height="10" fill="rgb(71, 85, 105)" opacity="0.8"/><rect x="6" y="26" width="16" height="10" rx="2" fill="rgb(71, 85, 105)" opacity="0.6"/><rect x="48" y="30" width="16" height="6" rx="1" fill="rgb(71, 85, 105)" opacity="0.4"/><rect x="48" y="38" width="12" height="3" rx="1" fill="rgb(71, 85, 105)" opacity="0.4"/><rect x="12" y="22" width="10" height="8" rx="2" fill="rgb(245, 158, 11)" opacity="0.8"/></g><g transform="translate(410, 140)"><rect x="0" y="0" width="40" height="65" rx="6" fill="white" opacity="0.9"/><rect x="4" y="6" width="32" height="45" rx="2" fill="rgba(71, 85, 105, 0.1)"/><circle cx="20" cy="58" r="3" fill="rgb(71, 85, 105)" opacity="0.6"/><rect x="8" y="12" width="24" height="3" fill="rgb(99, 102, 241)" opacity="0.6"/><rect x="8" y="20" width="20" height="2" fill="rgb(71, 85, 105)" opacity="0.4"/><rect x="8" y="25" width="16" height="2" fill="rgb(71, 85, 105)" opacity="0.4"/><rect x="8" y="32" width="12" height="12" rx="2" fill="rgb(16, 185, 129)" opacity="0.6"/><rect x="22" y="34" width="10" height="2" fill="rgb(71, 85, 105)" opacity="0.4"/><rect x="22" y="38" width="8" height="2" fill="rgb(71, 85, 105)" opacity="0.4"/></g><circle cx="120" cy="60" r="12" fill="white" opacity="0.2"/><text x="120" y="65" fill="white" opacity="0.8" font-size="16" text-anchor="middle" font-weight="bold">$</text><circle cx="380" cy="340" r="10" fill="white" opacity="0.2"/><text x="380" y="344" fill="white" opacity="0.8" font-size="14" text-anchor="middle" font-weight="bold">€</text><circle cx="60" cy="320" r="11" fill="white" opacity="0.2"/><text x="60" y="325" fill="white" opacity="0.8" font-size="15" text-anchor="middle" font-weight="bold">£</text><circle cx="450" cy="80" r="8" fill="white" opacity="0.2"/><text x="450" y="85" fill="white" opacity="0.8" font-size="12" text-anchor="middle" font-weight="bold">¥</text><path d="M175 155 L120 120" stroke="white" stroke-width="1.5" opacity="0.2" stroke-dasharray="6,3"/><path d="M325 155 L380 120" stroke="white" stroke-width="1.5" opacity="0.2" stroke-dasharray="6,3"/><path d="M200 215 L150 260" stroke="white" stroke-width="1.5" opacity="0.2" stroke-dasharray="6,3"/><path d="M300 215 L350 260" stroke="white" stroke-width="1.5" opacity="0.2" stroke-dasharray="6,3"/><circle cx="100" cy="100" r="2" fill="rgb(34, 197, 94)" opacity="0.7"/><circle cx="400" cy="120" r="3" fill="rgb(59, 130, 246)" opacity="0.7"/><circle cx="50" cy="200" r="2" fill="rgb(245, 158, 11)" opacity="0.7"/><circle cx="450" cy="200" r="2" fill="rgb(139, 92, 246)" opacity="0.7"/><circle cx="150" cy="310" r="2" fill="rgb(236, 72, 153)" opacity="0.7"/>
                    </svg>
                </div>
            </div>

            <!-- Right Side - Content Slot -->
            <div class="w-full lg:w-1/2 flex items-center justify-center p-8 animate-slide-in">
                @yield('content')
            </div>
        </main>
    </div>

    @if ($settings['enable_cookie'] == 'on')
        @include('layouts.cookie_consent')
    @endif

    @stack('scripts')
    
    
    <script>
        function toggleDropdown(event) {
            event.stopPropagation();
            const dropdown = document.getElementById('langDropdown');
            dropdown.classList.toggle('hidden');
        }
        
        function toggleMobileDropdown(event) {
            event.stopPropagation();
            const dropdown = document.getElementById('mobileLangDropdown');
            dropdown.classList.toggle('hidden');
        }
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function() {
            const dropdown = document.getElementById('langDropdown');
            const mobileDropdown = document.getElementById('mobileLangDropdown');
            dropdown?.classList.add('hidden');
            mobileDropdown?.classList.add('hidden');
        });
        
        // Mobile menu
        document.addEventListener('DOMContentLoaded', function() {
            const menuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            if (menuButton) {
                menuButton.addEventListener('click', function() {
                    mobileMenu.classList.toggle('hidden');
                });
            }
        });
    </script>

</body>
</html>