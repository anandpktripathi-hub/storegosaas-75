<div class="flex items-center justify-start gap-2">
    @can('Edit Product category')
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
            @component('product_category.edit', ['product_category' => $product_category, 'product_category_image' => $product_category_image, 'plan' => $plan, 'templateName' => $templateName, 'currantLang' => $currantLang])
            @endcomponent
        </x-dialog>
    @endcan

    @can('Delete Product category')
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
                    {{ __('Are you sure you want to delete this product category? This action cannot be undone.') }}
                </div>
                <x-dialog.footer>
                    <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
                    <form method="POST" action="{{ route('product_categorie.destroy', $product_category->id) }}" id="delete-form-{{ $product_category->id }}">
                        @csrf
                        @method('DELETE')
                        <x-button.index type="submit" variant="destructive">{{ __('Yes, Delete') }}</x-button.index>
                    </form>
                </x-dialog.footer>
            </x-dialog.content>
        </x-dialog>
    @endcan
</div> 