<div class="flex items-center justify-start gap-2">
    @can('Show Orders')
        <x-tooltip.index>
            <x-tooltip.trigger>
                <a href="{{ route('orders.show', \Illuminate\Support\Facades\Crypt::encrypt($order->id)) }}">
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

    @can('Delete Orders')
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
                    {{ __('Are you sure you want to delete this order? This action cannot be undone.') }}
                </div>
                <x-dialog.footer>
                    <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
                    <form method="POST" action="{{ route('orders.destroy', $order->id) }}" id="delete-form-{{ $order->id }}">
                        @csrf
                        @method('DELETE')
                        <x-button.index type="submit" variant="destructive">{{ __('Yes, Delete') }}</x-button.index>
                    </form>
                </x-dialog.footer>
            </x-dialog.content>
        </x-dialog>
    @endcan

    @if($order->payment_status == 'pending' && $order->payment_type == 'Bank Transfer')
        <x-dialog>
            <x-dialog.trigger>
                <x-tooltip.index>
                    <x-tooltip.trigger>
                        <x-button.index variant="outline" size="sm" class="flex-1">
                            <x-icons name="chevron-right" class="" width="14" height="14" />
                        </x-button.index>
                    </x-tooltip.trigger>
                    <x-tooltip.content>
                        {{ __('Payment Status') }}
                    </x-tooltip.content>
                </x-tooltip.index>
            </x-dialog.trigger>
            @component('orders.banktransfer_view', ['order' => $order ?? [], 'store' => $store])
            @endcomponent
        </x-dialog>
    @endif
</div>
