@php
    $settings = Utility::settings();

    $setting = App\Models\Utility::colorset();
    $color = !empty($setting['color']) ? $setting['color'] : '#16a34a';
    if(isset($setting['color_flag']) && $setting['color_flag'] == 'true')
    {
        $themeColor = 'custom-color';
    }
    else {
        $themeColor = $color;
    }
    
    $cust_darklayout = isset($settings['cust_darklayout']) && $settings['cust_darklayout'] == 'on';

    $title_text = \App\Models\Utility::getValByName('title_text');
    $favicon = \App\Models\Utility::getValByName('company_favicon');
    $logo = \App\Models\Utility::get_file('uploads/logo');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{isset($settings['SITE_RTL']) && $settings['SITE_RTL'] == 'on' ? 'rtl' : '' }}" class="{{ $cust_darklayout ? 'dark' : '' }}" style="--color-primary: {{ $color }}; --color-primary-foreground: #ffffff;">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="description" content="{{ config('app.name', 'StoreGo SaaS') }} - Online Store Builder" />
    <meta name="keywords" content="{{ config('app.name', 'StoreGo SaaS') }}" />
    <meta name="author" content="WorkDo" />
    <title>{{ $title_text ? $title_text : env('APP_NAME', 'StoreGo SaaS') }} - {{ $pageTitle ?? 'Shadcn Laravel Admin' }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests" /> --}}

    <!-- Favicon icon -->
    @if (\Auth::user()->type == 'super admin')
        <link rel="icon" href="{{ $logo . '/favicon.png' . '?timestamp='. time() }}" type="image/x-icon" />
    @else
        <link rel="icon" href="{{ $logo . '/' . (isset($favicon) && !empty($favicon) ? $favicon : 'favicon.png') . '?timestamp='. time() }}" type="image/x-icon" />
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <!-- ApexCharts JS -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <!-- Global Form Validation Script -->
    <script src="{{ asset('js/form-validation.js') }}"></script>
    <!-- global Color Script -->
    <script src="{{ asset('js/global-theme.js') }}"></script>
    <style>
        [x-cloak] { display: none !important; }
        
        /* Ensure dialog overlay covers the entire page including sidebar */
        body:has(.dialog-overlay) {
            position: relative;
            overflow: hidden;
        }
        
        .dialog-overlay {
            position: fixed !important;
            top: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            left: 0 !important;
            z-index: 999 !important;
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
        
        /* Basic styles */
        body.sidebar-open {
            overflow: hidden;
        }
        
        #mobile-sidebar-backdrop {
            transition: opacity 0.3s ease;
        }
        
        #mobile-sidebar-backdrop.hidden {
            opacity: 0;
            pointer-events: none;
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


            // Target checkbox components
            document.querySelectorAll('[role="checkbox"]').forEach(el => {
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
            
            // Handle responsive sidebar behavior
            const handleResize = () => {
                const mainEl = document.body.querySelector('[x-data]');
                if (mainEl && mainEl.__x && mainEl.__x.$data) {
                    const mobileOpen = mainEl.__x.$data.mobileOpen;
                    if (window.innerWidth >= 768 && mobileOpen) {
                        mainEl.__x.$data.mobileOpen = false;
                        document.body.classList.remove('sidebar-open');
                    }
                }
            };
            
            // Watch for sidebar state changes
            document.addEventListener('alpine:initialized', () => {
                const mainEl = document.querySelector('[x-data]');
                if (mainEl && mainEl.__x) {
                    mainEl.__x.$watch('mobileOpen', (value) => {
                        if (value) {
                            document.body.classList.add('sidebar-open');
                        } else {
                            document.body.classList.remove('sidebar-open');
                        }
                    });
                }
            });
            
            window.addEventListener('resize', handleResize);
            // Run handleResize only if Alpine is initialized
            if (document.body.querySelector('[x-data]')?.__x?.$data) {
                handleResize();
            }
        });
    </script>
    
    @stack('css-page')
</head>
    <body class="min-h-screen bg-background font-sans antialiased">
        <div 
            x-data="{ collapsed: false }" 
            class="flex min-h-screen bg-background relative overflow-x-hidden w-full"
            :class="{'collapsed-sidebar': collapsed}">
            
            <!-- Mobile sidebar backdrop is created dynamically by mobile-sidebar.js -->

            @include('layouts-1.sidebar')    

            <!-- Content -->
            <div class="flex flex-1 flex-col w-full min-h-screen pt-16 transition-all duration-300 ease-in-out {{ isset($settings['SITE_RTL']) && $settings['SITE_RTL'] == 'on' ? 'md:mr-[280px] md:w-[calc(100%-280px)]' : 'md:ml-[280px] md:w-[calc(100%-280px)]' }}"
                :class="{
                    '{{ isset($settings['SITE_RTL']) && $settings['SITE_RTL'] == 'on' ? 'md:mr-[80px] md:w-[calc(100%-80px)]' : 'md:ml-[80px] md:w-[calc(100%-80px)]' }}': collapsed,
                    '{{ isset($settings['SITE_RTL']) && $settings['SITE_RTL'] == 'on' ? 'md:mr-[280px] md:w-[calc(100%-280px)]' : 'md:ml-[280px] md:w-[calc(100%-280px)]' }}': !collapsed
                }">
                @include('layouts-1.header')
                
                <!-- Notifications -->
                @if(session('success'))
                    <x-notification.index type="success" message="{{ session('success') }}" />
                @endif
                @if(session('error'))
                    <x-notification.index type="error" message="{{ session('error') }}" />
                @endif
                @if(session('info'))
                    <x-notification.index type="info" message="{{ session('info') }}" />
                @endif
                @if(session('warning'))
                    <x-notification.index type="warning" message="{{ session('warning') }}" />
                @endif
                
                <div class="flex-1 space-y-4 p-8 pt-6 main-content">
                    <div class="flex flex-wrap items-center justify-between">
                        <x-typography.h2>{{ $pageTitle ?? 'Dashboard' }}</x-typography.h2>
                        <div class="flex items-center gap-2">
                            @yield('page-buttons')
                        </div>
                    </div>
                    @yield('content')
                </div>
                @include('layouts-1.footer')
            </div>
        </div>
        
        <script>
            function initThemeSelector(containerId) {
                const container = document.getElementById(containerId);
                if (!container) return;

                const themeOptions = container.querySelectorAll('.theme-option');
                const themeRadios = container.querySelectorAll('.theme-radio');
                const colorButtons = container.querySelectorAll('.theme-color-preset');
                const hiddenInput = container.querySelector('#themefile1');
                const colorInput = container.querySelector('#theme_color');

                // Theme card click
                themeOptions.forEach(option => {
                    option.addEventListener('click', function () {
                        const theme = this.getAttribute('data-theme');
                        const radio = container.querySelector('#theme_' + theme);
                        if (radio) radio.checked = true;

                        const firstColorButton = container.querySelector(`.theme-color-preset[data-theme="${theme}"]`);
                        if (firstColorButton) {
                            const color = firstColorButton.getAttribute('data-color');
                            const imgPath = firstColorButton.getAttribute('data-imgpath');

                            if (colorInput) colorInput.value = color;

                            const imgEl = container.querySelector('.' + theme + '_img');
                            if (imgEl) imgEl.setAttribute('src', imgPath);

                            if (hiddenInput) hiddenInput.value = color;

                            updateColorSelection(theme);
                        }

                        updateThemeSelection();
                    });
                });

                // Color button click
                colorButtons.forEach(button => {
                    button.addEventListener('click', function (event) {
                        event.stopPropagation();

                        const theme = this.getAttribute('data-theme');
                        const color = this.getAttribute('data-color');
                        const imgPath = this.getAttribute('data-imgpath');
                        const radio = container.querySelector('#theme_' + theme);

                        if (colorInput) colorInput.value = color;

                        const imgEl = container.querySelector('.' + theme + '_img');
                        if (imgEl) imgEl.setAttribute('src', imgPath);

                        if (radio) radio.checked = true;
                        if (hiddenInput) hiddenInput.value = color;

                        updateThemeSelection();
                        updateColorSelection(theme);
                    });
                });

                function updateThemeSelection() {
                    themeOptions.forEach(option => {
                        const theme = option.getAttribute('data-theme');
                        const radio = container.querySelector('#theme_' + theme);
                        const check = option.querySelector('.theme-check');

                        if (radio && radio.checked) {
                            option.classList.add('ring-2', 'ring-primary');
                            check.classList.add('bg-primary', 'text-white', 'border-primary');
                        } else {
                            option.classList.remove('ring-2', 'ring-primary');
                            check.classList.remove('bg-primary', 'text-white', 'border-primary');
                            check.removeAttribute('style');
                        }
                    });
                }

                function updateColorSelection(activeTheme) {
                    const allButtons = container.querySelectorAll('.theme-color-preset');
                    const selectedColor = container.querySelector('#theme_color').value;

                    allButtons.forEach(button => {
                        const color = button.getAttribute('data-color');
                        const theme = button.getAttribute('data-theme');

                        if (color === selectedColor && theme === activeTheme) {
                            button.classList.add('ring-2', 'ring-primary/30', 'ring-offset-2', 'ring-offset-white', 'border-primary');
                            button.classList.remove('border-transparent');
                        } else {
                            button.classList.remove('ring-2', 'ring-primary/30', 'ring-offset-2', 'ring-offset-white', 'border-primary');
                            button.classList.add('border-transparent');
                            button.style.borderColor = '';
                        }
                    });
                }

                // Initialize on load
                themeRadios.forEach(radio => {
                    if (radio.checked) {
                        const theme = radio.value;
                        updateColorSelection(theme);
                    }
                });

                updateThemeSelection();
            }
        </script>

        <script type="text/javascript" src="{{ asset('custom/js/socialSharing.js') }}"></script>
        <script type="text/javascript" src="{{ asset('js/tailwind-sidebar.js') }}"></script>
        <script type="text/javascript" src="{{ asset('js/tailwind-mobile-sidebar.js') }}"></script>
        <script type="text/javascript" src="{{ asset('js/sidebar-toggle-fix.js') }}"></script>

        @stack('script-page')

        <script>
            // Helper function to close the correct dialog
            function closeCurrentDialog(element) {
                const currentDialog = $(element).closest('[data-slot="dialog-content"]');
                if (currentDialog.length) {
                    const closeBtn = currentDialog.find('[data-slot="dialog-close"]');
                    if (closeBtn.length) {
                        closeBtn.click();
                    }
                }
            }
        
            $(document).ready(function() {

                $(document).on('change', '.template_name', function() {
                    var $form = $(this).closest('.ai-generate-form'); // Find the parent form
                    var templateId = $(this).val();
        
                    if (!templateId) return;
        
                    $.ajax({
                        type: 'post',
                        url: '{{ route('generate.keywords', ['__templateId']) }}'.replace('__templateId', templateId),
                        data: {
                            '_token': '{{ csrf_token() }}',
                            'template_id': templateId,
                        },
                        success: function(data) {
                            var $toneWrapper = $form.find('.tone-wrapper'); // Find tone wrapper within the form
                            var $toneSelect = $toneWrapper.find('select');
        
                            if (data.tone == 1) {
                                $toneWrapper.removeClass('hidden');
                                $toneSelect.attr('name', 'tone');
                            } else {
                                $toneWrapper.addClass('hidden');
                                $toneSelect.removeAttr('name');
                            }
                            // Target the specific keywords div
                            $form.find('.getkeywords-div').empty().append(data.template);
                        },
                        error: function(err) {
                            console.error("Error fetching keywords on init:", err);
                        }
                    });
                });
        
                // Event handler for the "Generate" button
                $(document).on('click', '.generate-button', function(e) {
                    e.preventDefault();
                    var $form = $(this).closest('.ai-generate-form'); // Find the parent form
                    var $generateSpan = $form.find('.re-generate-span'); // Find the span within the form

                    // Find the entire modal content, not just the form
                    var $modalContent = $(this).closest('[data-slot="dialog-content"]');
        
                    $.ajax({
                        type: 'post',
                        url: '{{ route('generate.response') }}',
                        data: $form.serialize(),
                        beforeSend: function() {
                            $generateSpan.empty().html('<div class="h-4 w-4 border-2 border-t-transparent border-white rounded-full animate-spin"></div>');
                        },
                        success: function(data) {
                            $form.find('.response').removeClass('hidden');
                            if (data.message) {
                                show_toastr('error', data.message, 'error');
                                closeCurrentDialog($form);
                            } else {
                                $modalContent.find('.ai-description-textarea').val(data);
                            }
                        },
                        complete: function() {
                            $generateSpan.text("@lang('Re-Generate')");
                        },
                        error: function(err) {
                            console.error("Error generating response:", err);
                            show_toastr('error', 'An unexpected error occurred.', 'error');
                        }
                    });
                });
        
                // Event handler for "Copy Text" button
                $(document).on('click', '.copy-text-button', function(e) {
                    e.preventDefault();
                    
                    // Find the entire modal content, not just the form
                    var $modalContent = $(this).closest('[data-slot="dialog-content"]');

                    var selectedTemplateName = $modalContent.find('input.template_name:checked').attr('data-name');
                    
                    // Find the textarea within the modal content
                    var copiedText = $modalContent.find('.ai-description-textarea').val(); 
                    var $parentEditModal = $(this).closest('.main-form-data');
                    var $targetField = $parentEditModal.find('[name="' + selectedTemplateName + '"]');

                    if ($targetField.length > 0) {
                        const fieldId = $targetField.attr('id');
                        if ($targetField.hasClass('pc-tinymce-2')) {
                            tinymce.get(selectedTemplateName).setContent(copiedText);
                        } else if (typeof fieldId !== 'undefined' && $('#' + fieldId).next('.note-editor').length) {
                            // Summernote
                            $('#' + fieldId).summernote('code', copiedText);
                        } else {
                            $targetField.val(copiedText);
                        }
                        closeCurrentDialog(this);
                    }
                });
        
                // Event handler for "Copy Selected Text" button
                $(document).on('click', '.copy-selected-text-button', function(e) {
                    e.preventDefault();
                    var $form = $(this).closest('.ai-generate-form'); // Find the parent form
                    var selectedTemplateName = $form.find('input.template_name:checked').attr('data-name');
                    var selectedText = window.getSelection().toString();
                    
                    if (selectedText.length > 0) {
                        var $parentEditModal = $(this).closest('.main-form-data');
                        var $targetField = $parentEditModal.find('[name="' + selectedTemplateName + '"]');
                        if ($targetField.length > 0) {
                            const fieldId = $targetField.attr('id');
                             if ($targetField.hasClass('pc-tinymce-2')) {
                                tinymce.get(selectedTemplateName).setContent(selectedText);
                            } else if (typeof fieldId !== 'undefined' && $('#' + fieldId).next('.note-editor').length) {
                                // Summernote
                                $('#' + fieldId).summernote('code', copiedText);
                            } else {
                                $targetField.val(selectedText);
                            }
                            closeCurrentDialog(this);
                        }
                    }
                });
        
                $(document).on('click', '.generate_data', function() {
                    var modalId = $(this).data('modal-id');
                    
                    if(modalId) {
                        var $form = $('#myForm-' + modalId);
                        // Find the entire modal content, not just the form
                        var $modalContent = $form.closest('[data-slot="dialog-content"]');
                        
                        if($form.length) {
                            $form.find('.re-generate-span').text("@lang('Generate')");
                            $modalContent.find('.ai-description-textarea').val('');
                        }
                    }
                });


                $('.ai-generate-form').each(function() {
                    $(this).find('.template_name:checked').trigger('change');
                });
            });
        </script>

        <script>
            // Function to show notifications
            function show_toastr(title, message, type = 'info') {
                    let notificationContainer = document.getElementById('notification-container');
                    if (!notificationContainer) {
                        notificationContainer = document.createElement('div');
                        notificationContainer.id = 'notification-container';
                        notificationContainer.className = 'fixed top-4 right-4 z-11000 flex flex-col space-y-4';
                        document.body.appendChild(notificationContainer);
                    }

                    const notification = document.createElement('div');
                    notification.className = `
                        w-full max-w-sm pointer-events-auto
                        border rounded-lg shadow-lg overflow-hidden
                        transform transition-all duration-300 opacity-0 translate-y-2
                        bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700
                        text-gray-900 dark:text-white
                    `;

                    // Icon and color classes
                    let icon = '', iconColor = '';
                    switch (type) {
                        case 'success':
                            iconColor = 'text-green-500';
                            icon = `<x-icons name="check-circle" class="size-5 ${iconColor}" />`;
                            break;
                        case 'error':
                            iconColor = 'text-red-500';
                            icon = `<x-icons name="alert-circle" class="size-5 ${iconColor}" />`;
                            break;
                        case 'warning':
                            iconColor = 'text-yellow-500';
                            icon = `<x-icons name="alert-triangle" class="size-5 ${iconColor}" />`;
                            break;
                        default:
                            iconColor = 'text-blue-500';
                            icon = `<x-icons name="info" class="size-5 ${iconColor}" />`;
                    }

                    // Set inner HTML
                    // add before message line "<p class="text-sm font-medium">${title}</p>"
                    notification.innerHTML = `
                        <div class="flex items-center p-4">
                            <div class="flex-shrink-0 mr-3 ${iconColor}">
                                ${icon}
                            </div>
                            <div class="flex-1">
                                <p class="text-sm text-gray-700 dark:text-gray-300 mt-1">${message}</p>
                            </div>
                            <button type="button" class="ml-4 flex-shrink-0 flex items-center justify-center h-6 w-6 rounded-md text-gray-500 hover:text-gray-900 dark:hover:text-white focus:outline-none">
                                <span class="sr-only">Close</span>
                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </button>
                        </div>
                    `;

                    // Append to container
                    notificationContainer.appendChild(notification);

                    // Transition In
                    setTimeout(() => {
                        notification.classList.remove('opacity-0', 'translate-y-2');
                        notification.classList.add('opacity-100', 'translate-y-0');
                    }, 10);

                    // Dismiss button
                    notification.querySelector('button').addEventListener('click', () => {
                        notification.classList.add('opacity-0', 'translate-y-2');
                        setTimeout(() => notification.remove(), 300);
                    });

                    // Auto Dismiss
                    setTimeout(() => {
                        notification.classList.add('opacity-0', 'translate-y-2');
                        setTimeout(() => notification.remove(), 300);
                    }, 5000);
                }
        </script>
        @if ($settings['enable_cookie'] == 'on')
            @include('layouts.cookie_consent')
        @endif
    </body>
</html>