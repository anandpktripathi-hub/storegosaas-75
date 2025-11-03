<div class="flex items-center justify-start gap-2">
    @can('Show Customers')
        <x-tooltip.index>
            <x-tooltip.trigger>
                <a href="{{ route('customer.show', $customer->id) }}">
                    <x-button.index variant="outline" size="sm" class="flex-1">
                        <x-icons name="eye" class="" width="14" height="14" />
                    </x-button.index>
                </a>
            </x-tooltip.trigger>
            <x-tooltip.content>
                {{ __('View') }}
            </x-tooltip.content>
        </x-tooltip.index>
    @endcan
</div>
