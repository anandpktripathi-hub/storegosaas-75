<div class="flex items-center justify-start gap-2">
    @if($product->is_active == 1)
        @can('Show Products')
            <x-tooltip.index>
                <x-tooltip.trigger>
                    <a href="{{ route('product.show', $product->id) }}">
                        <x-button.index variant="outline" size="sm">
                            <x-icons name="eye" class="w-4 h-4" />
                        </x-button.index>
                    </a>
                </x-tooltip.trigger>
                <x-tooltip.content>
                    {{ __('View') }}
                </x-tooltip.content>
            </x-tooltip.index>
        @endcan

        @can('Edit Products')
            <x-tooltip.index>
                <x-tooltip.trigger>
                    <a href="{{ route('product.edit', $product->id) }}">
                        <x-button.index size="sm">
                            <x-icons name="pencil" class="" class="w-4 h-4" />
                        </x-button.index>
                    </a>
                </x-tooltip.trigger>
                <x-tooltip.content>
                    {{ __('Edit') }}
                </x-tooltip.content>
            </x-tooltip.index>
        @endcan

        @can('Delete Products')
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
                        {{ __('Are you sure you want to delete this product? This action cannot be undone.') }}
                    </div>
                    <x-dialog.footer>
                        <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
                        <form method="POST" action="{{ route('product.destroy', $product->id) }}" id="delete-form-{{ $product->id }}">
                            @csrf
                            @method('DELETE')
                            <x-button.index type="submit" variant="destructive">{{ __('Yes, Delete') }}</x-button.index>
                        </form>
                    </x-dialog.footer>
                </x-dialog.content>
            </x-dialog>
        @endcan
    @else
        <x-tooltip>
            <x-tooltip.trigger>
                <x-button.index type="button" variant="outline" size="sm">
                    <x-icons name="lock" class="w-3.5 h-3.5" />
                </x-button.index>
            </x-tooltip.trigger>
            <x-tooltip.content>
                {{ __('Lock') }}
            </x-tooltip.content>
        </x-tooltip>
    @endif
</div>
