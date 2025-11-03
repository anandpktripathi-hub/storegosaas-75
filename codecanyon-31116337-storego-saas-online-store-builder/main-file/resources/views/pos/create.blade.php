@php
    $logo=\App\Models\Utility::get_file('uploads/logo');
    $company_logo=Utility::getValByName('company_logo_dark');
@endphp
@if (!empty($sales) && count($sales['data']) > 0)
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm">
        <div class="p-6">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row justify-between items-start mb-6">
                <div class="mb-4 sm:mb-0">
                    <img src="{{$logo.'/'.(isset($company_logo) && !empty($company_logo)?$company_logo:'logo-dark.png')}}" class="h-12 w-auto" alt="Logo">
                </div>
                <div class="text-right">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">#{{ $details['pos_id'] }}</h1>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('Date') }}: {{ $details['date'] }}</p>
                </div>
            </div>

            <!-- Store Info -->
            <div class="mb-6">
                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                    <h3 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">{{ __('Store Name') }}</h3>
                    <div class="text-gray-700 dark:text-gray-300">{!! $details['store']['name'] !!}</div>
                </div>
            </div>

            <!-- Customer Details -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
                <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4">
                    <h4 class="font-semibold text-blue-900 dark:text-blue-100 mb-2">{{ __('Billed To') }}</h4>
                    <div class="text-blue-800 dark:text-blue-200 text-sm">{!! $details['customer']['details'] !!}</div>
                </div>
                
                @if(!empty($details['customer']['shippdetails']))
                    <div class="bg-green-50 dark:bg-green-900/20 rounded-lg p-4">
                        <h4 class="font-semibold text-green-900 dark:text-green-100 mb-2">{{ __('Shipped To') }}</h4>
                        <div class="text-green-800 dark:text-green-200 text-sm">{!! $details['customer']['shippdetails'] !!}</div>
                    </div>
                @endif
                
                <div class="bg-purple-50 dark:bg-purple-900/20 rounded-lg p-4">
                    <h4 class="font-semibold text-purple-900 dark:text-purple-100 mb-2">{{ __('From') }}</h4>
                    <div class="text-purple-800 dark:text-purple-200 text-sm">{!! $details['user']['details'] !!}</div>
                </div>
            </div>

            <!-- Items Table -->
            <div class="overflow-x-auto mb-6">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-700">
                            <th class="text-left p-3 font-semibold text-gray-900 dark:text-gray-100 border-b dark:border-gray-600">{{ __('Items') }}</th>
                            <th class="text-center p-3 font-semibold text-gray-900 dark:text-gray-100 border-b dark:border-gray-600">{{ __('Qty') }}</th>
                            <th class="text-right p-3 font-semibold text-gray-900 dark:text-gray-100 border-b dark:border-gray-600">{{ __('Price') }}</th>
                            <th class="text-center p-3 font-semibold text-gray-900 dark:text-gray-100 border-b dark:border-gray-600">{{ __('Tax') }}</th>
                            <th class="text-right p-3 font-semibold text-gray-900 dark:text-gray-100 border-b dark:border-gray-600">{{ __('Tax Amount') }}</th>
                            <th class="text-right p-3 font-semibold text-gray-900 dark:text-gray-100 border-b dark:border-gray-600">{{ __('Total') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sales['data'] as $key => $value)
                            <tr class="border-b dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700">
                                <td class="p-3 text-gray-900 dark:text-gray-100">{{ $value['product_name'] }}</td>
                                <td class="p-3 text-center text-gray-700 dark:text-gray-300">{{ $value['quantity'] }}</td>
                                <td class="p-3 text-right text-gray-700 dark:text-gray-300">{{ $value['price'] }}</td>
                                <td class="p-3 text-center">
                                    @if(!empty($value['tax']))
                                        @foreach($value['tax'] as $tax)
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200 mb-1">{{ $tax['tax_name'] }} {{ $tax['tax'] }}%</span>
                                        @endforeach
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="p-3 text-right text-gray-700 dark:text-gray-300">{{ $value['tax_amount'] }}</td>
                                <td class="p-3 text-right font-semibold text-gray-900 dark:text-gray-100">{{ $value['subtotal'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50 dark:bg-gray-700">
                        <tr class="border-t-2 dark:border-gray-600">
                            <td colspan="5" class="p-3 text-right font-semibold text-gray-900 dark:text-gray-100">{{ __('Sub Total') }}</td>
                            <td class="p-3 text-right font-semibold text-gray-900 dark:text-gray-100">{{ $sales['sub_total'] }}</td>
                        </tr>
                        <tr>
                            <td colspan="5" class="p-3 text-right font-semibold text-gray-900 dark:text-gray-100">{{ __('Discount') }}</td>
                            <td class="p-3 text-right font-semibold text-red-600 dark:text-red-400">-{{ $sales['discount'] }}</td>
                        </tr>
                        <tr class="border-t-2 dark:border-gray-600">
                            <td colspan="5" class="p-3 text-right text-lg font-bold text-gray-900 dark:text-gray-100">{{ __('Total') }}</td>
                            <td class="p-3 text-right text-lg font-bold text-primary">{{ $sales['total'] }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            @if ($details['pay'] == 'show')
                <div class="flex justify-end">
                    <x-button.index type="button" variant="default" class="payment-done-btn">
                        <x-icons name="credit-card" class="h-4 w-4 mr-2" />
                        {{ __('Cash Payment') }}
                    </x-button.index>
                </div>
            @endif
        </div>
    </div>
@else
    <div class="text-center py-12">
        <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center">
            <x-icons name="receipt" class="h-8 w-8 text-gray-400" />
        </div>
        <h3 class="text-lg font-medium mb-1">{{ __('No Invoice Data') }}</h3>
        <p class="text-gray-500 dark:text-gray-400 text-sm">{{ __('Unable to generate invoice') }}</p>
    </div>
@endif
{{-- 
@push('script-page')
    <script type="text/javascript" src="{{ asset('custom/js/html2pdf.bundle.min.js') }}"></script>
    <script>

        var filename = $('#filename').val()

        function saveAsPDF() {
            var element = document.getElementById('printableArea');
            var opt = {
                margin: 0.3,
                filename: filename,
                image: {type: 'jpeg', quality: 1},
                html2canvas: {scale: 4, dpi: 72, letterRendering: true},
                jsPDF: {unit: 'in', format: 'A2'}
            };
            html2pdf().set(opt).from(element).save();
        }

        $(document).on('click', '.payment-done-btn', function (e) {
            $('.modal-dialog').removeClass('modal-xl');
            e.preventDefault();
            var ele = $(this);
            $.ajax({
                url: "{{ route('pos.data.store') }}",
                method: 'GET',
                data: {
                    vc_name: $('#vc_name_hidden').val(),
                    store_id: $('#store_id').val(),
                    discount : $('#discount_hidden').val(),
                    price:$('.totalamount').text(),
                },
                beforeSend: function () {
                    ele.remove();
                },
                success: function (data) {
                    if (data.code == 200) {
                        $('#carthtml').load(document.URL +  ' #carthtml');
                        show_toastr('success', data.success, 'success')
                    }
                },
                error: function (data) {
                    data = data.responseJSON;
                    show_toastr('{{ __("Error") }}', data.error, 'error');
                }
            });
        });
    </script>
@endpush --}}