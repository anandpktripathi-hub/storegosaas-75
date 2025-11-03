@props(['objUser', 'paidAmount'])

<x-dialog.content>
    <x-dialog.header>
        <x-dialog.title>{{ __('Send Request') }}</x-dialog.title>
        {{-- <x-dialog.description>
            Make changes to user information here. Click save when you're done.
        </x-dialog.description> --}}
    </x-dialog.header>

    <x-form.index action="{{ route('request.amount.store', $objUser->id) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid grid-cols-1 gap-x-6 gap-y-5">
            <div class="col-span-1">
                <x-label for="request_amount" class="block text-sm font-medium mb-1.5">{{ __('Request Amount') }} <x-required></x-required></x-label>
                <x-input.input type="number" name="request_amount" id="request_amount" value="{{ ($objUser->commission_amount != 0) ? ($objUser->commission_amount - $paidAmount) : null }}" placeholder="{{ __('Enter Request Amount') }}" min="0" class="w-full" required />
            </div>
        </div>
        
        <x-dialog.footer>
            <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
            <x-button.index type="submit">
                {{ __('Send') }}
            </x-button.index>
        </x-dialog.footer>
    </x-form.index>
</x-dialog.content>