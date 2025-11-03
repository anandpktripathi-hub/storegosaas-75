<div class="flex items-center justify-start gap-2">
    @can('Show Product Coupan')
        <x-tooltip.index>
            <x-tooltip.trigger>
                <a href="{{ route('product-coupon.show', $coupon->id) }}">
                    <x-button.index variant="outline" size="sm">
                        <x-icons name="eye" class="w-4 h-4" />
                    </x-button.index>
                </a>
            </x-tooltip.trigger>
            <x-tooltip.content>
                {{ __('Detail') }}
            </x-tooltip.content>
        </x-tooltip.index>
    @endcan

    @can('Edit Product Coupan')
        <x-dialog>
            <x-dialog.trigger>
                <x-tooltip.index>
                    <x-tooltip.trigger>
                        <x-button.index size="sm">
                            <x-icons name="pencil" class="" class="w-4 h-4" />
                        </x-button.index>
                    </x-tooltip.trigger>
                    <x-tooltip.content>
                        {{ __('Edit') }}
                    </x-tooltip.content>
                </x-tooltip.index>
            </x-dialog.trigger>
            @component('product-coupon.edit', ['coupon' => $coupon, 'plan' => $plan, 'templateName' => $templateName, 'currantLang' => $currantLang])
            @endcomponent
        </x-dialog>
    @endcan

    @can('Delete Product Coupan')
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
                    {{ __('Are you sure you want to delete this coupon? This action cannot be undone.') }}
                </div>
                <x-dialog.footer>
                    <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
                    <form method="POST" action="{{ route('product-coupon.destroy', $coupon->id) }}" id="delete-form-{{ $coupon->id }}">
                        @csrf
                        @method('DELETE')
                        <x-button.index type="submit" variant="destructive">{{ __('Yes, Delete') }}</x-button.index>
                    </form>
                </x-dialog.footer>
            </x-dialog.content>
        </x-dialog>
    @endcan
</div>
