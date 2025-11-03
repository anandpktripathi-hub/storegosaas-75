@extends('layouts-1.admin')

@php
    $pageTitle = __('Landing Page');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Landing Page'), 'active' => true]
    ];

    $settings = \Modules\LandingPage\Entities\LandingPageSetting::settings();
    $page_image = \App\Models\Utility::get_file('uploads/landing_page_image');
@endphp

@push('script-page')
    <script>
        $(document).ready(function () {
            // Handle all radio changes for template_name
            $(document).on('click', 'button[id="page_content"], button[id="page_url"], .page_content, .page_url', function () {
                
                const $wrapper = $(this).closest('.template-page-toggle');

                // Get value from the Alpine x-data variable if set
                let selected = 'page_content';
                const forAttr = $(this).attr('id') || $(this).attr('for');

                if (forAttr === 'page_url') {
                    selected = 'page_url';
                }

                const $pageContent = $wrapper.find('.page_content_field');
                const $pageUrl = $wrapper.find('.page_url_field');

                if (selected === 'page_content') {
                    $pageContent.removeClass('hidden');
                    $pageUrl.addClass('hidden');
                } else {
                    $pageContent.addClass('hidden');
                    $pageUrl.removeClass('hidden');
                }
            });

            // Initialize visible section based on Alpine's selectedValue
            $('.template-page-toggle').each(function () {
                const $wrapper = $(this);

                let selected = 'page_content'; // default
                const radio = $wrapper.find('input[name="template_name"]');
                if (radio.length && radio.val() === 'page_url') {
                    selected = 'page_url';
                }

                const $pageContent = $wrapper.find('.page_content_field');
                const $pageUrl = $wrapper.find('.page_url_field');

                if (selected === 'page_content') {
                    $pageContent.removeClass('hidden');
                    $pageUrl.addClass('hidden');
                } else {
                    $pageContent.addClass('hidden');
                    $pageUrl.removeClass('hidden');
                }
            });
        });
        // $(document).ready(function() {
        //     $('input[name="template_name"][id="page_content"]').prop('checked', true);
        //     $('input[name="template_name"]').change(function() {
        //         var radioValue = $('input[name="template_name"]:checked').val();
        //         var page_content = $('.page_content');
        //         if (radioValue === "page_content") {
        //             $('.page_content').removeClass('d-none');
        //             $('.page_url').addClass('d-none');
        //         } else {
        //             $('.page_content').addClass('d-none');
        //             $('.page_url').removeClass('d-none');
        //         }
        //     });
        // });
    </script>
@endpush
@section('content')
    <div class="flex flex-col lg:flex-row gap-6">

        @include('landingpage::layouts.tab')

        <div class="flex-1 space-y-8">
            <x-card>
                <x-form.index action="{{ route('custom_store') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <x-card.header>
                        <div class="flex flex-col flex-row justify-between items-center w-full">
                            <x-card.title>{{ __('Custom Page') }}</x-card.title>
                        </div>
                    </x-card.header>
            
                    <x-card.content>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="col-span-1">
                                <x-label for="site_logo" class="block text-sm font-medium mb-1.5">
                                    {{ __('Site Logo') }}
                                </x-label>
                                @php
                                    $previewImage = $settings['site_logo']
                                        ? $page_image . '/' . $settings['site_logo']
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
                                            <input type="file" name="site_logo" id="site_logo" class="hidden"
                                                @change="
                                                    const file = $event.target.files[0];
                                                    if (file) {
                                                        previewUrl = URL.createObjectURL(file);
                                                    }
                                                ">
                                            <x-button.index type="button" variant="outline" size="sm"
                                                @click="document.getElementById('site_logo').click()">
                                                {{ __('Choose File') }}
                                            </x-button.index>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <x-label for="site_description" class="mb-1.5">{{ __('Site Description') }}</x-label>
                                <x-input.input type="text" name="site_description" id="site_description" :value="$settings['site_description'] ?? ''" placeholder="{{ __('Enter Site Description') }}" />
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
                        <x-card.title>{{ __('Menu Bar') }}</x-card.title>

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
                                @component('landingpage::landingpage.menubar.create', [])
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
                                @if (is_array($pages) || is_object($pages))
                                    @php
                                        $no = 1;
                                    @endphp
                                    @forelse($pages as $key => $page)
                                        <tr>
                                            <td class="px-4 py-3">{{( $no++ )}}</td>
                                            <td class="px-4 py-3">{{ $page['menubar_page_name'] }}</td>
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
                                                        @component('landingpage::landingpage.menubar.edit', ['key' => $key, 'page' => $page, 'page_image' => $page_image])
                                                        @endcomponent
                                                    </x-dialog>

                                                    @if($page['page_slug'] != 'terms_and_conditions' && $page['page_slug'] != 'about_us' && $page['page_slug'] != 'privacy_policy')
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
                                                                    {{ __('Are you sure you want to delete this custom page? This action cannot be undone.') }}
                                                                </div>
                                                                <x-dialog.footer>
                                                                    <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
                                                                    <form method="POST" action="{{ route('custom_page.destroy', $key) }}" id="delete-form-{{ $key }}">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <x-button.index type="submit" variant="destructive">{{ __('Yes, Delete') }}</x-button.index>
                                                                    </form>
                                                                </x-dialog.footer>
                                                            </x-dialog.content>
                                                        </x-dialog>
                                                    @endif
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
