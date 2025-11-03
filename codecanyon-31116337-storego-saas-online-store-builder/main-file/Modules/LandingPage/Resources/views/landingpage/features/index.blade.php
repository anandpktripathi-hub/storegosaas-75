@extends('layouts-1.admin')

@php
    $pageTitle = __('Landing Page');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Landing Page'), 'active' => true]
    ];

    $settings = \Modules\LandingPage\Entities\LandingPageSetting::settings();
    $feature_image = \App\Models\Utility::get_file('uploads/landing_page_image');
@endphp

@section('content')
    <div class="flex flex-col lg:flex-row gap-6">

        @include('landingpage::layouts.tab')

        <div class="flex-1 space-y-8">
            <x-card>
                <x-form.index action="{{ route('features.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <x-card.header>
                        <div class="flex flex-col flex-row justify-between items-center w-full">
                            <x-card.title>{{ __('Feature') }}</x-card.title>
                            
                            <div class="flex justify-center {{ isset($site_settings['SITE_RTL']) && $site_settings['SITE_RTL'] == 'on' ? 'text-start' : 'text-end' }}">
                                <x-switch name="feature_status" id="feature_status" :checked="$settings['feature_status'] == 'on'" />
                            </div>
                        </div>
                    </x-card.header>
            
                    <x-card.content>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="col-span-1">
                                <x-label for="feature_title" class="mb-1.5">{{ __('Title') }}</x-label>
                                <x-input.input type="text" name="feature_title" id="feature_title" :value="$settings['feature_title'] ?? ''" placeholder="{{ __('Enter Title') }}" />
                            </div>
                            <div class="col-span-1">
                                <x-label for="feature_heading" class="mb-1.5">{{ __('Heading') }}</x-label>
                                <x-input.input type="text" name="feature_heading" id="feature_heading" :value="$settings['feature_heading'] ?? ''" placeholder="{{ __('Enter Heading') }}" />
                            </div>
                            <div class="col-span-1">
                                <x-label for="feature_description" class="mb-1.5">{{ __('Description') }}</x-label>
                                <x-input.input type="text" name="feature_description" id="feature_description_data" :value="$settings['feature_description'] ?? ''" placeholder="{{ __('Enter Description') }}" />
                            </div>
                            <div class="col-span-1">
                                <x-label for="feature_buy_now_link" class="mb-1.5">{{ __('Buy Now Link') }}</x-label>
                                <x-input.input type="text" name="feature_buy_now_link" id="feature_buy_now_link" :value="$settings['feature_buy_now_link'] ?? ''" placeholder="{{ __('Enter Buy Now Link') }}" />
                            </div>
                        </div>
            
                        <div class="mt-8 flex justify-end">
                            <x-button.index type="submit" class="px-6">
                                {{ __('Save Changes') }}
                            </x-button.index>
                        </div>
                    </x-card.content>
                </x-form.index>
            </x-card>

            <x-card>
                <x-card.header>
                    <div class="flex flex-col flex-row justify-between items-center w-full">
                        <x-card.title>{{ __('Feature List') }}</x-card.title>

                        <div class="flex justify-center">
                            <x-dialog>
                                <x-dialog.trigger>
                                    <x-tooltip.index>
                                        <x-tooltip.trigger>
                                            <x-button.index class="flex-1">
                                                <x-icons name="plus" class="" width="14" height="14" />
                                            </x-button.index>
                                        </x-tooltip.trigger>
                                        <x-tooltip.content>
                                            {{ __('Create') }}
                                        </x-tooltip.content>
                                    </x-tooltip.index>
                                </x-dialog.trigger>
                                @component('landingpage::landingpage.features.create', [])
                                @endcomponent
                            </x-dialog>
                        </div>
                    </div>
                </x-card.header>
        
                <x-card.content>
                    <div class="border rounded-md overflow-auto shadow-sm">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-muted/50">
                                    <th class="px-4 py-3 text-left font-medium">{{ __('No') }}</th>
                                    <th class="px-4 py-3 text-left font-medium">{{ __('Name') }}</th>
                                    <th class="px-4 py-3 text-left font-medium">{{ __('Action') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @if (is_array($feature_of_features) || is_object($feature_of_features))
                                    @php
                                        $ff_no = 1;
                                    @endphp
                                    @forelse($feature_of_features as $key => $feature)
                                        <tr>
                                            <td class="px-4 py-3">{{( $ff_no++ )}}</td>
                                            <td class="px-4 py-3">{{ $feature['feature_heading'] }}</td>
                                            <td class="px-4 py-3">
                                                <div class="flex justify-start gap-2">
                                                    <x-dialog>
                                                        <x-dialog.trigger>
                                                            <x-tooltip.index>
                                                                <x-tooltip.trigger>
                                                                    <x-button.index size="sm">
                                                                        <x-icons name="pencil" class="w-4 h-4" />
                                                                    </x-button.index>
                                                                </x-tooltip.trigger>
                                                                <x-tooltip.content>
                                                                    {{ __('Edit') }}
                                                                </x-tooltip.content>
                                                            </x-tooltip.index>
                                                        </x-dialog.trigger>
                                                        @component('landingpage::landingpage.features.edit', ['key' => $key, 'feature' => $feature, 'feature_image' => $feature_image])
                                                        @endcomponent
                                                    </x-dialog>

                                                    <x-dialog>
                                                        <x-dialog.trigger>
                                                            <x-tooltip.index>
                                                                <x-tooltip.trigger>
                                                                    <x-button.index type="button" variant="destructive" size="sm">
                                                                        <x-icons name="trash" class="w-4 h-4" />
                                                                    </x-button.index>
                                                                </x-tooltip.trigger>
                                                                <x-tooltip.content>{{ __('Delete') }}</x-tooltip.content>
                                                            </x-tooltip.index>
                                                        </x-dialog.trigger>
                                                        <x-dialog.content>
                                                            <x-dialog.header>
                                                                <x-dialog.title>{{ __('Confirm Deletion') }}</x-dialog.title>
                                                            </x-dialog.header>
                                                            <div class="py-4">
                                                                {{ __('Are you sure you want to delete this feature? This action cannot be undone.') }}
                                                            </div>
                                                            <x-dialog.footer>
                                                                <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
                                                                <form method="POST" action="{{ route('feature_delete', $key) }}" id="delete-form-{{ $key }}">
                                                                    @csrf
                                                                    @method('GET')
                                                                    <x-button.index type="submit" variant="destructive">{{ __('Yes, Delete') }}</x-button.index>
                                                                </form>
                                                            </x-dialog.footer>
                                                        </x-dialog.content>
                                                    </x-dialog>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="p-4 text-center text-muted-foreground">
                                                {{ __('No records found') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                @endif
                            </tbody>
                        </table>
                    </div>
                </x-card.content>
            </x-card>

            <x-card>
                <x-form.index action="{{ route('feature_highlight_create') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <x-card.header>
                        <div class="flex flex-col flex-row justify-between items-center w-full">
                            <x-card.title>{{ __('Feature') }}</x-card.title>
                        </div>
                    </x-card.header>
            
                    <x-card.content>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="col-span-1">
                                <x-label for="highlight_feature_heading" class="mb-1.5">{{ __('Heading') }}</x-label>
                                <x-input.input type="text" name="highlight_feature_heading" id="highlight_feature_heading" :value="$settings['highlight_feature_heading'] ?? ''" placeholder="{{ __('Enter Heading') }}" />
                            </div>
                            <div class="col-span-1">
                                <x-label for="highlight_feature_description" class="mb-1.5">{{ __('Description') }}</x-label>
                                <x-input.input type="text" name="highlight_feature_description" id="highlight_feature_description_data" :value="$settings['highlight_feature_description'] ?? ''" placeholder="{{ __('Enter Description') }}" />
                            </div>
                            <div class="col-span-1 md:col-span-2">
                                <x-label for="highlight_feature_image" class="block text-sm font-medium mb-1.5">
                                    {{ __('Logo') }}
                                </x-label>
                                @php
                                    $previewImage = $settings['highlight_feature_image']
                                        ? $feature_image . '/' . $settings['highlight_feature_image']
                                        : null;
                                @endphp
                                <div x-data="{ previewUrl: @js($previewImage) }">
                                    <div class="flex flex-wrap items-center gap-4 mb-2">
                                        <div class="size-40 rounded-md border flex items-center justify-center bg-muted overflow-hidden">
                                            <a :href="previewUrl" target="_blank">
                                                <img :src="previewUrl" alt="Logo Preview" class="max-h-40 max-w-full object-contain p-1" x-show="previewUrl">
                                            </a>
                                        </div>
                                        <div class="flex-1">
                                            <input type="file" name="highlight_feature_image" id="highlight_feature_image" class="hidden"
                                                @change="
                                                    const file = $event.target.files[0];
                                                    if (file) {
                                                        previewUrl = URL.createObjectURL(file);
                                                    }
                                                ">
                                            <x-button.index type="button" variant="outline" size="sm"
                                                @click="document.getElementById('highlight_feature_image').click()">
                                                {{ __('Choose File') }}
                                            </x-button.index>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
            
                        <div class="mt-8 flex justify-end">
                            <x-button.index type="submit" class="px-6">
                                {{ __('Save Changes') }}
                            </x-button.index>
                        </div>
                    </x-card.content>
                </x-form.index>
            </x-card>

            <x-card>
                <x-card.header>
                    <div class="flex flex-col flex-row justify-between items-center w-full">
                        <x-card.title>{{ __('Feature Block') }}</x-card.title>

                        <div class="flex justify-center">
                            <x-dialog>
                                <x-dialog.trigger>
                                    <x-tooltip.index>
                                        <x-tooltip.trigger>
                                            <x-button.index class="flex-1">
                                                <x-icons name="plus" class="" width="14" height="14" />
                                            </x-button.index>
                                        </x-tooltip.trigger>
                                        <x-tooltip.content>
                                            {{ __('Create') }}
                                        </x-tooltip.content>
                                    </x-tooltip.index>
                                </x-dialog.trigger>
                                @component('landingpage::landingpage.features.features_create', [])
                                @endcomponent
                            </x-dialog>
                        </div>
                    </div>
                </x-card.header>
        
                <x-card.content>
                    <div class="border rounded-md overflow-auto shadow-sm">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-muted/50">
                                    <th class="px-4 py-3 text-left font-medium">{{ __('No') }}</th>
                                    <th class="px-4 py-3 text-left font-medium">{{ __('Name') }}</th>
                                    <th class="px-4 py-3 text-left font-medium">{{ __('Action') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @if (is_array($other_features) || is_object($other_features))
                                    @php
                                        $no = 1;
                                    @endphp
                                    @forelse($other_features as $key => $other_feature)
                                        <tr>
                                            <td class="px-4 py-3">{{( $no++ )}}</td>
                                            <td class="px-4 py-3">{{ $other_feature['other_features_heading'] }}</td>
                                            <td class="px-4 py-3">
                                                <div class="flex justify-start gap-2">
                                                    <x-dialog>
                                                        <x-dialog.trigger>
                                                            <x-tooltip.index>
                                                                <x-tooltip.trigger>
                                                                    <x-button.index size="sm">
                                                                        <x-icons name="pencil" class="w-4 h-4" />
                                                                    </x-button.index>
                                                                </x-tooltip.trigger>
                                                                <x-tooltip.content>
                                                                    {{ __('Edit') }}
                                                                </x-tooltip.content>
                                                            </x-tooltip.index>
                                                        </x-dialog.trigger>
                                                        @component('landingpage::landingpage.features.features_edit', ['key' => $key, 'other_feature' => $other_feature, 'feature_image' => $feature_image])
                                                        @endcomponent
                                                    </x-dialog>

                                                    <x-dialog>
                                                        <x-dialog.trigger>
                                                            <x-tooltip.index>
                                                                <x-tooltip.trigger>
                                                                    <x-button.index type="button" variant="destructive" size="sm">
                                                                        <x-icons name="trash" class="w-4 h-4" />
                                                                    </x-button.index>
                                                                </x-tooltip.trigger>
                                                                <x-tooltip.content>{{ __('Delete') }}</x-tooltip.content>
                                                            </x-tooltip.index>
                                                        </x-dialog.trigger>
                                                        <x-dialog.content>
                                                            <x-dialog.header>
                                                                <x-dialog.title>{{ __('Confirm Deletion') }}</x-dialog.title>
                                                            </x-dialog.header>
                                                            <div class="py-4">
                                                                {{ __('Are you sure you want to delete this feature block? This action cannot be undone.') }}
                                                            </div>
                                                            <x-dialog.footer>
                                                                <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
                                                                <form method="POST" action="{{ route('features_delete', $key) }}" id="delete-form-{{ $key }}">
                                                                    @csrf
                                                                    @method('GET')
                                                                    <x-button.index type="submit" variant="destructive">{{ __('Yes, Delete') }}</x-button.index>
                                                                </form>
                                                            </x-dialog.footer>
                                                        </x-dialog.content>
                                                    </x-dialog>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="p-4 text-center text-muted-foreground">
                                                {{ __('No records found') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                @endif
                            </tbody>
                        </table>
                    </div>
                </x-card.content>
            </x-card>
        </div>
    </div>
@endsection
