<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ __('Order') }} {{ $order->order_id }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            line-height: 1.4;
            color: #333;
            background: #fff;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            border: 1px solid #ddd;
        }
        .header {
            background: #fff;
            padding: 30px;
            border-bottom: 2px solid #eee;
        }
        .header-flex {
            display: table;
            width: 100%;
        }
        .header-left, .header-right {
            display: table-cell;
            vertical-align: top;
        }
        .header-right {
            text-align: right;
        }
        .logo {
            max-width: 150px;
            height: auto;
            margin-bottom: 15px;
        }
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }
        .order-title {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }
        .customer-info {
            background: #f8f9fa;
            padding: 25px 30px;
            border-bottom: 1px solid #eee;
        }
        .info-grid {
            display: table;
            width: 100%;
        }
        .info-col {
            display: table-cell;
            width: 33.33%;
            vertical-align: top;
            padding-right: 20px;
        }
        .info-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #333;
        }
        .info-item {
            margin-bottom: 5px;
            color: #555;
        }
        .items-section {
            padding: 30px;
        }
        .section-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #333;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
        }
        .items-table th {
            background: #f1f3f4;
            padding: 12px;
            text-align: left;
            font-weight: bold;
            border-bottom: 2px solid #ddd;
            color: #333;
        }
        .items-table th.text-center {
            text-align: center;
        }
        .items-table th.text-right {
            text-align: right;
        }
        .items-table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            color: #555;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-medium { font-weight: 500; }
        .summary-section {
            background: #f8f9fa;
            padding: 25px 30px;
            border-top: 1px solid #eee;
        }
        .summary-table {
            width: 300px;
            margin-left: auto;
            border-collapse: collapse;
        }
        .summary-table td {
            padding: 8px 0;
            border-bottom: 1px solid #ddd;
        }
        .summary-table .total-row td {
            font-size: 18px;
            font-weight: bold;
            padding-top: 15px;
            border-top: 2px solid #333;
            color: #333;
        }
        .footer {
            text-align: center;
            padding: 25px 30px;
            border-top: 1px solid #eee;
            color: #666;
        }
        .tax-info {
            font-size: 12px;
            color: #666;
            margin-top: 3px;
        }
    </style>
