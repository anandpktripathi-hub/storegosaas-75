@props(['modules', 'webhook_methods', 'webhook'])

<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Edit Webhook') }}</x-dialog.title>
    </x-dialog.header>

    <x-form.index action="{{ route('webhook.update' , $webhook['id']) }}" method="PUT" enctype="multipart/form-data" class="needs-validation" novalidate >
        <div class="grid gap-4 py-4">
            <div class="grid grid-cols-1 items-center">
                <x-label for="module" class="block text-sm font-medium mb-1.5">{{ __('Module') }} <x-required></x-required></x-label>
                <x-select id="module" name="module" :value="$webhook['module']" class="mt-1 block w-full">
                    @foreach ($modules as $key => $module)
                        <x-select.option value="{{ $key }}">{{ $module }}</x-select.option>
                    @endforeach
                </x-select>
            </div>
            <div class="grid grid-cols-1 items-center">
                <x-label for="webhook_method" class="block text-sm font-medium mb-1.5">{{ __('Method') }} <x-required></x-required></x-label>
                <x-select id="webhook_method" name="webhook_method" :value="$webhook['method']" class="mt-1 block w-full">
                    @foreach ($webhook_methods as $key => $method)
                        <x-select.option value="{{ $key }}">{{ $method }}</x-select.option>
                    @endforeach
                </x-select>
            </div>
            <div class="grid grid-cols-1 items-center">
                <x-label for="webhook_url" class="block text-sm font-medium mb-1.5">{{ __('Url') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="webhook_url" id="webhook_url" value="{{ $webhook['url'] }}" placeholder="{{ __('Enter Url') }}" class="w-full" required />
            </div>
        </div>
        
        <x-dialog.footer>
            <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
            <x-button.index type="submit">
                {{ __('Update') }}
            </x-button.index>
        </x-dialog.footer>
    </x-form.index>
</x-dialog.content>
