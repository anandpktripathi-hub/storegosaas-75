@extends('layouts-1.admin')

@php
    $pageTitle = __('Landing Page');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Landing Page'), 'active' => true]
    ];

    $settings = \Modules\LandingPage\Entities\LandingPageSetting::settings();
    $screenshot_image = \App\Models\Utility::get_file('uploads/landing_page_image');
@endphp

@section('content')
    <div class="flex flex-col lg:flex-row gap-6">

        @include('landingpage::layouts.tab')

        <div class="flex-1 space-y-8">
            <x-card>
                <x-form.index action="{{ route('screenshots.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <x-card.header>
                        <div class="flex flex-col flex-row justify-between items-center w-full">
                            <x-card.title>{{ __('Screenshots') }}</x-card.title>
                            
                            <div class="flex justify-center {{ isset($site_settings['SITE_RTL']) && $site_settings['SITE_RTL'] == 'on' ? 'text-start' : 'text-end' }}">
                                <x-switch name="screenshots_status" id="screenshots_status" :checked="$settings['screenshots_status'] == 'on'" />
                            </div>
                        </div>
                    </x-card.header>
            
                    <x-card.content>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="col-span-1">
                                <x-label for="screenshots_heading" class="mb-1.5">{{ __('Heading') }}</x-label>
                                <x-input.input type="text" name="screenshots_heading" id="screenshots_heading" :value="$settings['screenshots_heading'] ?? ''" placeholder="{{ __('Enter Heading') }}" />
                            </div>
                            <div class="col-span-1">
                                <x-label for="screenshots_description" class="mb-1.5">{{ __('Description') }}</x-label>
                                <x-input.input type="text" name="screenshots_description" id="screenshots_description" :value="$settings['screenshots_description'] ?? ''" placeholder="{{ __('Enter Description') }}" />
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
                        <x-card.title>{{ __('Screenshot List') }}</x-card.title>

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
                                @component('landingpage::landingpage.screenshots.create', [])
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
                                @if (is_array($screenshots) || is_object($screenshots))
                                    @php
                                        $no = 1;
                                    @endphp
                                    @forelse($screenshots as $key => $screenshot)
                                        <tr>
                                            <td class="px-4 py-3">{{( $no++ )}}</td>
                                            <td class="px-4 py-3">{{ $screenshot['screenshots_heading'] }}</td>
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
                                                        @component('landingpage::landingpage.screenshots.edit', ['key' => $key, 'screenshot' => $screenshot, 'screenshot_image' => $screenshot_image])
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
                                                                {{ __('Are you sure you want to delete this screenshot? This action cannot be undone.') }}
                                                            </div>
                                                            <x-dialog.footer>
                                                                <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
                                                                <form method="POST" action="{{ route('screenshots_delete', $key) }}" id="delete-form-{{ $key }}">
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
