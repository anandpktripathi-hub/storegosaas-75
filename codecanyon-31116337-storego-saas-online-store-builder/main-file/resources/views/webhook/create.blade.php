@props(['modules', 'webhook_methods'])

<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Create New Webhook') }}</x-dialog.title>
    </x-dialog.header>

    <x-form.index action="{{ route('webhook.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate >
        <div class="grid gap-4 py-4">
            <div class="grid grid-cols-1 items-center">
                <x-label for="module" class="mb-1.5">{{ __('Module') }} <x-required></x-required></x-label>
                <x-select id="module" name="module" class="mt-1 block w-full">
                    @foreach ($modules as $key => $module)
                        <x-select.option value="{{ $key }}">{{ $module }}</x-select.option>
                    @endforeach
                </x-select>
            </div>
            <div class="grid grid-cols-1 items-center">
                <x-label for="webhook_method" class="mb-1.5">{{ __('Method') }} <x-required></x-required></x-label>
                <x-select id="webhook_method" name="webhook_method" class="mt-1 block w-full">
                    @foreach ($webhook_methods as $key => $method)
                        <x-select.option value="{{ $key }}">{{ $method }}</x-select.option>
                    @endforeach
                </x-select>
            </div>
            <div class="grid grid-cols-1 items-center">
                <x-label for="webhook_url" class="mb-1.5">{{ __('Url') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="webhook_url" id="webhook_url" placeholder="{{ __('Enter Url') }}" class="w-full" required />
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
