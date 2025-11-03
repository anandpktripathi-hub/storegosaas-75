@extends('layouts-1.admin')

@php
    $pageTitle = __('Landing Page');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Landing Page'), 'active' => true]
    ];

    $settings = \Modules\LandingPage\Entities\LandingPageSetting::settings();
    $logo = \App\Models\Utility::get_file('uploads/landing_page_image');
@endphp

@section('content')
    <div class="flex flex-col lg:flex-row gap-6">

        @include('landingpage::layouts.tab')

        <div class="flex-1 space-y-8">
            <x-card>
                <x-form.index action="{{ route('homesection.store') }}" id="imageUploadForm" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <x-card.header>
                        <div class="flex flex-col flex-row justify-between items-center w-full">
                            <x-card.title>{{ __('Feature') }}</x-card.title>
                        </div>
                    </x-card.header>
            
                    <x-card.content>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-label for="home_offer_text" class="mb-1.5">{{ __('Offer Text') }}</x-label>
                                <x-input.input type="text" name="home_offer_text" id="home_offer_text" :value="$settings['home_offer_text'] ?? ''" placeholder="{{ __('Enter Offer Text') }}" />
                            </div>
                            <div>
                                <x-label for="home_title" class="mb-1.5">{{ __('Title') }}</x-label>
                                <x-input.input type="text" name="home_title" id="home_title" :value="$settings['home_title'] ?? ''" placeholder="{{ __('Enter Title') }}" />
                            </div>
                            <div>
                                <x-label for="home_heading" class="mb-1.5">{{ __('Heading') }}</x-label>
                                <x-input.input type="text" name="home_heading" id="home_heading" :value="$settings['home_heading'] ?? ''" placeholder="{{ __('Enter Heading') }}" />
                            </div>
                            <div>
                                <x-label for="home_trusted_by" class="mb-1.5">{{ __('Trusted by') }}</x-label>
                                <x-input.input type="text" name="home_trusted_by" id="home_trusted_by" :value="$settings['home_trusted_by'] ?? ''" placeholder="{{ __('Enter Trusted by') }}" />
                            </div>
                        </div>
                        <div class="grid grid-cols-1 gap-6 mt-6">
                            <div>
                                <x-label for="home_description" class="mb-1.5">{{ __('Description') }}</x-label>
                                <x-input.input type="text" name="home_description" id="home_description" :value="$settings['home_description'] ?? ''" placeholder="{{ __('Enter Description') }}" />
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                            <div>
                                <x-label for="home_live_demo_link" class="mb-1.5">{{ __('Live Demo Link') }}</x-label>
                                <x-input.input type="text" name="home_live_demo_link" id="home_live_demo_link" :value="$settings['home_live_demo_link'] ?? ''" placeholder="{{ __('Enter Live Demo Link') }}" />
                            </div>
                            <div>
                                <x-label for="home_buy_now_link" class="mb-1.5">{{ __('Buy Now Link') }}</x-label>
                                <x-input.input type="text" name="home_buy_now_link" id="home_buy_now_link" :value="$settings['home_buy_now_link'] ?? ''" placeholder="{{ __('Enter Buy Now Link') }}" />
                            </div>
                            <div>
                                <x-label for="home_banner" class="block text-sm font-medium mb-1.5">
                                    {{ __('Logo') }}
                                </x-label>
                                @php
                                    $previewImage = $settings['home_banner']
                                        ? $logo . '/' . $settings['home_banner']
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
                                            <input type="file" name="home_banner" id="home_banner" class="hidden"
                                                @change="
                                                    const file = $event.target.files[0];
                                                    if (file) {
                                                        previewUrl = URL.createObjectURL(file);
                                                    }
                                                ">
                                            <x-button.index type="button" variant="outline" size="sm"
                                                @click="document.getElementById('home_banner').click()">
                                                {{ __('Choose File') }}
                                            </x-button.index>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <x-repeater.file-preview 
                                    name="home_logo"
                                    label="Home Logo"
                                    :items="collect(explode(',', $settings['home_logo']))->filter()->map(fn($f) => ['home_logo' => $f, '_id' => Str::uuid()])->values()"
                                    :fields="[
                                        [
                                            'name' => 'home_logo',
                                            'label' => __('Upload Home Logo'),
                                            'type' => 'file',
                                            'accept' => 'image/*',
                                            'preview_base' => $logo
                                        ]
                                    ]"
                                />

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
        </div>
    </div>
@endsection

