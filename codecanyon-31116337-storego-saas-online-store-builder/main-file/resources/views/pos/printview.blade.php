@php
    $settings = Utility::settings();
@endphp

<div class="bg-white print:bg-white print:min-h-0 print:h-auto" id="printarea">
    <!-- Print Header -->
    <div class="text-center border-b-2 border-dashed border-gray-300 pb-4 mb-4">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ $details['user']['name'] }}</h1>
        <div class="text-sm text-gray-600 leading-relaxed">{!! $details['user']['details'] !!}</div>
    </div>

    <!-- Invoice Info -->
    <div class="mb-4">
        <div class="text-lg font-bold text-gray-900 mb-2">#{{ $details['pos_id'] }}</div>
        <div class="text-sm text-gray-600">{{ isset($details['date']) ? __('Date of POS').': ' . $details['date'] : '' }}</div>
    </div>

    <!-- Customer Details -->
    <div class="border-b border-dashed border-gray-300 pb-4 mb-4">
        <h3 class="font-semibold text-gray-900 mb-2">{{ __('Customer Details') }}</h3>
        <div class="space-y-1 text-sm text-gray-700">
            @if(isset($details['customer']['details']))
                <div>{!! $details['customer']['details'] !!}</div>
            @endif
            @if(isset($details['customer']['name']))
                <div><span class="font-medium">{{ __('Name') }}:</span> {{ isset($customer_detail->name) ? $customer_detail->name : '' }}</div>
            @endif
            @if(isset($details['customer']['address']))
                <div><span class="font-medium">{{ __('Address') }}:</span> {{ $details['customer']['address'] }}</div>
            @endif
            @if(isset($details['customer']['email']))
                <div><span class="font-medium">{{ __('Email') }}:</span> {{ isset($customer_detail->email) ? $customer_detail->email : '' }}</div>
            @endif
            @if(isset($details['customer']['phone_number']))
                <div><span class="font-medium">{{ __('Phone') }}:</span> {{ isset($customer_detail->phone) ? $customer_detail->phone : '' }}</div>
            @endif
        </div>
    </div>

    <!-- Store Details -->
    @if(isset($details['store']['details']))
        <div class="border-b border-dashed border-gray-300 pb-4 mb-4">
            <div class="text-sm text-gray-700">
                <span class="font-medium">{{ __('Store') }}:</span> {!! $details['store']['details'] !!}
            </div>
        </div>
    @endif

    <!-- Items Section -->
    <div class="mb-6">
        <h3 class="font-semibold text-gray-900 mb-3 text-center border-b border-dashed border-gray-300 pb-2">{{ __('Items') }}</h3>
        
        @foreach ($sales['data'] as $key => $value)
            <div class="mb-4 pb-3 border-b border-dotted border-gray-200">
                <div class="font-medium text-gray-900 mb-2">{{ $value['product_name'] }}</div>
                
                <div class="space-y-1 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">{{ __('Quantity') }}:</span>
                        <span class="text-gray-900">{{ $value['quantity'] }}</span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600">{{ __('Price') }}:</span>
                        <span class="text-gray-900">{{ $value['price'] }}</span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600">{{ __('Tax') }}:</span>
                        <span class="text-gray-900">
                            @if(!empty($value['tax']))
                                @foreach($value['tax'] as $tax)
                                    {{ $tax['tax_name'] }} {{ $tax['tax'] }}%{{ !$loop->last ? ', ' : '' }}
                                @endforeach
                            @else
                                -
                            @endif
                        </span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600">{{ __('Tax Amount') }}:</span>
                        <span class="text-gray-900">{{ $value['tax_amount'] }}</span>
                    </div>
                    
                    <div class="flex justify-between font-medium pt-1 border-t border-gray-200">
                        <span class="text-gray-900">{{ __('Sub Total') }}:</span>
                        <span class="text-gray-900">{{ $value['subtotal'] }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Totals Section -->
    <div class="border-t-2 border-dashed border-gray-300 pt-4 mb-6">
        <div class="space-y-2">
            <div class="flex justify-between text-lg">
                <span class="font-semibold text-gray-900">{{ __('Discount') }}:</span>
                <span class="font-semibold text-red-600">-{{ $sales['discount'] }}</span>
            </div>
            
            <div class="flex justify-between text-xl font-bold border-t border-gray-300 pt-2">
                <span class="text-gray-900">{{ __('Total') }}:</span>
                <span class="text-gray-900">{{ $sales['total'] }}</span>
            </div>
        </div>
    </div>

    <!-- Footer Message -->
    <div class="text-center border-t-2 border-dashed border-gray-300 pt-4">
        <p class="text-sm text-gray-600 font-medium">{{ __('Thank You For Shopping With Us. Please visit again.') }}</p>
    </div>
</div>

<!-- Print Button (Hidden in print) -->
<div class="print:hidden flex justify-center pt-4 border-t border-gray-200">
    <x-button.index type="button" onclick="printReceipt()" variant="default" class="px-6">
        <x-icons name="printer" class="h-4 w-4 mr-2" />
        {{ __('Print') }}
    </x-button.index>
</div>

<style>
    @media print {
        body * {
            visibility: hidden;
        }
        #printarea, #printarea * {
            visibility: visible;
        }
        #printarea {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        h1 {
            font-size: 16px !important;
            margin: 5px 0 !important;
        }
        .text-2xl {
            font-size: 16px !important;
        }
        .mb-4, .mb-6 {
            margin-bottom: 8px !important;
        }
        .pb-4 {
            padding-bottom: 8px !important;
        }
    }
</style>

<script>
    var printExecuted = false;
    function printReceipt() {
        if (printExecuted) return;
        printExecuted = true;
        setTimeout(() => {
            window.print();
            printExecuted = false;
        }, 100);
    }
</script>