@props(['store_settings', 'pixel_plateforms'])

<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Create New Pixel') }}</x-dialog.title>
    </x-dialog.header>

    <x-form.index action="{{ route('owner.pixel.setting',$store_settings->slug) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate >
        <div class="grid gap-4 py-4">
            <input type="hidden" name="id" id="id" >
            <input type="hidden" name="store_id" id="{{ $store_settings->id }}">
            <div class="grid grid-cols-1 items-center">
                <x-label for="platform" class="mb-1.5">{{ __('Platform') }} <x-required></x-required></x-label>
                <x-select id="platform" name="platform" class="mt-1 block w-full">
                    @foreach ($pixel_plateforms as $key => $plateform)
                        <x-select.option value="{{ $key }}">{{ $plateform }}</x-select.option>
                    @endforeach
                </x-select>
            </div>
            <div class="grid grid-cols-1 items-center">
                <x-label for="pixel_id" class="mb-1.5">{{ __('Pixel Id') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="pixel_id" id="pixel_id" placeholder="{{ __('Enter Pixel Id') }}" class="w-full" required />
            </div>
        </div>
        
        <x-dialog.footer>
            <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
            <x-button.index type="submit">
                {{ __('Create') }}
            </x-button.index>
        </x-dialog.footer>
    </x-form.index>
</x-dialog.content>