{{-- @props([
    'name',
    'label' => null,
    'items' => [],
    'fields' => [],
])

<div
    x-data="repeaterComponent({{ json_encode($items) }})"
>
    @if($label)
        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $label }}</label>
    @endif

    <div class="space-y-4">
        <template x-for="(item, index) in items" :key="index">
            <div class="p-4 border rounded-md bg-gray-50">
                <div class="grid grid-cols-1 md:grid-cols-{{ count($fields) }} gap-4">
                    @foreach($fields as $field)
                        <div
                            x-data="{
                                previewUrl: null,
                                inputId: '{{ $name }}_' + index + '_{{ $field['name'] }}_' + Math.random().toString(36).substring(2, 8),
                                init() {
                                    if (item['{{ $field['name'] }}']) {
                                        this.previewUrl = '{{ $field['preview_base'] ?? '' }}/' + item['{{ $field['name'] }}'];
                                    }
                                }
                            }"
                            x-init="init()"
                        >
                            @if($field['type'] === 'text')
                                <label class="block text-sm font-medium mb-1">{{ $field['label'] ?? '' }}</label>
                                <input
                                    type="text"
                                    class="w-full border rounded px-3 py-2 text-sm"
                                    x-model="item['{{ $field['name'] }}']"
                                    :name="`{{ $name }}[${index}][{{ $field['name'] }}]`"
                                    placeholder="{{ $field['placeholder'] ?? '' }}"
                                />
                            @elseif($field['type'] === 'select')
                                <label class="block text-sm font-medium mb-1">{{ $field['label'] ?? '' }}</label>
                                <select
                                    class="w-full border rounded px-3 py-2 text-sm"
                                    x-model="item['{{ $field['name'] }}']"
                                    :name="`{{ $name }}[${index}][{{ $field['name'] }}]`"
                                >
                                    @foreach($field['options'] ?? [] as $optionValue => $optionLabel)
                                        <option value="{{ $optionValue }}">{{ $optionLabel }}</option>
                                    @endforeach
                                </select>
                            @elseif($field['type'] === 'file')
                                <label class="block text-sm font-medium mb-1">{{ $field['label'] ?? '' }}</label>
                                <div class="flex items-center gap-4">
                                    <!-- Preview Box -->
                                    <div class="w-20 h-20 flex items-center justify-center border rounded overflow-hidden bg-gray-100">
                                        <template x-if="previewUrl">
                                            <img
                                                :src="previewUrl"
                                                alt="preview"
                                                class="object-contain h-full w-full"
                                            />
                                        </template>
                                        <template x-if="!previewUrl">
                                            <span class="text-xs text-gray-400">No image</span>
                                        </template>
                                    </div>

                                    <!-- Choose File Button -->
                                    <div class="flex-1 space-y-2">
                                        <input
                                            type="file"
                                            class="hidden"
                                            x-bind:id="inputId"
                                            :name="`{{ $name }}[${index}][{{ $field['name'] }}]`"
                                            accept="{{ $field['accept'] ?? '' }}"
                                            @change="const f = $event.target.files[0]; if (f) { previewUrl = URL.createObjectURL(f); item['{{ $field['name'] }}'] = null; }"
                                        />
                                        <x-button.index
                                            type="button"
                                            variant="outline"
                                            size="sm"
                                            x-on:click="document.getElementById(inputId).click()"
                                        >
                                            {{ __('Choose File') }}
                                        </x-button.index>

                                        <!-- Actions -->
                                        <div class="flex gap-2 mt-1" x-show="item['{{ $field['name'] }}']">
                                            <a
                                                :href="'{{ $field['preview_base'] ?? '' }}/' + item['{{ $field['name'] }}']"
                                                download
                                            >
                                                <x-button.index
                                                    type="button"
                                                    variant="outline"
                                                    size="icon"
                                                >
                                                    <x-icons name="download" class="w-4 h-4" />
                                                </x-button.index>
                                            </a>

                                            <x-button.index
                                                type="button"
                                                variant="destructive"
                                                size="icon"
                                                @click="item['{{ $field['name'] }}'] = null; previewUrl = null"
                                            >
                                                <x-icons name="trash" class="w-4 h-4" />
                                            </x-button.index>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <!-- Remove Button -->
                <div class="flex justify-end mt-3">
                    <x-button.index
                        type="button"
                        variant="outline"
                        size="sm"
                        class="text-destructive"
                        @click="remove(index)"
                    >
                        {{ __('Remove') }}
                    </x-button.index>
                </div>
            </div>
        </template>
    </div>

    <!-- Add New Button -->
    <x-button.index
        type="button"
        class="mt-4"
        size="sm"
        @click="add()"
    >
        <x-icons name="plus" class="h-4 w-4 mr-1" />
        {{ __('Add Item') }}
    </x-button.index>

    <!-- Hidden input for deleted images -->
    <input type="hidden" name="deleted_images" id="deletedImages" />
</div>

<!-- Alpine Component Script -->
<script>
    function repeaterComponent(initialItems = []) {
        return {
            items: initialItems,
            deletedImages: [],
            add() {
                this.items.push({});
            },
            remove(index) {
                if (confirm('Are you sure you want to delete this item?')) {
                    const item = this.items[index];
                    if (item && item.file) {
                        this.deletedImages.push(item.file);
                        this.updateDeletedInput();
                    }
                    this.items.splice(index, 1);
                }
            },
            updateDeletedInput() {
                const input = document.getElementById('deletedImages');
                if (input) {
                    input.value = this.deletedImages.join(',');
                }
            }
        }
    }
</script> --}}
