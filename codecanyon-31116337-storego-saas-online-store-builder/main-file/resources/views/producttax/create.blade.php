<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Create New Product Tax') }}</x-dialog.title>
    </x-dialog.header>

    <x-form.index action="{{ url('product_tax') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 py-4">
            <div class="grid grid-cols-1 items-center">
                <x-label for="tax_name" class="block text-sm font-medium mb-1.5">{{ __('Tax Name') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="tax_name" id="tax_name" value="" placeholder="{{ __('Enter Tax Name') }}" class="w-full" required />
            </div>

            <div class="grid grid-cols-1 items-center">
                <x-label for="rate" class="block text-sm font-medium mb-1.5">{{ __('Rate').__(' (%)') }} <x-required></x-required></x-label>
                <x-input.input type="number" name="rate" id="rate" value="" min="0" placeholder="{{ __('Enter Rate') }}" class="w-full" required />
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
