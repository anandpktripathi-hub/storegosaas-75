<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Create Subscriber') }}</x-dialog.title>
    </x-dialog.header>

    <x-form.index action="{{ url('subscriptions') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 py-4">
            <div class="grid grid-cols-1 items-center">
                <x-label for="email" class="block text-sm font-medium mb-1.5">{{ __('Email') }} <x-required></x-required></x-label>
                <x-input.input type="email" name="email" id="email" value="" placeholder="{{ __('Enter Email') }}" class="w-full" required />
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
