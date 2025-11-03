@extends('layouts-1.admin')

@php
    $pageTitle = __('Order');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => '/', 'active' => false],
        ['title' => __('Orders'), 'url' => 'orders', 'active' => false],
        ['title' => __('Order') .' '. $order->order_id, 'active' => true]
    ];
@endphp

@section('page-buttons')
    <x-tooltip.index>
        <x-tooltip.trigger>
            <a href="javascript:void(0);" id="{{ env('APP_URL') .'/' . $store->slug . '/order/' . $order_id }}" onclick="copyToClipboard(this)">
                <x-button.index  type="button" class="flex-1" size="sm">
                    <x-icons name="link" class="h-4 w-4" />
                </x-button.index>
            </a>
        </x-tooltip.trigger>
        <x-tooltip.content>
            {{ __('Click to copy') }}
        </x-tooltip.content>
    </x-tooltip.index>

    <x-tooltip.index>
        <x-tooltip.trigger>
            <a href="{{ route('order.receipt', $order->id) }}">
                <x-button.index  type="button" class="flex-1" size="sm">
                    <x-icons name="receipt" class="h-4 w-4" />
                </x-button.index>
            </a>
        </x-tooltip.trigger>
        <x-tooltip.content>
            {{ __('Receipt') }}
        </x-tooltip.content>
    </x-tooltip.index>


    {{-- <x-tooltip.index>
        <x-tooltip.trigger>
            <a href="#" onclick="saveAsPDF();" id="download-buttons">
                <x-button.index  type="button" class="flex-1" size="sm">
                    <x-icons name="printer" class="h-4 w-4" />
                </x-button.index>
            </a>
        </x-tooltip.trigger>
        <x-tooltip.content>
            {{ __('Print') }}
        </x-tooltip.content>
    </x-tooltip.index> --}}
    <x-tooltip.index>
        <x-tooltip.trigger>
            <a href="{{ route('invoice.pdf', \Crypt::encrypt($order->id)) }}" target="_blank"
                id="download-buttons">
                <x-button.index  type="button" class="flex-1" size="sm">
                    <x-icons name="printer" class="h-4 w-4" />
                </x-button.index>
            </a>
        </x-tooltip.trigger>
        <x-tooltip.content>
            {{ __('Print') }}
        </x-tooltip.content>
    </x-tooltip.index>

    <div class="btn-group" id="deliver_btn">
        <x-dropdown-menu>
            <x-dropdown-menu.trigger>
                <x-button type="button">
                    {{ __('Status') }} : {{ __(ucfirst($order->status)) }}
                </x-button>
            </x-dropdown-menu.trigger>
            <x-dropdown-menu.content class="max-w-[calc(100%-2rem)] sm:max-w-3xl">
                <x-dropdown-menu.label>{{ __('Set order status') }}</x-dropdown-menu.label>
                <a href="javascript:void(0);" id="delivered" data-value="delivered" class="flex justify-between">
                    <x-dropdown-menu.item class="cursor-pointer">
                        @if ($order->status == 'pending' || $order->status == 'Cancel Order')
                            <x-icons name="check" class="h-4 w-4" />
                        @else
                            <x-icons name="check-double" class="h-5 w-5" />
                        @endif
                        <span>{{ __('Delivered') }}</span>
                    </x-dropdown-menu.item>
                </a>
                <a class="text-red-500 flex justify-between" href="javascript:void(0);" id="delivered" data-value="Cancel Order">
                    <x-dropdown-menu.item class="cursor-pointer">
                        @if ($order->status != 'Cancel Order')
                            <x-icons name="check" class="h-4 w-4" />
                        @else
                            <x-icons name="check-double" class="h-5 w-5" />
                        @endif
                    <span>{{ __('Cancel Order') }}</span>
                    </x-dropdown-menu.item>
                </a>
            </x-dropdown-menu.content>
        </x-dropdown-menu>
    </div>
@endsection

