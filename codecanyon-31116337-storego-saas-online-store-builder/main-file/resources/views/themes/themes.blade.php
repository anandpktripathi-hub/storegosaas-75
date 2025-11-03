@extends('layouts-1.admin')

@php
    $pageTitle = __('Manage Themes');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Manage Themes'), 'active' => true]
    ];
@endphp

@section('page-buttons')
@endsection

@section('content')
    <div class="themes-main-sec" id="themes-main-sec">
        <x-form.index action="{{ route('store.changetheme', $store_settings->id) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
            @php
                $selectedColor = $store_settings['store_theme'] ?? '';
            @endphp
            <div class="grid grid-cols-1 items-center">
                <div class="flex justify-between">
                    <x-label for="store_name" class="block !text-lg font-medium mb-1.5">{{ __('Themes') }}</x-label>
                    <x-tooltip.index>
                        <x-tooltip.trigger>
                            <x-button.index type="submit">
                                <x-icons name="check-circle" class="w-4 h-4" />
                                {{ __('Save Changes') }}
                            </x-button.index>
                        </x-tooltip.trigger>
                        <x-tooltip.content>
                            {{ __('Save Changes') }}
                        </x-tooltip.content>
                    </x-tooltip.index>
                </div>
                <input type="hidden" name="themefile" id="themefile1">
                <input type="hidden" name="theme_color" id="theme_color" value="{{ $selectedColor }}">
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-6">
                @foreach ($theme_json as $key => $colors)
                    @php
                        $isSelected = $store_settings['theme_dir'] == $key;
                    @endphp
                    <div class="col-span-1 border rounded-lg p-4 hover:shadow-md transition-shadow cursor-pointer theme-option {{ $isSelected ? 'ring-2 ring-primary' : '' }}" data-theme="{{ $key }}">
                        <div class="h-50 bg-gray-100 rounded-md mb-3 overflow-hidden group">
                            <img src="{{ asset(Storage::url('uploads/store_theme/' . $key . '/Home.png')) }}" alt="{{ ucfirst($key) }} Theme" class="w-full h-full object-cover object-top {{ $key }}_img transition-all duration-2000 ease-in-out group-hover:object-bottom">
                        </div>
                        <div class="flex items-center justify-between">
                            <h3 class="font-medium capitalize">{{ ucfirst($key) }}</h3>
                            <div class="flex items-center">
                                <input type="radio" name="theme_dir" id="theme_{{ $key }}" value="{{ $key }}" class="sr-only theme-radio" {{ $isSelected ? 'checked' : '' }}>
                                <div class="size-5 rounded-full border flex items-center justify-center theme-check {{ $isSelected ? 'bg-primary text-white border-primary' : '' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <label for="theme_color" class="block text-sm font-medium mb-1.5">{{ __('Select Color') }}</label>
                            <div class="flex justify-between">
                            <div class="flex flex-wrap gap-2">
                                @foreach ($colors as $css => $val)
                                    <button type="button" class="theme-color-preset size-7 rounded-full border-1 shadow-sm {{ $selectedColor == $css && $isSelected ? 'ring-2 ring-primary/30 ring-offset-2 ring-offset-white border-primary' : 'border-transparent' }}"
                                        style="background-color: #{{ $val['color'] }}"
                                        data-color="{{ $css }}"
                                        data-imgpath="{{ $val['img_path'] }}"
                                        data-theme="{{ $key }}">
                                    </button>
                                @endforeach
                            </div>
                            <div>
                                @can('Edit Themes')
                                    @if (isset($store_settings['theme_dir']) && $store_settings['theme_dir'] == $key)
                                        <x-tooltip.index>
                                            <x-tooltip.trigger>
                                                <a href="{{ route('store.editproducts', [$store_settings->slug, $key]) }}" id="button-addon2">
                                                    <x-button.index type="button" size="sm">
                                                        <x-icons name="pencil" class="w-4 h-4" />
                                                        {{ __('Edit') }}
                                                    </x-button.index>
                                                </a>
                                            </x-tooltip.trigger>
                                            <x-tooltip.content>
                                                {{ __('Edit') }}
                                            </x-tooltip.content>
                                        </x-tooltip.index>
                                    @endif
                                @endcan
                            </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </x-form.index>
    </div>
@endsection

@push('script-page')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            initThemeSelector('themes-main-sec');
        });
    </script>
@endpush
