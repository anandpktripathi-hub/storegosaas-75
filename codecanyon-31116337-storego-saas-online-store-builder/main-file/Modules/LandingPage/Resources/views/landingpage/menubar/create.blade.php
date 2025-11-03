<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Create New Page') }}</x-dialog.title>
    </x-dialog.header>

    <x-form.index action="{{ route('custom_page.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 py-4 template-page-toggle">
            <div class="grid grid-cols-1">
                <x-label for="menubar_page_name" class="block text-sm font-medium mb-1.5">{{ __('Page Name') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="menubar_page_name" id="menubar_page_name" value="" placeholder="{{ __('Enter Page Name') }}" class="w-full" required />
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2">
                <x-radio.index name="template_name" value="page_content" class="flex flex-row space-y-0 space-x-4">
                    <x-radio.item value="page_content" id="page_content" class="page_content" data-name="page_content">{{ __('Page Content') }}</x-radio.item>
                    <x-radio.item value="page_url" id="page_url" class="page_url" data-name="page_url">{{ __('Page URL') }}</x-radio.item>
                </x-radio.index>
            </div>
            <div class="grid grid-cols-1 page_url_field hidden">
                <x-label for="page_url" class="block text-sm font-medium mb-1.5">{{ __('Page URL') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="page_url" id="page_url" value="" placeholder="{{ __('Enter Page URL') }}" class="w-full" required />
            </div>
            <div class="grid grid-cols-1 page_content_field">
                <x-summernote name="menubar_page_contant" id="menubar_page_contant" label="{{ __('Page Content') }}" placeholder="{{ __('Enter Page Content') }}" />
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3">
                <div class="flex items-between gap-2">
                    <x-switch name="header" id="header" :checked="false" class="" />
                    <x-label for="header" class="block text-sm font-medium mb-1.5">{{ __('Header') }}</x-label>
                </div>
                <div class="flex items-between gap-2">
                    <x-switch name="footer" id="footer" :checked="false" class="" />
                    <x-label for="footer" class="block text-sm font-medium mb-1.5">{{ __('Footer') }}</x-label>
                </div>
                <div class="flex items-between gap-2">
                    <x-switch name="login" id="login" :checked="false" class="" />
                    <x-label for="login" class="block text-sm font-medium mb-1.5">{{ __('Login') }}</x-label>
                </div>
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
