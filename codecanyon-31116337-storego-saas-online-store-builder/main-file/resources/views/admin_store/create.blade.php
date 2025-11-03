@props(['templateName', 'currantLang'])

<x-dialog.content size="{{\Auth::user()->type == 'super admin' ? 'md' : 'lg'}}" class="{{\Auth::user()->type == 'super admin' ? '' : 'overflow-y-auto h-[900px]'}}">
    <x-dialog.header>
        <x-dialog.title>{{ __('Create New Store') }}</x-dialog.title>
    </x-dialog.header>

<div class="main-form-data">
    @php
        $isSuperAdmin = \Auth::user()->type == 'super admin';
        $hasAccess = ($isSuperAdmin && !empty($settings['chatgpt_key'])) || (!$isSuperAdmin && $plan->enable_chatgpt == 'on');
    @endphp
    <div class="grid grid-cols-1 gap-6">
        @if($hasAccess)
            <div class="grid grid-cols-1 items-center gap-4">
                <div class="flex justify-end">
                    @php
                        $modalId = \Illuminate\Support\Str::uuid(); 
                    @endphp
                    <x-dialog>
                        <x-dialog.trigger>
                            <x-tooltip.index>
                                <x-tooltip.trigger>
                                    <x-button.index type="button" class="generate_data" data-modal-id="{{ $modalId }}">
                                        <x-icons name="ai" class="mr-2" width="14" height="14" />
                                        {{ __('Generate with AI') }}
                                    </x-button.index>
                                </x-tooltip.trigger>
                                <x-tooltip.content>
                                    {{ __('Generate with AI') }}
                                </x-tooltip.content>
                            </x-tooltip.index>
                        </x-dialog.trigger>
                        @component('generate', ['currantLang' => $currantLang, 'templateName' => $templateName, 'modalId' => $modalId])
                        @endcomponent
                    </x-dialog>
                </div>
            </div>
        @endif
    </div>
    <x-form.index action="{{ url('store-resource') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 {{ $hasAccess ? : 'py-4' }}" id="themeModalSection">
            <div class="grid grid-cols-1 items-center">
                <x-label for="store_name" class="block text-sm font-medium mb-1.5">{{ __('Store Name') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="store_name" id="store_name" placeholder="{{ __('Enter Store Name') }}" class="w-full" required />
            </div>
            @if(\Auth::user()->type == 'super admin')
                <div class="grid grid-cols-1 items-center">
                    <x-label for="name" class="block text-sm font-medium mb-1.5">{{ __('Name') }} <x-required></x-required></x-label>
                    <x-input.input type="text" name="name" id="name" placeholder="{{ __('Enter Name') }}" class="w-full" required />
                </div>
                <div class="grid grid-cols-1 items-center">
                    <x-label for="email" class="block text-sm font-medium mb-1.5">{{ __('Email') }} <x-required></x-required></x-label>
                    <x-input.input type="email" name="email" id="email" placeholder="{{ __('Enter Email') }}" class="w-full" required />
                </div>
                <div class="grid grid-cols-2 items-center">
                    <div class="flex justify-between">
                        <x-label for="password_switch" class="block text-sm font-medium mb-1.5">{{ __('Login is enable') }}</x-label>
                        <x-switch name="password_switch" id="password_switch" :checked="false" class="" />
                    </div>
                </div>
                <div class="grid grid-cols-1 items-center ps_div hidden">
                    <x-label for="password" class="block text-sm font-medium mb-1.5">{{ __('Password') }} <x-required></x-required></x-label>
                    <x-input.input type="password" name="password" id="password" placeholder="{{ __('Enter Password') }}" class="w-full" required />
                </div>
            @else

                @php
                    $theme_json = \App\Models\Utility::themeOne();
                    $selectedColor = $store_settings['store_theme'] ?? '';
                @endphp
                <div class="grid grid-cols-1 items-center">
                    <x-label for="store_name" class="block text-sm font-medium mb-1.5">{{ __('Store Theme') }} <x-required></x-required></x-label>
                    <input type="hidden" name="themefile" id="themefile1">
                    <input type="hidden" name="theme_color" id="theme_color" value="{{ $selectedColor }}">
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    @foreach ($theme_json as $key => $colors)
                        @php
                            $isSelected = $store_settings['theme_dir'] == $key;
                        @endphp
                        <div class="col-span-1 border rounded-lg p-3 hover:shadow-md transition-shadow cursor-pointer theme-option {{ $isSelected ? 'ring-2 ring-primary' : '' }}" data-theme="{{ $key }}">
                            <div class="h-48 bg-gray-100 rounded-md mb-3 overflow-hidden group">
                                <img src="{{ asset(Storage::url('uploads/store_theme/' . $key . '/Home.png')) }}" alt="{{ ucfirst($key) }} Theme" class="w-full h-full object-cover object-top {{ $key }}_img transition-all duration-1000 ease-in-out group-hover:object-bottom">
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
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
        
        <x-dialog.footer>
            <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
            <x-button.index type="submit">
                {{ __('Create') }}
            </x-button.index>
        </x-dialog.footer>

    @if(\Auth::user()->type != 'super admin')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                initThemeSelector('themeModalSection');
            });
        </script>
    @endif

    </x-form.index>
</div>
</x-dialog.content>

