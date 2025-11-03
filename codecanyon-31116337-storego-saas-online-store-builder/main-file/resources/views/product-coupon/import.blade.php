@props(['plan', 'templateName', 'currantLang'])

<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Import Product-coupan CSV File') }}</x-dialog.title>
    </x-dialog.header>

    <x-form.index action="{{ route('productcoupon.import') }}" method="POST" id="product-coupon-store" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 py-4">
            <div class="flex justify-between">
                <x-label for="name" class="block text-sm font-medium mb-1.5">{{ __('Download sample customer CSV file') }}</x-label>
                <a href="{{ asset(Storage::url('uploads/sample')).'/sample-productcoupon.xlsx' }}" download>
                    <x-button.index type="button">
                        <x-icons name="download"></x-icons>
                    </x-button.index>
                </a>
            </div>
            <div class="grid grid-cols-1 items-center">
                <x-label for="file" class="block text-sm font-medium mb-1.5">{{ __('Select CSV File') }} <x-required></x-required></x-label>
                <x-file-upload.compact name="file" id="file" data-filename="upload_file" required>
                </x-file-upload.compact>
            </div>
        </div>
        
        <x-dialog.footer>
            <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
            <x-button.index type="submit">
                {{ __('Upload') }}
            </x-button.index>
        </x-dialog.footer>
    </x-form.index>
</x-dialog.content>
