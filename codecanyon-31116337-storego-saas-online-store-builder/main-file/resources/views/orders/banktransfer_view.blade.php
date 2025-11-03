@props(['order', 'store'])

<x-dialog.content size="lg">
    <x-dialog.header>
        <x-dialog.title>{{ __('Payment Status') }}</x-dialog.title>
    </x-dialog.header>

        <div class="grid gap-4 py-4 trial-wrapper">
            <div class="grid grid-cols-1 gap-6">
                <table class="table">
                    <tbody class="divide-y divide-white-200">
                        <tr>
                            <th class="text-left px-4 py-2">{{ __('Order Id') }}</th>
                            <td class="px-4 py-2">{{ $order->order_id }}</td>
                        </tr>
                        <tr>
                            <th class="text-left px-4 py-2">{{ __('Name') }}</th>
                            <td class="px-4 py-2">{{ $order->name }}</td>
                        </tr>
                        <tr>
                            <th class="text-left px-4 py-2">{{ __('Price') }}</th>
                            @php
                                if (!empty($order->shipping_data)) {
                                    $shipping_data = json_decode($order->shipping_data);
                                } else {
                                    $shipping_data = '';
                                }
                            @endphp
                            @if(!empty($shipping_data))
                                <td class="px-4 py-2">{{ \App\Models\Utility::priceFormat($order->price + $shipping_data->shipping_price) }}</td>
                            @else
                                <td class="px-4 py-2">{{ \App\Models\Utility::priceFormat($order->price) }}</td>
                            @endif
                        </tr>
                        <tr>
                            <th class="text-left px-4 py-2">{{ __('Payment Type') }}</th>
                            <td class="px-4 py-2">{{ $order->payment_type }}</td>
                        </tr>
                        <tr>
                            <th class="text-left px-4 py-2">{{ __('Payment Status') }}</th>
                            <td class="px-4 py-2">{{ $order->payment_status }}</td>
                        </tr>
                        <tr>
                            <th class="text-left px-4 py-2">{{ __('Bank Details') }}</th>
                            <td class="px-4 py-2">{!! !empty($store->bank_number) ? $store->bank_number : '' !!}</td>
                        </tr>
                        <tr>
                            <th class="text-left px-4 py-2">{{__('Payment Status')}}</th>
                            <td class="px-4 py-2">
                                <a href="{{ \App\Models\Utility::get_file($order->receipt) }}" title="Invoice" download="">
                                    <x-button.index type="button">
                                        {{ __('Download') }}
                                    </x-button.index>
                                </a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    @if (\Auth::user()->type !== 'super admin')
        <x-form.index action="{{ route('order.status.edit', $order->id) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
            <input type="hidden" name="status" id="status">
            <x-dialog.footer>
                <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
                <x-button.index type="submit" onclick="document.getElementById('status').value='approved'">
                    {{ __('Approved') }}
                </x-button.index>
                <x-button.index type="submit" variant="destructive" onclick="document.getElementById('status').value='Reject'">
                    {{ __('Reject') }}
                </x-button.index>
            </x-dialog.footer>
        </x-form.index>
    @endif
</x-dialog.content>