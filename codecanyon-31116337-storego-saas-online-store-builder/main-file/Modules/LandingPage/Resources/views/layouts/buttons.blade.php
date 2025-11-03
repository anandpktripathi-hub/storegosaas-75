@php
    $settings = \Modules\LandingPage\Entities\LandingPageSetting::settings();
@endphp
@if ($settings['menubar_status'] == 'on')
    @if (is_array(json_decode($settings['menubar_page'])) || is_object(json_decode($settings['menubar_page'])))
        @foreach (json_decode($settings['menubar_page']) as $key => $value)
            @if ((isset($value->login) && $value->login == "on") && (isset($value->template_name) && $value->template_name == 'page_content'))
                {{-- <li class="nav-item"> --}}
                    <a class="nav-link block px-4 py-2 text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg transition-all duration-200"
                       href="{{ route('custom.page', $value->page_slug) }}">{{ $value->menubar_page_name }}</a>
                {{-- </li> --}}
            @elseif ( (isset($value->login) && $value->login == "on") && (isset($value->template_name) && $value->template_name == 'page_url'))
                {{-- <li class="nav-item"> --}}
                    <a class="nav-link block px-4 py-2 text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg transition-all duration-200" target="_blank" href="{{ $value->page_url }}">{{ $value->menubar_page_name }}</a>
                {{-- </li> --}}
            @endif
        @endforeach
    @endif
@endif