@section('content')
<div class="grid gap-4" id="orderPrintableArea">
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4">
        <div class="lg:col-span-2 space-y-4">
            <x-card>
                <x-card.header>
                    <x-card.title>{{ __('Order') }} {{ $order->order_id }}</x-card.title>
                </x-card.header>
                <x-card.content>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-t bg-muted/50">
                                    <th class="text-left font-medium py-3 px-4">{{ __('Item') }}</th>
                                    <th class="text-left font-medium py-3 px-4">{{ __('Quantity') }}</th>
                                    <th class="text-left font-medium py-3 px-4">{{ __('Price') }}</th>
                                    <th class="text-left font-medium py-3 px-4">{{ __('Total') }}</th>
                                    <th class="text-right font-medium py-3 px-4">{{ __('Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $sub_tax = 0;
                                    $total = 0;
                                    $order_id = trim($order->order_id,'#');
                                @endphp
                                @foreach ($order_products as $key => $product)
                                    @if (isset($product->variant_id) && $product->variant_id != 0)
                                        <tr class="border-b hover:bg-muted/50">
                                            <td class="py-3 px-4 total">
                                                <span class="h6 text-sm">
                                                    @if (isset($product->product_name))
                                                        <a
                                                            href="{{ route('product.show', $product->id) }}" class="font-medium">{{ $product->product_name . ' - ( ' . $product->variant_name . ' )' }}</a>
                                                    @else
                                                        <a href="{{ route('product.show', $product->id) }}" class="font-medium">
                                                            {{ $product->name }}
                                                        </a>
                                                    @endif
                                                </span>
                                                @if (!empty($product->tax))
                                                    @php
                                                        $total_tax = 0;
                                                    @endphp
                                                    @foreach ($product->tax as $tax)
                                                        @php
                                                            $sub_tax = ($product->variant_price * $product->quantity * $tax->tax) / 100;
                                                            $total_tax += $sub_tax;
                                                        @endphp
                                                        {{ $tax->tax_name . ' ' . $tax->tax . '%' . ' (' . $sub_tax . ')' }}
                                                    @endforeach
                                                @else
                                                    @php
                                                        $total_tax = 0;
                                                    @endphp
                                                @endif
                                            </td>
                                            <td class="py-3 px-4">
                                                {{ $product->quantity }}
                                            </td>
                                            <td class="py-3 px-4">
                                                {{ App\Models\Utility::priceFormat($product->variant_price) }}
                                            </td>
                                            <td class="py-3 px-4">
                                                {{ App\Models\Utility::priceFormat($product->variant_price * $product->quantity + $total_tax) }}
                                            </td>
                                            <td class="py-3 px-4 flex justify-end">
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
                                                                {{ __('Are you sure you want to delete this order item? This action cannot be undone.') }}
                                                            </div>
                                                            <x-dialog.footer>
                                                                <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
                                                                <form method="POST" action="{{ route('delete.order_item', [$product->id , $product->variant_id,$order_id,$key]) }}" id="delete-form-{{ $product->id }}">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <x-button.index type="submit" variant="destructive">{{ __('Yes, Delete') }}</x-button.index>
                                                                </form>
                                                            </x-dialog.footer>
                                                        </x-dialog.content>
                                                    </x-dialog>
                                                @endcan
                                            </td>
                                        </tr>
                                    @else
                                        <tr class="border-b hover:bg-muted/50">
                                            <td class="py-3 px-4 total">
                                                <span class="h6 text-sm">

                                                    @if (isset($product->product_name))
                                                        <a href="{{ route('product.show', $product->id) }}" class="font-medium">{{ $product->product_name }}
                                                        </a>
                                                    @else
                                                        <a href="{{ route('product.show', $product->id) }}" class="font-medium">
                                                            {{ $product->name }}
                                                        </a>
                                                    @endif
                                                </span>
                                                @if (!empty($product->tax))
                                                    @php
                                                        $total_tax = 0;
                                                    @endphp
                                                    @foreach ($product->tax as $tax)
                                                        @php
                                                            $sub_tax = ($product->price * $product->quantity * $tax->tax) / 100;
                                                            $total_tax += $sub_tax;
                                                        @endphp
                                                        {{ $tax->tax_name . ' ' . $tax->tax . '%' . ' (' . $sub_tax . ')' }}
                                                    @endforeach
                                                @else
                                                    @php
                                                        $total_tax = 0;
                                                    @endphp
                                                @endif
                                            </td>
                                            <td class="py-3 px-4">
                                                {{ $product->quantity }}
                                            </td>
                                            <td class="py-3 px-4">
                                                {{ App\Models\Utility::priceFormat($product->price) }}
                                            </td>
                                            <td class="py-3 px-4">
                                                {{ App\Models\Utility::priceFormat($product->price * $product->quantity + $total_tax) }}
                                            </td>
                                            <td class="py-3 px-4 flex justify-end">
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
                                                                {{ __('Are you sure you want to delete this order item? This action cannot be undone.') }}
                                                            </div>
                                                            <x-dialog.footer>
                                                                <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
                                                                <form method="POST" action="{{ route('delete.order_item', [$product->id , $product->variant_id,$order_id,$key]) }}" id="delete-form-{{ $product->id }}">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <x-button.index type="submit" variant="destructive">{{ __('Yes, Delete') }}</x-button.index>
                                                                </form>
                                                            </x-dialog.footer>
                                                        </x-dialog.content>
                                                    </x-dialog>
                                                @endcan
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </x-card.content>
            </x-card>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-card>
                    <x-card.header>
                        <x-card.title>{{ __('Shipping Information') }}</x-card.title>
                    </x-card.header>
                    <x-card.content>
                        <div class="space-y-2 text-sm">
                            <div class="grid grid-cols-2">
                                <span class="font-medium text-gray-600">{{ __('Name') }}</span>
                                <span>{{ $user_details->name ?? 'Walk-in Customer' }}</span>
                            </div>
                            <div class="grid grid-cols-2">
                                <span class="font-medium text-gray-600">{{ __('Company') }}</span>
                                <span>{{ $user_details->shipping_address ?? '-' }}</span>
                            </div>
                            <div class="grid grid-cols-2">
                                <span class="font-medium text-gray-600">{{ __('City') }}</span>
                                <span>{{ $user_details->shipping_city ?? '-' }}</span>
                            </div>
                            <div class="grid grid-cols-2">
                                <span class="font-medium text-gray-600">{{ __('Country') }}</span>
                                <span>{{ $user_details->shipping_country ?? '-' }}</span>
                            </div>
                            <div class="grid grid-cols-2">
                                <span class="font-medium text-gray-600">{{ __('Postal Code') }}</span>
                                <span>{{ $user_details->shipping_postalcode ?? '-' }}</span>
                            </div>
                            <div class="grid grid-cols-2">
                                <span class="font-medium text-gray-600">{{ __('Phone') }}</span>
                                <span>
                                    @if (!empty($user_details->phone))
                                        <a href="{{ 'https://wa.me/send?phone=' . str_replace(' ', '', $user_details->phone) . '&text=Hi' }}"
                                           target="_blank" class="text-blue-600 hover:underline">
                                            {{ $user_details->phone }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </span>
                            </div>
                            @if (!empty($location_data && $shipping_data))
                                <div class="grid grid-cols-2">
                                    <span class="font-medium text-gray-600">{{ __('Location') }}</span>
                                    <span>{{ $location_data->name ?? '-' }}</span>
                                </div>
                                <div class="grid grid-cols-2">
                                    <span class="font-medium text-gray-600">{{ __('Shipping Method') }}</span>
                                    <span>{{ $shipping_data->shipping_name ?? '-' }}</span>
                                </div>
                            @endif
                        </div>
                    </x-card.content>
                </x-card>
    
                <x-card>
                    <x-card.header>
                        <x-card.title>{{ __('Billing Information') }}</x-card.title>
                    </x-card.header>
                    <x-card.content>
                        <div class="space-y-2 text-sm">
                            <div class="grid grid-cols-2">
                                <span class="font-medium text-gray-600">{{ __('Name') }}</span>
                                <span>{{ $user_details->name ?? 'Walk-in Customer' }}</span>
                            </div>
                            <div class="grid grid-cols-2">
                                <span class="font-medium text-gray-600">{{ __('Company') }}</span>
                                <span>{{ $user_details->billing_address ?? '-' }}</span>
                            </div>
                            <div class="grid grid-cols-2">
                                <span class="font-medium text-gray-600">{{ __('City') }}</span>
                                <span>{{ $user_details->billing_city ?? '-' }}</span>
                            </div>
                            <div class="grid grid-cols-2">
                                <span class="font-medium text-gray-600">{{ __('Country') }}</span>
                                <span>{{ $user_details->billing_country ?? '-' }}</span>
                            </div>
                            <div class="grid grid-cols-2">
                                <span class="font-medium text-gray-600">{{ __('Postal Code') }}</span>
                                <span>{{ $user_details->billing_postalcode ?? '-' }}</span>
                            </div>
                            <div class="grid grid-cols-2">
                                <span class="font-medium text-gray-600">{{ __('Phone') }}</span>
                                <span>
                                    @if (!empty($user_details->phone))
                                        <a href="{{ 'https://wa.me/send?phone=' . str_replace(' ', '', $user_details->phone) . '&text=Hi' }}"
                                           target="_blank" class="text-blue-600 hover:underline">
                                            {{ $user_details->phone }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </span>
                            </div>
                            @if (!empty($location_data && $shipping_data))
                                <div class="grid grid-cols-2">
                                    <span class="font-medium text-gray-600">{{ __('Location') }}</span>
                                    <span>{{ $location_data->name ?? '-' }}</span>
                                </div>
                                <div class="grid grid-cols-2">
                                    <span class="font-medium text-gray-600">{{ __('Shipping Method') }}</span>
                                    <span>{{ $shipping_data->shipping_name ?? '-' }}</span>
                                </div>
                            @endif
                        </div>
                    </x-card.content>
                </x-card>
            </div>
        </div>
        <div class="lg:col-span-1 space-y-4">
            <x-card>
                <x-card.header>
                    <x-card.title>{{ __('Order') }} {{ $order->order_id }}</x-card.title>
                </x-card.header>
                <x-card.content>
                    <div class="text-sm overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <tbody class="divide-y divide-gray-200">
                                <tr>
                                    <td class="py-2 font-medium text-gray-600">{{ __('Sub Total') }} :</td>
                                    <td class="py-2 font-medium">{{ App\Models\Utility::priceFormat($sub_total) }}</td>
                                </tr>
                                <tr>
                                    <td class="py-2 font-medium text-gray-600">{{ __('Estimated Tax') }} :</td>
                                    <td class="py-2 font-medium">{{ App\Models\Utility::priceFormat($total_taxs) }}</td>
                                </tr>
                                @if (!empty($discount_price))
                                    <tr>
                                        <td class="py-2 font-medium text-gray-600">{{ __('Apply Coupon') }} :</td>
                                        <td class="py-2 font-medium">
                                            @if($order->payment_type == 'POS')
                                                {{ App\Models\Utility::priceFormat($discount_price) }}
                                            @else
                                                {{ $discount_price }}
                                            @endif
                                        </td>
                                    </tr>
                                @endif
            
                                @if (!empty($shipping_data))
                                    <tr>
                                        <td class="py-2 font-medium text-gray-600">{{ __('Shipping Price') }} :</td>
                                        <td class="py-2 font-medium">{{ App\Models\Utility::priceFormat($shipping_data->shipping_price) }}</td>
                                    </tr>
                                    <tr>
                                        <td class="py-2 font-medium text-gray-600">{{ __('Grand Total') }} :</td>
                                        <td class="py-2 font-medium">
                                            {{ App\Models\Utility::priceFormat(
                                                (!empty($discount_value)
                                                    ? $grand_total + $shipping_data->shipping_price - $discount_value
                                                    : $sub_total + $shipping_data->shipping_price + $total_taxs)
                                            ) }}
                                        </td>
                                    </tr>
                                @elseif(!empty($discount_value))
                                    <tr>
                                        <td class="py-2 font-medium text-gray-600">{{ __('Grand Total') }} :</td>
                                        <td class="py-2 font-medium">{{ App\Models\Utility::priceFormat($grand_total - $discount_value) }}</td>
                                    </tr>
                                @else
                                    <tr>
                                        <td class="py-2 font-medium text-gray-600">{{ __('Grand Total') }} :</td>
                                        <td class="py-2 font-medium">
                                            @if($order->payment_type == 'POS')
                                                @php
                                                    $discount = !empty($discount_price) ? $discount_price : 0;
                                                @endphp
                                                {{ App\Models\Utility::priceFormat($grand_total - $discount) }}
                                            @else
                                                {{ App\Models\Utility::priceFormat($grand_total) }}
                                            @endif
                                        </td>
                                    </tr>
                                @endif
            
                                <tr>
                                    <td class="py-2 font-medium text-gray-600">{{ __('Payment Type') }} :</td>
                                    <td class="py-2 font-medium">{{ $order['payment_type'] }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </x-card.content>
            </x-card>

            @if(
                (!empty($store_payment_setting['custom_field_title_1']) && !empty($user_details->custom_field_title_1)) ||
                (!empty($store_payment_setting['custom_field_title_2']) && !empty($user_details->custom_field_title_2)) ||
                (!empty($store_payment_setting['custom_field_title_3']) && !empty($user_details->custom_field_title_3)) ||
                (!empty($store_payment_setting['custom_field_title_4']) && !empty($user_details->custom_field_title_4))
            )
                <x-card class="pt-4">
                    <x-card.header>
                        <x-card.title>{{ __('Extra Information') }}</x-card.title>
                    </x-card.header>
                    <x-card.content>
                    <div class="space-y-3 text-sm">
                        @if (!empty($store_payment_setting['custom_field_title_1']) && !empty($user_details->custom_field_title_1))
                            <div class="grid grid-cols-2 gap-4">
                                <span class="font-medium text-gray-600">{{ $store_payment_setting['custom_field_title_1'] ?? '-' }}</span>
                                <span>{{ $user_details->custom_field_title_1 ?? '-' }}</span>
                            </div>
                        @endif
                        @if (!empty($store_payment_setting['custom_field_title_2']) && !empty($user_details->custom_field_title_2))
                            <div class="grid grid-cols-2 gap-4">
                                <span class="font-medium text-gray-600">{{ $store_payment_setting['custom_field_title_2'] ?? '-' }}</span>
                                <span>{{ $user_details->custom_field_title_2 ?? '-' }}</span>
                            </div>
                        @endif
                        @if (!empty($store_payment_setting['custom_field_title_3']) && !empty($user_details->custom_field_title_3))
                            <div class="grid grid-cols-2 gap-4">
                                <span class="font-medium text-gray-600">{{ $store_payment_setting['custom_field_title_3'] ?? '-' }}</span>
                                <span>{{ $user_details->custom_field_title_3 ?? '-' }}</span>
                            </div>
                        @endif
                        @if (!empty($store_payment_setting['custom_field_title_4']) && !empty($user_details->custom_field_title_4))
                            <div class="grid grid-cols-2 gap-4">
                                <span class="font-medium text-gray-600">{{ $store_payment_setting['custom_field_title_4'] ?? '-' }}</span>
                                <span>{{ $user_details->custom_field_title_4 ?? '-' }}</span>
                            </div>
                        @endif
                    </div>
                    </x-card.content>
                </x-card>
            @endif
        </div>
    </div>
</div>
@endsection

@push('script-page')
    <script type="text/javascript" src="{{ asset('custom/js/html2pdf.bundle.min.js') }}"></script>
    <script>


        function copyToClipboard(element) {

            var copyText = element.id;
            document.addEventListener('copy', function (e) {
                e.clipboardData.setData('text/plain', copyText);
                e.preventDefault();
            }, true);

            document.execCommand('copy');
            show_toastr('success', 'Url copied to clipboard', 'success');
        }
    </script>
    <script>
        var filename = $('#filesname').val();

        function saveAsPDF() {
            var element = document.getElementById('orderPrintableArea');
            var opt = {
                margin: 0.3,
                filename: filename,
                image: {
                    type: 'jpeg',
                    quality: 1
                },
                html2canvas: {
                    scale: 4,
                    dpi: 72,
                    letterRendering: true
                },
                jsPDF: {
                    unit: 'in',
                    format: 'A2'
                }
            };
            html2pdf().set(opt).from(element).save();

        }
    </script>
    <script>
        $("#deliver_btn").on('click', '#delivered', function() {
            var status = $(this).attr('data-value');
            var data = {
                delivered: status,
            }
            $.ajax({
                url: '{{ route('orders.update', $order->id) }}',
                method: 'PUT',
                data: data,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(data) {
                    show_toastr('success', data.success, 'success');
                    setTimeout(function() {
                        location.reload();
                    }, 2000);
                }
            });
        });
    </script>
    <script>
        function myFunction() {
            var copyText = document.getElementById("myInput");
            copyText.select();
            copyText.setSelectionRange(0, 99999)
            document.execCommand("copy");
            show_toastr('Success', 'Link copied', 'success');
        }
    </script>
@endpush