</head>
<body>
    <div class="container" id="boxes">
        <!-- Header -->
        <div class="header">
            <div class="header-flex">
                <div class="header-left">
                    @if(!empty($store->invoice_logo))
                        <img src="{{ $s_logo . $store->invoice_logo }}" alt="{{ $store->name }}" class="logo">
                    @elseif(!empty($store->logo))
                        <img src="{{ $s_logo . $store->logo }}" alt="{{ $store->name }}" class="logo">
                    @else
                        <img src="{{ $brand_logo . 'brand_logo.png' }}" alt="{{ $store->name }}" class="logo">
                    @endif
                    <div class="company-name">{{ $store->name ?? 'Store Name' }}</div>
                    <div style="color: #666;">{{ $store->email ?? '' }}</div>
                </div>
                <div class="header-right">
                    <div class="order-title">{{ __('Order') }} {{ $order->order_id }}</div>
                    <div style="color: #666; margin-bottom: 5px;">{{ __('Date') }}: {{ date('M d, Y', strtotime($order->created_at)) }}</div>
                    <div style="color: #059669; font-weight: 500;">{{ __('Status') }}: {{ __(ucfirst($order->status)) }}</div>
                </div>
            </div>
        </div>

        <!-- Customer Information -->
        <div class="customer-info">
            <div class="info-grid">
                <div class="info-col">
                    <div class="info-title">{{ __('Customer Information') }}</div>
                    <div class="info-item"><strong>{{ __('Name') }}:</strong> {{ $user_details->name ?? 'Walk-in Customer' }}</div>
                    <div class="info-item"><strong>{{ __('Email') }}:</strong> {{ $user_details->email ?? '-' }}</div>
                    <div class="info-item"><strong>{{ __('Phone') }}:</strong> {{ $user_details->phone ?? '-' }}</div>
                </div>
                <div class="info-col">
                    <div class="info-title">{{ __('Shipping Address') }}</div>
                    <div class="info-item">{{ $user_details->shipping_address ?? '-' }}</div>
                    <div class="info-item">{{ $user_details->shipping_city ?? '-' }}, {{ $user_details->shipping_country ?? '-' }}</div>
                    <div class="info-item">{{ $user_details->shipping_postalcode ?? '-' }}</div>
                </div>
                <div class="info-col">
                    <div class="info-title">{{ __('Billing Address') }}</div>
                    <div class="info-item">{{ $user_details->billing_address ?? '-' }}</div>
                    <div class="info-item">{{ $user_details->billing_city ?? '-' }}, {{ $user_details->billing_country ?? '-' }}</div>
                    <div class="info-item">{{ $user_details->billing_postalcode ?? '-' }}</div>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="items-section">
            <div class="section-title">{{ __('Order Items') }}</div>
            
            <table class="items-table">
                <thead>
                    <tr>
                        <th>{{ __('Item') }}</th>
                        <th class="text-center">{{ __('Qty') }}</th>
                        <th class="text-right">{{ __('Price') }}</th>
                        <th class="text-right">{{ __('Total') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $sub_tax = 0;
                        $total = 0;
                    @endphp
                    @foreach ($order_products as $key => $product)
                        <tr>
                            <td>
                                <div class="font-medium">
                                    @if (isset($product->variant_id) && $product->variant_id != 0)
                                        {{ $product->product_name ?? $product->name }} - ({{ $product->variant_name }})
                                    @else
                                        {{ $product->product_name ?? $product->name }}
                                    @endif
                                </div>
                                @if (!empty($product->tax))
                                    @php $total_tax = 0; @endphp
                                    @foreach ($product->tax as $tax)
                                        @php
                                            if (isset($product->variant_id) && $product->variant_id != 0) {
                                                $sub_tax = ($product->variant_price * $product->quantity * $tax->tax) / 100;
                                            } else {
                                                $sub_tax = ($product->price * $product->quantity * $tax->tax) / 100;
                                            }
                                            $total_tax += $sub_tax;
                                        @endphp
                                        <div class="tax-info">{{ $tax->tax_name }} {{ $tax->tax }}% ({{ App\Models\Utility::priceFormat($sub_tax) }})</div>
                                    @endforeach
                                @else
                                    @php $total_tax = 0; @endphp
                                @endif
                            </td>
                            <td class="text-center">{{ $product->quantity }}</td>
                            <td class="text-right">
                                @if (isset($product->variant_id) && $product->variant_id != 0)
                                    {{ App\Models\Utility::priceFormat($product->variant_price) }}
                                @else
                                    {{ App\Models\Utility::priceFormat($product->price) }}
                                @endif
                            </td>
                            <td class="text-right font-medium">
                                @if (isset($product->variant_id) && $product->variant_id != 0)
                                    {{ App\Models\Utility::priceFormat($product->variant_price * $product->quantity + $total_tax) }}
                                @else
                                    {{ App\Models\Utility::priceFormat($product->price * $product->quantity + $total_tax) }}
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Order Summary -->
        <div class="summary-section">
            <table class="summary-table">
                <tr>
                    <td>{{ __('Sub Total') }}:</td>
                    <td class="text-right font-medium">{{ App\Models\Utility::priceFormat($sub_total) }}</td>
                </tr>
                
                @if (!empty($total_taxs))
                <tr>
                    <td>{{ __('Tax') }}:</td>
                    <td class="text-right font-medium">{{ App\Models\Utility::priceFormat($total_taxs) }}</td>
                </tr>
                @endif
                
                @if (!empty($discount_price))
                <tr>
                    <td>{{ __('Discount') }}:</td>
                    <td class="text-right font-medium" style="color: #dc2626;">-{{ App\Models\Utility::priceFormat((int)$discount_price) }}</td>
                </tr>
                @endif
                
                @if (!empty($shipping_data))
                <tr>
                    <td>{{ __('Shipping') }}:</td>
                    <td class="text-right font-medium">{{ App\Models\Utility::priceFormat($shipping_data->shipping_price) }}</td>
                </tr>
                @endif
                
                <tr class="total-row">
                    <td>{{ __('Total') }}:</td>
                    <td class="text-right">
                        @if (!empty($shipping_data))
                            {{ App\Models\Utility::priceFormat(
                                (!empty($discount_value)
                                    ? $grand_total + $shipping_data->shipping_price - $discount_value
                                    : $sub_total + $shipping_data->shipping_price + $total_taxs)
                            ) }}
                        @elseif(!empty($discount_value))
                            {{ App\Models\Utility::priceFormat($grand_total - $discount_value) }}
                        @else
                            @if($order->payment_type == 'POS')
                                @php $discount = !empty($discount_price) ? $discount_price : 0; @endphp
                                {{ App\Models\Utility::priceFormat($grand_total - $discount) }}
                            @else
                                {{ App\Models\Utility::priceFormat($grand_total) }}
                            @endif
                        @endif
                    </td>
                </tr>
                
                <tr>
                    <td style="padding-top: 15px; border-top: 1px solid #ddd;">{{ __('Payment Method') }}:</td>
                    <td class="text-right font-medium" style="padding-top: 15px; border-top: 1px solid #ddd;">{{ $order->payment_type }}</td>
                </tr>
            </table>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div style="font-size: 16px; margin-bottom: 10px;">{{ __('Thank you for your business!') }}</div>
            @if(!empty($store_settings->address))
                <div style="font-size: 12px; color: #999;">{{ $store_settings->address }}</div>
            @endif
        </div>
    </div>

    @if (!isset($preview))
        @include('orders.script')
    @endif
</body>
</html>
