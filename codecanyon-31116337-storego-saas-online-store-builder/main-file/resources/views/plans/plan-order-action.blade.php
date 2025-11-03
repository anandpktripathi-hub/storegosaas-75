<div class="flex items-center justify-start gap-2">
    <x-dialog>
        <x-dialog.trigger>
            <x-tooltip.index>
                <x-tooltip.trigger>
                    <x-button.index type="button" variant="destructive" size="sm" class="flex-1">
                        <x-icons name="delete" class="" width="14" height="14" />
                    </x-button.index>
                </x-tooltip.trigger>
                <x-tooltip.content>
                    {{ __('Delete') }}
                </x-tooltip.content>
            </x-tooltip.index>
        </x-dialog.trigger>
        <x-dialog.content>
            <x-dialog.header>
                <x-dialog.title>{{ __('Confirm Deletion') }}</x-dialog.title>
            </x-dialog.header>
            <div class="py-4">
                {{ __('Are you sure you want to delete this item? This action cannot be undone.') }}
            </div>
            <x-dialog.footer>
                <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
                <form method="POST" action="{{ route('planorder.destroy', $order->id) }}" id="{{ 'delete-form-' . $order->id }}">
                    @csrf
                    @method('DELETE')
                    <x-button.index type="submit" variant="destructive">{{ __('Yes, Delete') }}</x-button.index>
                </form>
            </x-dialog.footer>
        </x-dialog.content>
    </x-dialog>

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
            {{-- <x-plans.edit :arrDuration="$arrDuration ?? []" :settings="$settings ?? []" :admin_payments_setting="$admin_payments_setting ?? []" /> --}}
            @component('plans.view', ['order' => $order ?? [], 'admin_payments_setting' => $admin_payments_setting])
            @endcomponent
        </x-dialog>
    @endif

    @php
        $user = \App\Models\User::find($order->user_id);
    @endphp
    @foreach($userOrders as $userOrder)
        @if ($user->plan == $order->plan_id &&
            $order->order_id == $userOrder->order_id &&
            $order->is_refund == 0 && $user->plan != 1)
            <x-tooltip.index>
                <x-tooltip.trigger>
                    <a href="{{ route('order.refund' , [$order->id , $order->user_id]) }} }}" data-title="{{ __('Refund') }}">
                        <x-button.index type="button" variant="secondary" size="sm" class="flex-1">
                            <span>{{ __('Refund') }}</span>
                        </x-button.index>
                    </a>
                </x-tooltip.trigger>
                <x-tooltip.content>
                    {{ __('Refund') }}
                </x-tooltip.content>
            </x-tooltip.index>
        @endif
    @endforeach
</div>
