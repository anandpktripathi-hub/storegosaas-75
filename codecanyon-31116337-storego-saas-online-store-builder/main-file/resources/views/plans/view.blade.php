@props(['order', 'admin_payments_setting'])

<x-dialog.content size="lg">
    <x-dialog.header>
        <x-dialog.title>{{ __('Payment Status') }}</x-dialog.title>
        {{-- <x-dialog.description>
            Make changes to user information here. Click save when you're done.
        </x-dialog.description> --}}
    </x-dialog.header>

        <div class="grid gap-4 py-4 trial-wrapper">
            <div class="grid grid-cols-1 gap-6">
                <table class="table">
                    <tbody class="divide-y divide-white-200">
                        <tr>
                            <th class="text-left px-4 py-3">{{ __('Order Id') }}</th>
                            <td class="px-4 py-3">{{ $order->order_id }}</td>
                        </tr>
                        <tr>
                            <th class="text-left px-4 py-3">{{ __('Plan Name') }}</th>
                            <td class="px-4 py-3">{{ $order->plan_name }}</td>
                        </tr>
                        <tr>
                            <th class="text-left px-4 py-3">{{ __('Plan Price') }}</th>
                            <td class="px-4 py-3">{{ $order->price }}</td>
                        </tr>
                        <tr>
                            <th class="text-left px-4 py-3">{{ __('Payment Type') }}</th>
                            <td class="px-4 py-3">{{ $order->payment_type }}</td>
                        </tr>
                        <tr>
                            <th class="text-left px-4 py-3">{{ __('Payment Status') }}</th>
                            <td class="px-4 py-3">{{ $order->payment_status }}</td>
                        </tr>
                        <tr>
                            <th class="text-left px-4 py-3">{{ __('Bank Details') }}</th>
                            <td class="px-4 py-3">{!! !empty($admin_payments_setting['bank_number']) ? $admin_payments_setting['bank_number'] : '' !!}</td>
                        </tr>
                        <tr>
                            <th class="text-left px-4 py-3">{{__('Payment Status')}}</th>
                            <td class="px-4 py-3">
                                <a href="{{ \App\Models\Utility::get_file($order->receipt) }}" title="Invoice"download="">
                                    <x-button.index type="button">
                                        <x-icons name="download" class="w-4 h-4"></x-icons>
                                        {{ __('Download') }}
                                    </x-button.index>
                                </a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        
    <x-form.index action="{{ route('status.edit', $order->id) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <input type="hidden" name="status" id="status">
        <x-dialog.footer>
            <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
            <x-button.index type="submit" onclick="document.getElementById('status').value='Approved'">
                {{ __('Approved') }}
            </x-button.index>
            <x-button.index type="submit" variant="destructive" onclick="document.getElementById('status').value='Reject'">
                {{ __('Reject') }}
            </x-button.index>
        </x-dialog.footer>
    </x-form.index>
</x-dialog.content>

