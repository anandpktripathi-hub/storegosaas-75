@extends('layouts-1.admin')

@php
    $pageTitle = __('Order Summary');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Plans'), 'url' => 'plans', 'active' => false],
        ['title' => __('Order Summary'), 'active' => true]
    ];

    $dir = asset(Storage::url('uploads/plan'));
    $dir_payment = asset(Storage::url('uploads/payments'));
@endphp

@push('css-page')
    <style>
        /* Custom styles for active tab */
        [data-slot="tabs-trigger"].active {
            background-color: var(--muted);
            font-weight: 500;
        }
    </style>
@endpush

@push('script-page')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Handle tab navigation with scrolling
            const tabs = document.querySelectorAll('[data-slot="tabs-trigger"]');
            const sections = document.querySelectorAll('.scrollspy-section');
            
            // Click handler for tabs
            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-value');
                    const targetSection = document.getElementById(targetId);
                    
                    if (targetSection) {
                        // Smooth scroll to the section
                        targetSection.scrollIntoView({ behavior: 'smooth' });
                    }
                });
            });
            
            // ScrollSpy functionality
            function setActiveTab() {
                let currentSection = '';
                
                sections.forEach(section => {
                    const sectionTop = section.offsetTop;
                    const sectionHeight = section.clientHeight;
                    
                    // Check if we've scrolled to this section (with some offset for better UX)
                    if (window.scrollY >= (sectionTop - 100)) {
                        currentSection = section.getAttribute('id');
                    }
                });
                
                // Update active tab
                if (currentSection) {
                    tabs.forEach(tab => {
                        // Remove active class from all tabs
                        tab.classList.remove('bg-muted', 'font-medium');
                        
                        // Add active class to current tab
                        if (tab.getAttribute('data-value') === currentSection) {
                            tab.classList.add('bg-muted', 'font-medium');
                        }
                    });
                }
            }
            
            // Set active tab on page load
            setActiveTab();
            
            // Set active tab on scroll
            window.addEventListener('scroll', setActiveTab);
        });
    </script>

    <script src="https://js.stripe.com/v3/"></script>
    <script src="https://js.paystack.co/v1/inline.js"></script>
    <script src="https://api.ravepay.co/flwv3-pug/getpaidx/api/flwpbf-inline.js"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        var type = window.location.hash.substr(1);
        $('.list-group-item').removeClass('active');
        $('.list-group-item').removeClass('text-primary');
        if (type != '') {
            $('a[href="#' + type + '"]').addClass('active').removeClass('text-primary');
        } else {
            $('.list-group-item:eq(0)').addClass('active').removeClass('text-primary');
        }

        $(document).on('click', '.list-group-item', function() {
            $('.list-group-item').removeClass('active');
            $('.list-group-item').removeClass('text-primary');
            setTimeout(() => {
                $(this).addClass('active').removeClass('text-primary');
            }, 10);
        });


        $(document).ready(function () {
            $(document).on('click', '.apply-coupon', function () {
            var ele = $(this);
            var coupon = ele.closest('.row').find('.coupon').val();
            console.log(coupon);
            
            $.ajax({
                url: '{{route('apply.coupon')}}',
                datType: 'json',
                data: {
                    plan_id: '{{\Illuminate\Support\Facades\Crypt::encrypt($plan->id)}}',
                    coupon: coupon
                },
                success: function (data) {
                console.log('done', data);
                
                    if(ele.closest($('#payfast-form')).length == 1){
                        get_payfast_status(data.price,coupon);
                    }
                    $('.final-price').val(data.price);
                    $('.price-final').text(data.price);
                    $('#final_price_pay').val(data.price);
                    $('#mollie_total_price').val(data.price);
                    $('#skrill_total_price').val(data.price);
                    $('#coingate_total_price').val(data.price);
                   // $('#stripe_coupon, #paypal_coupon, #skrill_coupon,#coingate_coupon,#toyyibpay_coupan').val(coupon);
                    if (data.is_success == true) {
                        show_toastr('Success', data.message, 'success');
                    } else if (data.is_success == false) {
                        show_toastr('Error', data.message, 'error');
                    } else {
                        show_toastr('Error', 'Coupon code is required', 'error');
                    }
                }
            })
        });
    });
    </script>
    @if(isset($admin_payments_details['is_stripe_enabled']) && $admin_payments_details['is_stripe_enabled']=='on')
        <script type="text/javascript">
            var stripe = Stripe('{{ isset($admin_payments_details['stripe_key']) ? $admin_payments_details['stripe_key'] : '' }}');
            var elements = stripe.elements();
            // Custom styling can be passed to options when creating an Element.
            var style = {
                base: {
                    // Add your base input styles here. For example:
                    fontSize: '14px',
                    color: '#32325d',
                },
            };

            // Create an instance of the card Element.
            var card = elements.create('card', {style: style});
            // Add an instance of the card Element into the `card-element` <div>.
            card.mount('#card-element');

            // Create a token or display an error when the form is submitted.
            var form = document.getElementById('payment-form');
            form.addEventListener('submit', function (event) {
                event.preventDefault();

                stripe.createToken(card).then(function (result) {
                    if (result.error) {
                        $("#card-errors").html(result.error.message);
                        show_toastr('Error', result.error.message, 'error');
                    } else {
                        // Send the token to your server.
                        stripeTokenHandler(result.token);
                    }
                });
            });

            function stripeTokenHandler(token) {
                // Insert the token ID into the form so it gets submitted to the server
                var form = document.getElementById('payment-form');
                var hiddenInput = document.createElement('input');
                hiddenInput.setAttribute('type', 'hidden');
                hiddenInput.setAttribute('name', 'stripeToken');
                hiddenInput.setAttribute('value', token.id);
                form.appendChild(hiddenInput);

                // Submit the form
                form.submit();
            }
        </script>
    @endif

    <script>
        function preparePayment(ele, payment) {
            // var coupon = $(ele).closest('.row').find('.coupon').val();
            var coupon = $(ele).val();
            var amount = 0;
            $.ajax({
                url: '{{route('plan.prepare.amount')}}',
                datType: 'json',
                data: {
                    plan_id: '{{\Illuminate\Support\Facades\Crypt::encrypt($plan->id)}}',
                    coupon: coupon
                },
                success: function (data) {

                    if (data.is_success == true) {
                        amount = data.price;
                        $('#coupon_use_id').val(data.coupon_id);
                        if (payment == 'paystack') {
                            payWithPaystack(amount);
                        }
                        if (payment == 'flutterwave') {
                            payWithRave(amount);
                        }
                        if (payment == 'razorpay') {
                            payRazorPay(amount);
                        }
                        if (payment == 'mercado') {
                            payMercado(amount);
                        }
                    } else {
                        show_toastr('Error', 'Paymenent request failed', 'error');
                    }

                }
            })
        }
    </script>

    @if(isset($admin_payments_details['is_paystack_enabled']) && $admin_payments_details['is_paystack_enabled']=='on')
        <script>
            function payWithPaystack(amount) {
                var coupon_id = $('#coupon_use_id').val();
                var paystack_callback = "{{ url('/paystack-plan') }}";
                var handler = PaystackPop.setup({
                    key: '{{ $admin_payments_details['paystack_public_key']  }}',
                    email: '{{Auth::user()->email}}',
                    amount: amount * 100,
                    currency: '{{ isset($admin_payments_details['currency']) && !empty($admin_payments_details['currency']) ? $admin_payments_details['currency'] : "USD" }}',
                    ref: 'pay_ref_id' + Math.floor((Math.random() * 1000000000) +
                        1
                    ),
                    // generates a pseudo-unique reference. Please replace with a reference you generated. Or remove the line entirely so our API will generate one for you
                    metadata: {
                        custom_fields: [{
                            display_name: "Mobile Number",
                            variable_name: "mobile_number",
                        }]
                    },

                    callback: function (response) {
                        {{--console.log(paystack_callback +'/'+ response.reference + '/' + '{{\Illuminate\Support\Facades\Crypt::encrypt($plan->id)}}');--}}
                            window.location.href = paystack_callback + '/' + response.reference + '/' + '{{\Illuminate\Support\Facades\Crypt::encrypt($plan->id)}}?coupon_id=' + coupon_id;
                    },
                    onClose: function () {
                        alert('window closed');
                    }
                });
                handler.openIframe();
            }
        </script>
    @endif

    @if(isset($admin_payments_details['is_flutterwave_enabled']) && $admin_payments_details['is_flutterwave_enabled']=='on')
        {{-- Flutterwave JAVASCRIPT FUNCTION --}}
        <script>
            function payWithRave(amount) {
                var coupon_id = $('#coupon_use_id').val();
                var API_publicKey = '{{ $admin_payments_details['flutterwave_public_key']  }}';
                var nowTim = "{{ date('d-m-Y-h-i-a') }}";
                var flutter_callback = "{{ url('/flutterwave-plan') }}";
                var x = getpaidSetup({
                    PBFPubKey: API_publicKey,
                    customer_email: '{{Auth::user()->email}}',
                    amount: amount,
                    currency: '{{isset($admin_payments_details['currency']) && !empty($admin_payments_details['currency']) ? $admin_payments_details['currency'] : "USD"}}',
                    txref: nowTim + '__' + Math.floor((Math.random() * 1000000000)) + 'fluttpay_online-' +
                    {{ date('Y-m-d') }},
                    meta: [{
                        metaname: "payment_id",
                        metavalue: "id"
                    }],
                    onclose: function () {
                    },
                    callback: function (response) {

                        var txref = response.tx.txRef;

                        if (
                            response.tx.chargeResponseCode == "00" ||
                            response.tx.chargeResponseCode == "0"
                        ) {
                            window.location.href = flutter_callback + '/' + txref + '/' + '{{\Illuminate\Support\Facades\Crypt::encrypt($plan->id)}}?coupon_id=' + coupon_id;
                        } else {
                            // redirect to a failure page.
                        }
                        x.close(); // use this to close the modal immediately after payment.
                    }
                });
            }
        </script>
    @endif

    @if(isset($admin_payments_details['is_razorpay_enabled']) && $admin_payments_details['is_razorpay_enabled']=='on')
        {{-- Razorpay JAVASCRIPT FUNCTION --}}
        @php
            $logo         =asset(Storage::url('uploads/logo/'));
            $company_logo =\App\Models\Utility::getValByName('company_logo');
        @endphp
        <script>
            function payRazorPay(amount) {
                var razorPay_callback = '{{url('razorpay-plan')}}';
                var totalAmount = amount * 100;
                var coupon_id = $('#coupon_use_id').val();
                var options = {
                    "key": "{{ $admin_payments_details['razorpay_public_key']  }}", // your Razorpay Key Id
                    "amount": totalAmount,
                    "name": 'Plan',
                    "currency": '{{ isset($admin_payments_details['currency']) && !empty($admin_payments_details['currency']) ? $admin_payments_details['currency'] : "USD" }}',
                    "description": "",
                    "image": "{{$logo.'/'.(isset($company_logo) && !empty($company_logo)?$company_logo:'logo-dark.png')}}",
                    "handler": function (response) {
                        window.location.href = razorPay_callback + '/' + response.razorpay_payment_id + '/' + '{{\Illuminate\Support\Facades\Crypt::encrypt($plan->id)}}?coupon_id=' + coupon_id;
                    },
                    "theme": {
                        "color": "#528FF0"
                    }
                };
                var rzp1 = new Razorpay(options);
                rzp1.open();
            }
        </script>
    @endif

    @if(isset($admin_payments_details['is_mercado_enabled']) && $admin_payments_details['is_mercado_enabled']=='on')
        {{-- Mercado JAVASCRIPT FUNCTION --}}
        <script>
            function payMercado(amount) {
                var coupon_id = $('#coupon_use_id').val();
                var data = {
                    coupon_id: coupon_id,
                    total_price: amount,
                    plan: {{$plan->id}},
                }
                $.ajax({
                    url: '{{ route('mercadopago.prepare.plan') }}',
                    method: 'POST',
                    data: data,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (data) {
                        if (data.status == 'success') {
                            window.location.href = data.url;
                        } else {
                            show_toastr("Error", data.error, data["status"]);
                        }
                    }
                });
            }
        </script>
    @endif

    @if (isset($admin_payments_details['is_payfast_enabled']) && $admin_payments_details['is_payfast_enabled'] == 'on' && !empty($admin_payments_details['payfast_merchant_id']) && !empty($admin_payments_details['payfast_merchant_key']))
        <script>
            $(document).ready(function(){
                get_payfast_status(amount = 0,coupon = null);
            })

            function get_payfast_status(amount,coupon){
                var plan_id = $('#plan_id').val();

                $.ajax({
                    url: '{{ route('payfast.payment') }}',
                    method: 'POST',
                    data : {
                        'plan_id' : plan_id,
                        'coupon_amount' : amount,
                        'coupon_code' : coupon
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (data) {

                        if (data.success == true) {
                            $('#get-payfast-inputs').append(data.inputs);

                        }else{
                            show_toastr('Error', data.inputs, 'error')
                        }
                    }
                });
            }
        </script>
    @endif

    @if (isset($admin_payments_details['is_khalti_enabled']) && $admin_payments_details['is_khalti_enabled'] == 'on')
        <script src="https://khalti.s3.ap-south-1.amazonaws.com/KPG/dist/2020.12.17.0.0.0/khalti-checkout.iffe.js"></script>

        <script>
            var config = {
                "publicKey": "{{ isset($admin_payments_details['khalti_public_key']) ? $admin_payments_details['khalti_public_key'] : '' }}",
                "productIdentity": "1234567890",
                "productName": "demo",
                "productUrl": "{{ env('APP_URL') }}",
                "paymentPreference": [
                    "KHALTI",
                    "EBANKING",
                    "MOBILE_BANKING",
                    "CONNECT_IPS",
                    "SCT",
                ],
                "eventHandler": {
                    onSuccess(payload) {
                        if (payload.status == 200) {
                            $.ajaxSetup({
                                headers: {
                                    'X-CSRF-Token': '{{ csrf_token() }}'
                                }
                            });
                            $.ajax({
                                url: "{{ route('plan.get.khalti.status') }}",
                                method: 'POST',
                                data: {
                                    'payload': payload,
                                    'coupon_code': $('#khalti_coupan').val(),
                                    'plan_id': $('.khalti_plan_id').val(),
                                },
                                success: function(data) {
                                    if (data.status_code === 200) {

                                        show_toastr('Success', 'Plan activated Successfully!', 'success');
                                        setTimeout(() => {
                                            window.location.href = "{{ route('plans.index') }}";
                                        }, 1000);
                                    } else {
                                        show_toastr('Error', 'Payment Failed', 'error');
                                    }
                                },
                                error: function(err) {
                                    show_toastr('Error', err.response, 'error');
                                },
                            });
                        }
                    },
                    onError(error) {
                        show_toastr('Error', error, 'error')
                    },
                    onClose() {}
                }

            };

            var checkout = new KhaltiCheckout(config);

            $(document).on("click", "#pay_with_khalti", function(event) {
                event.preventDefault()
                var coupon_code = $('#khalti_coupan').val();
                var plan_id = $('.khalti_plan_id').val();
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    url: "{{ route('plan.pay.with.khalti') }}",
                    method: 'POST',
                    data: {
                        'coupon_code': coupon_code,
                        'plan_id': plan_id,
                    },
                    success: function(data) {
                        if (data == 0) {
                            show_toastr('Success', 'Plan Successfully Activated', 'success');
                            setTimeout(() => {
                                window.location.href = '{{ route('plans.index') }}';
                            }, 1000);
                        } else {
                            let price = data * 100;
                            checkout.show({
                                amount: price
                            });
                        }
                    }
                });
            })
        </script>
    @endif
@endpush

@section('content')
<x-input.input type="hidden" id="coupon_use_id" name="user_coupon_id"/>
<!-- Main Content -->
<main class="flex-1">
    <div class="flex flex-col gap-4 p-4">
        
        <div class="flex flex-col md:flex-row gap-6">
            <!-- Vertical Tabs Navigation -->
            <div class="w-full md:w-72 shrink-0">
                <div class="sticky top-4">
                    <div class="bg-card border rounded-lg overflow-hidden shadow-sm">
                        <div class="p-4 border-b bg-muted/40">
                            <h3 class="font-medium flex items-center gap-2">
                                {{-- <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5">
                                    <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg> --}}
                                {{ __('Payment List') }}
                            </h3>
                        </div>
                        <x-tabs.index class="w-full" id="settings-tabs">
                            <div class="p-2 space-y-1">
                                @if (isset($admin_payments_details['is_stripe_enabled']) && $admin_payments_details['is_stripe_enabled'] == 'on')
                                    <x-tabs.trigger value="stripe_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('Stripe') }}</span>
                                    </x-tabs.trigger>
                                @endif

                                @if (isset($admin_payments_details['manually_enabled']) && $admin_payments_details['manually_enabled'] == 'on')
                                    <x-tabs.trigger value="manually_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('Manually Payment') }}</span>
                                    </x-tabs.trigger>
                                @endif

                                @if (isset($admin_payments_details['enable_bank']) && $admin_payments_details['enable_bank'] == 'on')
                                    <x-tabs.trigger value="bank_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('Bank Transfer') }}</span>
                                    </x-tabs.trigger>
                                @endif

                                @if (isset($admin_payments_details['is_paypal_enabled']) && $admin_payments_details['is_paypal_enabled'] == 'on')
                                    <x-tabs.trigger value="paypal_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('Paypal') }}</span>
                                    </x-tabs.trigger>
                                @endif

                                @if (isset($admin_payments_details['is_paystack_enabled']) && $admin_payments_details['is_paystack_enabled'] == 'on')
                                    <x-tabs.trigger value="paystack_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('Paystack') }}</span>
                                    </x-tabs.trigger>
                                @endif

                                @if (isset($admin_payments_details['is_flutterwave_enabled']) && $admin_payments_details['is_flutterwave_enabled'] == 'on')
                                    <x-tabs.trigger value="flutterwave_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('Flutterwave') }}</span>
                                    </x-tabs.trigger>
                                @endif

                                @if (isset($admin_payments_details['is_razorpay_enabled']) && $admin_payments_details['is_razorpay_enabled'] == 'on')
                                    <x-tabs.trigger value="razorpay_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('Razorpay') }}</span>
                                    </x-tabs.trigger>
                                @endif

                                @if (isset($admin_payments_details['is_mercado_enabled']) && $admin_payments_details['is_mercado_enabled'] == 'on')
                                    <x-tabs.trigger value="mercado_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('Mercado Pago') }}</span>
                                    </x-tabs.trigger>
                                @endif
                                
                                @if (isset($admin_payments_details['is_paytm_enabled']) && $admin_payments_details['is_paytm_enabled'] == 'on')
                                    <x-tabs.trigger value="paytm_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('Paytm') }}</span>
                                    </x-tabs.trigger>
                                @endif

                                @if (isset($admin_payments_details['is_mollie_enabled']) && $admin_payments_details['is_mollie_enabled'] == 'on')
                                    <x-tabs.trigger value="mollie_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('Mollie') }}</span>
                                    </x-tabs.trigger>
                                @endif

                                @if (isset($admin_payments_details['is_skrill_enabled']) && $admin_payments_details['is_skrill_enabled'] == 'on')
                                    <x-tabs.trigger value="skrill_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('Skrill') }}</span>
                                    </x-tabs.trigger>
                                @endif

                                @if (isset($admin_payments_details['is_coingate_enabled']) && $admin_payments_details['is_coingate_enabled'] == 'on')
                                    <x-tabs.trigger value="coingate_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('Coingate') }}</span>
                                    </x-tabs.trigger>
                                @endif

                                @if (isset($admin_payments_details['is_paymentwall_enabled']) && $admin_payments_details['is_paymentwall_enabled'] == 'on')
                                    <x-tabs.trigger value="paymentwall_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('Paymentwall') }}</span>
                                    </x-tabs.trigger>
                                @endif

                                @if (isset($admin_payments_details['is_toyyibpay_enabled']) && $admin_payments_details['is_toyyibpay_enabled'] == 'on')
                                    <x-tabs.trigger value="toyyibpay_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('Toyyibpay') }}</span>
                                    </x-tabs.trigger>
                                @endif

                                @if (isset($admin_payments_details['is_payfast_enabled']) && $admin_payments_details['is_payfast_enabled'] == 'on')
                                    <x-tabs.trigger value="payfast_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('Payfast') }}</span>
                                    </x-tabs.trigger>
                                @endif

                                @if (isset($admin_payments_details['is_iyzipay_enabled']) && $admin_payments_details['is_iyzipay_enabled'] == 'on')
                                    <x-tabs.trigger value="iyzipay_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('Iyzipay') }}</span>
                                    </x-tabs.trigger>
                                @endif

                                @if (isset($admin_payments_details['is_paytab_enabled']) && $admin_payments_details['is_paytab_enabled'] == 'on')
                                    <x-tabs.trigger value="paytab_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('Paytab') }}</span>
                                    </x-tabs.trigger>
                                @endif

                                @if (isset($admin_payments_details['is_benefit_enabled']) && $admin_payments_details['is_benefit_enabled'] == 'on')
                                    <x-tabs.trigger value="benefit_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('Benefit') }}</span>
                                    </x-tabs.trigger>
                                @endif

                                @if (isset($admin_payments_details['is_cashfree_enabled']) && $admin_payments_details['is_cashfree_enabled'] == 'on')
                                    <x-tabs.trigger value="cashfree_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('Cashfree') }}</span>
                                    </x-tabs.trigger>
                                @endif

                                @if (isset($admin_payments_details['is_aamarpay_enabled']) && $admin_payments_details['is_aamarpay_enabled'] == 'on')
                                    <x-tabs.trigger value="aamarpay_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('Aamarpay') }}</span>
                                    </x-tabs.trigger>
                                @endif

                                @if (isset($admin_payments_details['is_paytr_enabled']) && $admin_payments_details['is_paytr_enabled'] == 'on')
                                    <x-tabs.trigger value="paytr_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('Paytr') }}</span>
                                    </x-tabs.trigger>
                                @endif

                                @if (isset($admin_payments_details['is_yookassa_enabled']) && $admin_payments_details['is_yookassa_enabled'] == 'on')
                                    <x-tabs.trigger value="yookassa_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('Yookassa') }}</span>
                                    </x-tabs.trigger>
                                @endif

                                @if (isset($admin_payments_details['is_midtrans_enabled']) && $admin_payments_details['is_midtrans_enabled'] == 'on')
                                    <x-tabs.trigger value="midtrans_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('Midtrans') }}</span>
                                    </x-tabs.trigger>
                                @endif

                                @if (isset($admin_payments_details['is_xendit_enabled']) && $admin_payments_details['is_xendit_enabled'] == 'on')
                                    <x-tabs.trigger value="xendit_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('Xendit') }}</span>
                                    </x-tabs.trigger>
                                @endif

                                @if (isset($admin_payments_details['is_nepalste_enabled']) && $admin_payments_details['is_nepalste_enabled'] == 'on')
                                    <x-tabs.trigger value="nepalste_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('Nepalste') }}</span>
                                    </x-tabs.trigger>
                                @endif

                                @if (isset($admin_payments_details['is_paiementpro_enabled']) && $admin_payments_details['is_paiementpro_enabled'] == 'on')
                                    <x-tabs.trigger value="paiementpro_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('Paiement Pro') }}</span>
                                    </x-tabs.trigger>
                                @endif

                                @if (isset($admin_payments_details['is_fedapay_enabled']) && $admin_payments_details['is_fedapay_enabled'] == 'on')
                                    <x-tabs.trigger value="fedapay_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('Fedapay') }}</span>
                                    </x-tabs.trigger>
                                @endif

                                @if (isset($admin_payments_details['is_payhere_enabled']) && $admin_payments_details['is_payhere_enabled'] == 'on')
                                    <x-tabs.trigger value="payhere_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('PayHere') }}</span>
                                    </x-tabs.trigger>
                                @endif

                                @if (isset($admin_payments_details['is_cinetpay_enabled']) && $admin_payments_details['is_cinetpay_enabled'] == 'on')
                                    <x-tabs.trigger value="cinetpay_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('CinetPay') }}</span>
                                    </x-tabs.trigger>
                                @endif

                                @if (isset($admin_payments_details['is_tap_enabled']) && $admin_payments_details['is_tap_enabled'] == 'on')
                                    <x-tabs.trigger value="tap_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('Tap') }}</span>
                                    </x-tabs.trigger>
                                @endif

                                @if (isset($admin_payments_details['is_authorizenet_enabled']) && $admin_payments_details['is_authorizenet_enabled'] == 'on')
                                    <x-tabs.trigger value="authorizenet_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('AuthorizeNet') }}</span>
                                    </x-tabs.trigger>
                                @endif

                                @if (isset($admin_payments_details['is_khalti_enabled']) && $admin_payments_details['is_khalti_enabled'] == 'on')
                                    <x-tabs.trigger value="khalti_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('Khalti') }}</span>
                                    </x-tabs.trigger>
                                @endif

                                @if (isset($admin_payments_details['is_ozow_enabled']) && $admin_payments_details['is_ozow_enabled'] == 'on')
                                    <x-tabs.trigger value="ozow_payment" class="justify-start w-full px-3 py-2.5 hover:bg-muted/50 rounded-md nav-link">
                                        <span>{{ __('Ozow') }}</span>
                                    </x-tabs.trigger>
                                @endif
                            </div>
                        </x-tabs.index>
                    </div>
                    <div class="bg-card border rounded-lg overflow-hidden shadow-sm mt-5">
                        <div class="group relative {{ $plan->is_active ? '' : 'opacity-80' }} transition-all duration-500 hover:scale-100">
                            <!-- Card Container -->
                            <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-white to-gray-50 dark:from-gray-800 dark:to-gray-900 p-1 shadow-lg hover:shadow-xl transition-shadow">
                                <!-- Inner Content -->
                                <div class="relative rounded-xl bg-white dark:bg-gray-900 p-5 shadow-inner">
                                    <!-- Plan Header -->
                                    <div class="mb-5">
                                        @if(\Auth::user()->type !== 'super admin' && isset($mostRecommendedPlan) && $mostRecommendedPlan->id == $plan->id)
                                            <span class="inline-flex items-center rounded-full bg-primary/10 px-3 py-1 text-xs font-medium text-primary mb-3">
                                                <x-icons name="star" class="mr-1" width="12" height="12" />
                                                {{ __('Recommended') }}
                                            </span>
                                        @endif
            
                                        <h3 class="text-2xl font-bold bg-gradient-to-r from-gray-900 to-gray-600 dark:from-white dark:to-gray-300 bg-clip-text text-transparent">
                                            {{ $plan->name }}
                                        </h3>
            
                                        <div class="mt-3 flex items-baseline">
                                            <span class="text-4xl font-bold tracking-tight">{{ isset($admin_payments_setting['currency_symbol']) ? $admin_payments_setting['currency_symbol'] : '$' }}{{ $plan->price }}</span>
                                            <span class="ml-1 text-sm text-muted-foreground">{{' / ' . __(\App\Models\Plan::$arrDuration[$plan->duration]) }}</span>
                                        </div>
            
                                        @if ($plan->trial == 'on')
                                            <p class="mt-2 text-sm text-muted-foreground"><span class="font-medium">{{ $plan->trial_days }} {{ __('days') }}</span> {{ __('free trial') }}</p>
                                        @else
                                            <p class="mt-2 text-sm text-muted-foreground"><span class="font-medium">{{ 0 }} {{ __('days') }}</span> {{ __('free trial') }}</p>
                                        @endif
            
                                        @if ($plan->description)
                                            <p class="mt-2 text-sm text-muted-foreground">
                                                <span class="font-medium">{{ $plan->description }}</span>
                                            </p>
                                        @endif
                                    </div>
            
                                    <div class="mb-5">
                                        <ul class="space-y-2.5">
                                            @if ($plan->enable_custdomain == 'on')
                                                <li class="flex items-center text-sm">
                                                    <span class="flex-shrink-0 h-5 w-5 rounded-full bg-primary/10 flex items-center justify-center mr-3">
                                                        <x-icons name="check" class="text-primary" width="12" height="12" />
                                                    </span>
                                                    <span>{{ __('Custom Domain') }}</span>
                                                </li>
                                            @else
                                                <li class="flex items-center text-sm text-red-500">
                                                    <span class="flex-shrink-0 h-5 w-5 rounded-full bg-muted/50 flex items-center justify-center mr-3">
                                                        <x-icons name="x" class="text-muted-foreground" width="12" height="12" />
                                                    </span>
                                                    <span class="text-muted-foreground">{{ __('Custom Domain') }}</span>
                                                </li>
                                            @endif
                                            @if ($plan->enable_custsubdomain == 'on')
                                                <li class="flex items-center text-sm">
                                                    <span class="flex-shrink-0 h-5 w-5 rounded-full bg-primary/10 flex items-center justify-center mr-3">
                                                        <x-icons name="check" class="text-primary" width="12" height="12" />
                                                    </span>
                                                    <span>{{ __('Sub Domain') }}</span>
                                                </li>
                                            @else
                                                <li class="flex items-center text-sm text-red-500">
                                                    <span class="flex-shrink-0 h-5 w-5 rounded-full bg-muted/50 flex items-center justify-center mr-3">
                                                        <x-icons name="x" class="text-muted-foreground" width="12" height="12" />
                                                    </span>
                                                    <span class="text-muted-foreground">{{ __('Sub Domain') }}</span>
                                                </li>
                                            @endif
                                            @if ($plan->shipping_method == 'on')
                                                <li class="flex items-center text-sm">
                                                    <span class="flex-shrink-0 h-5 w-5 rounded-full bg-primary/10 flex items-center justify-center mr-3">
                                                        <x-icons name="check" class="text-primary" width="12" height="12" />
                                                    </span>
                                                    <span>{{ __('Shipping Method') }}</span>
                                                </li>
                                            @else
                                                <li class="flex items-center text-sm text-red-500">
                                                    <span class="flex-shrink-0 h-5 w-5 rounded-full bg-muted/50 flex items-center justify-center mr-3">
                                                        <x-icons name="x" class="text-muted-foreground" width="12" height="12" />
                                                    </span>
                                                    <span class="text-muted-foreground">{{ __('Shipping Method') }}</span>
                                                </li>
                                            @endif
            
                                            @if ($plan->additional_page == 'on')
                                                <li class="flex items-center text-sm">
                                                    <span class="flex-shrink-0 h-5 w-5 rounded-full bg-primary/10 flex items-center justify-center mr-3">
                                                        <x-icons name="check" class="text-primary" width="12" height="12" />
                                                    </span>
                                                    <span>{{ __('Additional Page') }}</span>
                                                </li>
                                            @else
                                                <li class="flex items-center text-sm text-red-500">
                                                    <span class="flex-shrink-0 h-5 w-5 rounded-full bg-muted/50 flex items-center justify-center mr-3">
                                                        <x-icons name="x" class="text-muted-foreground" width="12" height="12" />
                                                    </span>
                                                    <span class="text-muted-foreground">{{ __('Additional Page') }}</span>
                                                </li>
                                            @endif
                                            @if ($plan->blog == 'on')
                                                <li class="flex items-center text-sm">
                                                    <span class="flex-shrink-0 h-5 w-5 rounded-full bg-primary/10 flex items-center justify-center mr-3">
                                                        <x-icons name="check" class="text-primary" width="12" height="12" />
                                                    </span>
                                                    <span>{{ __('Blog') }}</span>
                                                </li>
                                            @else
                                                <li class="flex items-center text-sm text-red-500">
                                                    <span class="flex-shrink-0 h-5 w-5 rounded-full bg-muted/50 flex items-center justify-center mr-3">
                                                        <x-icons name="x" class="text-muted-foreground" width="12" height="12" />
                                                    </span>
                                                    <span class="text-muted-foreground">{{ __('Blog') }}</span>
                                                </li>
                                            @endif
                                            @if ($plan->pwa_store == 'on')
                                                <li class="flex items-center text-sm">
                                                    <span class="flex-shrink-0 h-5 w-5 rounded-full bg-primary/10 flex items-center justify-center mr-3">
                                                        <x-icons name="check" class="text-primary" width="12" height="12" />
                                                    </span>
                                                    <span>{{ __('Progressive Web App (PWA)') }}</span>
                                                </li>
                                            @else
                                                <li class="flex items-center text-sm text-red-500">
                                                    <span class="flex-shrink-0 h-5 w-5 rounded-full bg-muted/50 flex items-center justify-center mr-3">
                                                        <x-icons name="x" class="text-muted-foreground" width="12" height="12" />
                                                    </span>
                                                    <span class="text-muted-foreground">{{ __('Progressive Web App (PWA)') }}</span>
                                                </li>
                                            @endif
            
                                            @if ($plan->enable_chatgpt == 'on')
                                                <li class="flex items-center text-sm">
                                                    <span class="flex-shrink-0 h-5 w-5 rounded-full bg-primary/10 flex items-center justify-center mr-3">
                                                        <x-icons name="check" class="text-primary" width="12" height="12" />
                                                    </span>
                                                    <span>{{ __('Chatgpt') }}</span>
                                                </li>
                                            @else
                                                <li class="flex items-center text-sm text-red-500">
                                                    <span class="flex-shrink-0 h-5 w-5 rounded-full bg-muted/50 flex items-center justify-center mr-3">
                                                        <x-icons name="x" class="text-muted-foreground" width="12" height="12" />
                                                    </span>
                                                    <span class="text-muted-foreground">{{ __('Chatgpt') }}</span>
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
            
                                    <div class="grid grid-cols-2 gap-2.5 mb-5">
                                        <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-800 dark:to-gray-700 rounded-xl p-2.5 transition-colors">
                                            <div class="text-xs text-muted-foreground uppercase tracking-wider">{{ __('Products') }}</div>
                                            @if ($plan->max_products == '-1')
                                                <div class="font-medium mt-0.5">{{ __('Unlimited') }}</div>
                                            @else
                                                <div class="font-medium mt-0.5">{{ $plan->max_products }}</div>
                                            @endif
                                        </div>
                                        <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-800 dark:to-gray-700 rounded-xl p-2.5 transition-colors">
                                            <div class="text-xs text-muted-foreground uppercase tracking-wider">{{ __('Stores') }}</div>
                                            @if ($plan->max_stores == '-1')
                                                <div class="font-medium mt-0.5">{{ __('Unlimited') }}</div>
                                            @else
                                                <div class="font-medium mt-0.5">{{ $plan->max_stores }}</div>
                                            @endif
                                        </div>
                                        <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-800 dark:to-gray-700 rounded-xl p-2.5 transition-colors">
                                            <div class="text-xs text-muted-foreground uppercase tracking-wider">{{ __('Users') }}</div>
                                            @if ($plan->max_users == '-1')
                                                <div class="font-medium mt-0.5">{{ __('Unlimited') }}</div>
                                            @else
                                                <div class="font-medium mt-0.5">{{ $plan->max_users }}</div>
                                            @endif
                                        </div>
                                        <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-800 dark:to-gray-700 rounded-xl p-2.5 transition-colors">
                                            <div class="text-xs text-muted-foreground uppercase tracking-wider">{{ __('Storage Limit') }}</div>
                                            @if ($plan->storage_limit == '-1')
                                                <div class="font-medium mt-0.5">{{ __('Unlimited') }}</div>
                                            @else
                                                <div class="font-medium mt-0.5">{{ $plan->storage_limit }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex-1">
                <div class="space-y-8">
                    {{-- stripe payment --}}
                    @if (isset($admin_payments_details['is_stripe_enabled']) && $admin_payments_details['is_stripe_enabled'] == 'on')
                        <section id="stripe_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('Stripe') }}</h2>
                                <hr class="border-t border-border mb-5" />

                                @if ($admin_payments_details['is_stripe_enabled'] == 'on' && !empty($admin_payments_details['stripe_key']) && !empty($admin_payments_details['stripe_secret']))
                                    <x-form.index action="{{ route('stripe.payment') }}" method="POST" enctype="multipart/form-data" id="payment-form" role="form" class="needs-validation" novalidate>
                                        <x-input.input type="hidden" name="total_price" value="{{ $plan->price }}" class="form-control final-price"/>
                                        <div class="grid grid-cols-1 gap-5 stripe-payment-div">
                                            <div class="grid grid-cols-1 gap-5">
                                                <div class="grid grid-cols-1 items-center">
                                                    <span class="font-medium">{{ __('Credit / Debit Card') }}</span>
                                                    <span class="text-sm">{{ __('Safe money transfer using your bank account. We support Mastercard, Visa, Discover and American express.') }}</span>
                                                </div>

                                                <div class="grid grid-cols-1 items-center">
                                                    <x-label for="card-name-on" class="block text-sm font-medium mb-1.5">{{ __('Name on card') }}</x-label>
                                                    <x-input.input type="text" name="name" id="card-name-on" placeholder="{{ \Auth::user()->name }}" class="w-full" />
                                                </div>

                                                <div class="grid grid-cols-1 items-center">
                                                    <div class="flex w-full rounded-md border border-input bg-background ring-offset-background placeholder:text-muted-foreground focus-within:ring-2 focus-within:ring-ring focus-within:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 h-10 px-3 py-2 text-sm items-center">
                                                        <div id="card-element" class="w-full">
                                                            <!-- A Stripe Element will be inserted here. -->
                                                        </div>
                                                    </div>
                                                    <div id="card-errors" class="text-sm text-red-500" role="alert"></div>
                                                </div>

                                                <div class="row grid grid-cols-1 items-center">
                                                    <x-label for="stripe_coupon" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                                    <div class="flex items-between gap-2">
                                                        <x-input.input type="text" name="coupon" id="stripe_coupon" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                                        <x-tooltip.index>
                                                            <x-tooltip.trigger>
                                                                <a href="javascript:void(0)" class="apply-coupon" data-toggle="tooltip" data-bs-placement="top"  data-bs-toggle="tooltip" title="{{ __('Apply') }}">
                                                                    <x-button.index type="button" class="px-6">
                                                                        <x-icons name="save" class="" width="14" height="14" />
                                                                    </x-button.index>
                                                                </a>
                                                            </x-tooltip.trigger>
                                                            <x-tooltip.content>
                                                                {{ __('Apply') }}
                                                            </x-tooltip.content>
                                                        </x-tooltip.index>
                                                    </div>
                                                </div>
                                                <div class="grid grid-cols-1 items-center">
                                                    <div class="error" style="display: none;">
                                                        <div class='alert-danger alert text-sm text-red-500'>
                                                            {{ __('Please correct the errors and try again.') }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="flex justify-end">
                                            <x-input.input type="hidden" name="plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />
                                            <x-button.index type="submit" class="px-6">
                                                {{ __('Pay Now') }}
                                            </x-button.index>
                                        </div>
                                    </x-form.index>
                                @endif
                            </div>
                        </section>
                    @endif
                    {{-- stripe payment end --}}

                    {{-- manually payment --}}
                    @if (!empty($admin_payments_details['manually_enabled']) && $admin_payments_details['manually_enabled'] == 'on'  )
                        <section id="manually_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('Manually') }}</h2>
                                <hr class="border-t border-border mb-5" />

                                <div class="grid grid-cols-1 gap-5 stripe-payment-div">
                                    <span class="font-medium text-sm">{{ __('Requesting manual payment for the planned amount for the subscriptions plan.') }}</span>
                                </div>
                                <div class="mt-8 flex justify-end">
                                    <x-tooltip.index>
                                        <x-tooltip.trigger>
                                            <a href="{{ route('send.request', [\Illuminate\Support\Facades\Crypt::encrypt($plan->id)]) }}">
                                                <x-button.index type="button" class="flex-1">
                                                    {{ __('Send Request') }}
                                                </x-button.index>
                                            </a>
                                        </x-tooltip.trigger>
                                        <x-tooltip.content>
                                            {{ __('Send Request') }}
                                        </x-tooltip.content>
                                    </x-tooltip.index>
                                </div>
                            </div>
                        </section>
                    @endif
                    {{-- manually payment end --}}

                    {{-- bank transfer payment --}}
                    @if (!empty($admin_payments_details['enable_bank'] ) && $admin_payments_details['enable_bank'] == 'on' && !empty($admin_payments_details['bank_number']) )
                        <section id="bank_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('Bank Transfer') }}</h2>
                                <hr class="border-t border-border mb-5" />

                                <x-form.index action="{{ route('plan.bank_transfer') }}" method="POST" enctype="multipart/form-data" id="bank_transfer_form" role="form" class="payment-method-form needs-validation" novalidate>
                                    <x-input.input type="hidden" name="total_price" value="{{ $plan->price }}" class="form-control final-price"/>
                                    <div class="grid grid-cols-1 gap-5 stripe-payment-div">
                                        <div class="grid grid-cols-1 gap-5">
                                            <div class="grid grid-cols-2 items-center">
                                                <div>
                                                    <x-label for="card-name-on" class="block text-sm font-medium mb-1.5">{{ __('Bank Details') }} :</x-label>
                                                    <span class="text-sm">{!! $admin_payments_details['bank_number'] !!}</span>
                                                </div>
                                                <div>
                                                    <x-label for="payment_receipt">{{ __('Payment Receipt') }} <x-required></x-required></x-label>
                                                    <x-file-upload.compact id="payment_receipt" name="payment_receipt" class="mt-1 block w-full border border-gray-200 rounded-md hover:border-primary transition-colors">
                                                    </x-file-upload.compact>
                                                    {{-- <div class="invalid-feedback">{{ __('invalid form file') }}</div> --}}
                                                </div>
                                            </div>

                                            <div class="row grid grid-cols-1 items-center">
                                                <x-label for="bank_coupon" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                                <div class="flex items-between gap-2">
                                                    <x-input.input type="text" name="coupon" id="bank_coupon" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                                    <x-tooltip.index>
                                                        <x-tooltip.trigger>
                                                            <x-button.index type="button" class="apply-coupon px-6">
                                                                <x-icons name="save" class="" width="14" height="14" />
                                                            </x-button.index>
                                                        </x-tooltip.trigger>
                                                        <x-tooltip.content>
                                                            {{ __('Apply') }}
                                                        </x-tooltip.content>
                                                    </x-tooltip.index>
                                                </div>
                                            </div>
                                            <div class="grid grid-cols-1 md:grid-cols-2 items-center">
                                                <div>
                                                    <x-label for="bank_coupon" class="mb-1.5">{{ __('Plan Price') }} :</x-label> 
                                                    <span class="paypal-final-price">
                                                        {{ isset($admin_payments_details['currency_symbol']) ? $admin_payments_details['currency_symbol'] : '$' }}{{ $plan->price }}
                                                    </span>
                                                </div>

                                                <div>
                                                    <x-label for="bank_coupon" class="mb-1.5">{{ __('Net Amount') }} :</x-label> 
                                                    <span class="final-price">
                                                        {{ isset($admin_payments_details['currency_symbol']) ? $admin_payments_details['currency_symbol'] : '$' }}<span class="price-final">{{ $plan->price }}</span>
                                                    </span><br>
                                                    <small class="text-sm">
                                                        {{ __('( After Coupon Apply )') }}
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="flex justify-end">
                                        <x-input.input type="hidden" name="plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />
                                        <x-button.index type="submit" class="px-6">
                                            {{ __('Pay Now') }}
                                        </x-button.index>
                                    </div>
                                </x-form.index>
                            </div>
                        </section>
                    @endif
                    {{-- bank transfer payment end --}}

                    {{-- paypal payment --}}
                    @if (isset($admin_payments_details['is_paypal_enabled']) && $admin_payments_details['is_paypal_enabled'] == 'on')
                        <section id="paypal_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('Paypal') }}</h2>
                                <hr class="border-t border-border mb-5" />

                                @if ($admin_payments_details['is_paypal_enabled'] == 'on' && !empty($admin_payments_details['paypal_client_id']) && !empty($admin_payments_details['paypal_secret_key']))
                                    <form action="{{ route('plan.pay.with.paypal') }}" method="POST" enctype="multipart/form-data" id="payment-form" role="form" class="needs-validation" novalidate>
                                        @csrf
                                        <x-input.input type="hidden" name="total_price" value="{{ $plan->price }}" class="form-control final-price"/>
                                        <div class="grid grid-cols-1 gap-5 stripe-payment-div">
                                            <div class="row grid grid-cols-1 items-center">
                                                <x-label for="paypal_coupon" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                                <div class="flex items-between gap-2">
                                                    <x-input.input type="text" name="coupon" id="paypal_coupon" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                                    <x-tooltip.index>
                                                        <x-tooltip.trigger>
                                                            <x-button.index type="button" class="apply-coupon px-6">
                                                                <x-icons name="save" class="" width="14" height="14" />
                                                            </x-button.index>
                                                        </x-tooltip.trigger>
                                                        <x-tooltip.content>
                                                            {{ __('Apply') }}
                                                        </x-tooltip.content>
                                                    </x-tooltip.index>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="mt-8 flex justify-end">
                                            <x-input.input type="hidden" name="plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />
                                            <x-button.index type="submit" class="px-6">
                                                {{ __('Pay Now') }}
                                            </x-button.index>
                                        </div>
                                    </form>
                                @endif
                            </div>
                        </section>
                    @endif
                    {{-- paypal payment end --}}

                    {{-- Paystack payment --}}
                    @if (isset($admin_payments_details['is_paystack_enabled']) && $admin_payments_details['is_paystack_enabled'] == 'on')
                        <section id="paystack_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('Paystack') }}</h2>
                                <hr class="border-t border-border mb-5" />

                                {{-- <x-form.index action="{{ route('plan.pay.with.paypal') }}" method="POST" enctype="multipart/form-data" id="payment-form" role="form" class="needs-validation" novalidate> --}}
                                    <x-input.input type="hidden" name="total_price" value="{{ $plan->price }}" class="form-control final-price"/>
                                    <div class="grid grid-cols-1 gap-5 stripe-payment-div">
                                        <div class="row grid grid-cols-1 items-center">
                                            <x-label for="paystack_coupon" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                            <div class="flex items-between gap-2">
                                                <x-input.input type="text" name="coupon" id="paystack_coupon" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                                <x-tooltip.index>
                                                    <x-tooltip.trigger>
                                                        <x-button.index type="button" class="apply-coupon px-6">
                                                            <x-icons name="save" class="" width="14" height="14" />
                                                        </x-button.index>
                                                    </x-tooltip.trigger>
                                                    <x-tooltip.content>
                                                        {{ __('Apply') }}
                                                    </x-tooltip.content>
                                                </x-tooltip.index>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-8 flex justify-end">
                                        <x-input.input type="hidden" name="plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />
                                        <x-button.index type="button" class="px-6" onclick="preparePayment('#paystack_coupon','paystack')">
                                            {{ __('Pay Now') }}
                                        </x-button.index>
                                    </div>
                                {{-- </x-form.index> --}}
                            </div>
                        </section>
                    @endif
                    {{-- Paystack payment end --}}

                    {{-- Flutterwave payment --}}
                    @if (isset($admin_payments_details['is_flutterwave_enabled']) && $admin_payments_details['is_flutterwave_enabled'] == 'on')
                        <section id="flutterwave_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('Flutterwave') }}</h2>
                                <hr class="border-t border-border mb-5" />

                                <x-input.input type="hidden" name="total_price" value="{{ $plan->price }}" class="form-control final-price"/>
                                <div class="grid grid-cols-1 gap-5 stripe-payment-div">
                                    <div class="row grid grid-cols-1 items-center">
                                        <x-label for="flutterwave_coupon" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                        <div class="flex items-between gap-2">
                                            <x-input.input type="text" name="coupon" id="flutterwave_coupon" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                            <x-tooltip.index>
                                                <x-tooltip.trigger>
                                                    <x-button.index type="button" class="apply-coupon px-6">
                                                        <x-icons name="save" class="" width="14" height="14" />
                                                    </x-button.index>
                                                </x-tooltip.trigger>
                                                <x-tooltip.content>
                                                    {{ __('Apply') }}
                                                </x-tooltip.content>
                                            </x-tooltip.index>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mt-8 flex justify-end">
                                    <x-input.input type="hidden" name="plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />
                                    <x-button.index type="button" class="px-6" onclick="preparePayment('#flutterwave_coupon','flutterwave')">
                                        {{ __('Pay Now') }}
                                    </x-button.index>
                                </div>
                            </div>
                        </section>
                    @endif
                    {{-- Flutterwave payment end --}}

                    {{-- Razorpay payment --}}
                    @if (isset($admin_payments_details['is_razorpay_enabled']) && $admin_payments_details['is_razorpay_enabled'] == 'on')
                        <section id="razorpay_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('Razorpay') }}</h2>
                                <hr class="border-t border-border mb-5" />

                                <x-input.input type="hidden" name="total_price" value="{{ $plan->price }}" class="form-control final-price"/>
                                <div class="grid grid-cols-1 gap-5 stripe-payment-div">
                                    <div class="row grid grid-cols-1 items-center">
                                        <x-label for="razorpay_coupon" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                        <div class="flex items-between gap-2">
                                            <x-input.input type="text" name="coupon" id="razorpay_coupon" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                            <x-tooltip.index>
                                                <x-tooltip.trigger>
                                                    <x-button.index type="button" class="apply-coupon px-6">
                                                        <x-icons name="save" class="" width="14" height="14" />
                                                    </x-button.index>
                                                </x-tooltip.trigger>
                                                <x-tooltip.content>
                                                    {{ __('Apply') }}
                                                </x-tooltip.content>
                                            </x-tooltip.index>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mt-8 flex justify-end">
                                    <x-input.input type="hidden" name="plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />
                                    <x-button.index type="button" class="px-6" onclick="preparePayment('#razorpay_coupon','razorpay')">
                                        {{ __('Pay Now') }}
                                    </x-button.index>
                                </div>
                            </div>
                        </section>
                    @endif
                    {{-- Razorpay payment end --}}

                    {{-- Mercado Pago payment --}}
                    @if (isset($admin_payments_details['is_mercado_enabled']) && $admin_payments_details['is_mercado_enabled'] == 'on')
                        <section id="mercado_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('Mercado Pago') }}</h2>
                                <hr class="border-t border-border mb-5" />

                                <form action="{{ route('plan.pay.with.paypal') }}" method="POST" enctype="multipart/form-data" id="payment-form" role="form" class="needs-validation" novalidate>
                                    @csrf
                                    <x-input.input type="hidden" name="total_price" value="{{ $plan->price }}" class="form-control final-price"/>
                                    <div class="grid grid-cols-1 gap-5 stripe-payment-div">
                                        <div class="row grid grid-cols-1 items-center">
                                            <x-label for="mercado_coupon" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                            <div class="flex items-between gap-2">
                                                <x-input.input type="text" name="coupon" id="mercado_coupon" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                                <x-tooltip.index>
                                                    <x-tooltip.trigger>
                                                        <x-button.index type="button" class="apply-coupon px-6">
                                                            <x-icons name="save" class="" width="14" height="14" />
                                                        </x-button.index>
                                                    </x-tooltip.trigger>
                                                    <x-tooltip.content>
                                                        {{ __('Apply') }}
                                                    </x-tooltip.content>
                                                </x-tooltip.index>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-8 flex justify-end">
                                        <x-input.input type="hidden" name="plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />
                                        <x-button.index type="button" class="px-6" onclick="preparePayment('#mercado_coupon','mercado')">
                                            {{ __('Pay Now') }}
                                        </x-button.index>
                                    </div>
                                </form>
                            </div>
                        </section>
                    @endif
                    {{-- Mercado Pago payment end --}}

                    {{-- Paytm payment --}}
                    @if (isset($admin_payments_details['is_paytm_enabled']) && $admin_payments_details['is_paytm_enabled'] == 'on')
                        <section id="paytm_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('Paytm') }}</h2>
                                <hr class="border-t border-border mb-5" />

                                <form action="{{ route('paytm.prepare.plan') }}" method="POST" enctype="multipart/form-data" id="payment-form" role="form" class="needs-validation" novalidate>
                                    @csrf
                                    <x-input.input type="hidden" name="total_price" id="paytm_total_price" value="{{ $plan->price }}" class="form-control final-price"/>
                                    <div class="grid grid-cols-1 gap-5 stripe-payment-div">
                                        <div class="grid grid-cols-1 gap-5">
                                            <div class="grid grid-cols-1 items-center">
                                                <x-label for="mobile_number" class="mb-1.5">{{ __('Mobile Number') }} <x-required></x-required></x-label>
                                                <x-input.input type="text" name="mobile_number" id="mobile_number"  placeholder="{{ __('Enter Mobile Number') }}" class="w-full" required />
                                            </div>

                                            <div class="row grid grid-cols-1 items-center">
                                                <x-label for="paytm_coupon" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                                <div class="flex items-between gap-2">
                                                    <x-input.input type="text" name="coupon" id="paytm_coupon" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                                    <x-tooltip.index>
                                                        <x-tooltip.trigger>
                                                            <x-button.index type="button" class="apply-coupon px-6">
                                                                <x-icons name="save" class="" width="14" height="14" />
                                                            </x-button.index>
                                                        </x-tooltip.trigger>
                                                        <x-tooltip.content>
                                                            {{ __('Apply') }}
                                                        </x-tooltip.content>
                                                    </x-tooltip.index>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-8 flex justify-end">
                                        <x-input.input type="hidden" name="plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />
                                        <x-button.index type="submit" class="px-6">
                                            {{ __('Pay Now') }}
                                        </x-button.index>
                                    </div>
                                </form>
                            </div>
                        </section>
                    @endif
                    {{-- Paytm payment end --}}

                    {{-- Mollie payment --}}
                    @if (isset($admin_payments_details['is_mollie_enabled']) && $admin_payments_details['is_mollie_enabled'] == 'on')
                        <section id="mollie_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('Mollie') }}</h2>
                                <hr class="border-t border-border mb-5" />

                                <form action="{{ route('mollie.prepare.plan') }}" method="POST" enctype="multipart/form-data" id="payment-form" role="form" class="needs-validation" novalidate>
                                    @csrf
                                    <x-input.input type="hidden" name="total_price" id="mollie_total_price" value="{{ $plan->price }}" class="form-control final-price"/>
                                    <div class="grid grid-cols-1 gap-5 stripe-payment-div">
                                        <div class="row grid grid-cols-1 items-center">
                                            <x-label for="mollie_coupon" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                            <div class="flex items-between gap-2">
                                                <x-input.input type="text" name="coupon" id="mollie_coupon" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                                <x-tooltip.index>
                                                    <x-tooltip.trigger>
                                                        <x-button.index type="button" class="apply-coupon px-6">
                                                            <x-icons name="save" class="" width="14" height="14" />
                                                        </x-button.index>
                                                    </x-tooltip.trigger>
                                                    <x-tooltip.content>
                                                        {{ __('Apply') }}
                                                    </x-tooltip.content>
                                                </x-tooltip.index>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-8 flex justify-end">
                                        <x-input.input type="hidden" name="plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />
                                        <x-button.index type="submit" class="px-6">
                                            {{ __('Pay Now') }}
                                        </x-button.index>
                                    </div>
                                </form>
                            </div>
                        </section>
                    @endif
                    {{-- Mollie payment end --}}

                    {{-- Skrill payment --}}
                    @if (isset($admin_payments_details['is_skrill_enabled']) && $admin_payments_details['is_skrill_enabled'] == 'on')
                        <section id="skrill_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('Skrill') }}</h2>
                                <hr class="border-t border-border mb-5" />

                                <form action="{{ route('skrill.prepare.plan') }}" method="POST" enctype="multipart/form-data" id="payment-form" role="form" class="needs-validation" novalidate>
                                    @csrf
                                    <x-input.input type="hidden" name="id" value="{{ date('Y-m-d') }}-{{ strtotime(date('Y-m-d H:i:s')) }}-payatm" />
                                    <x-input.input type="hidden" name="order_id" value="{{ str_pad(!empty($order->id) ? $order->id + 1 : 0 + 1, 4, '100', STR_PAD_LEFT) }}" />
                                    
                                    @php
                                        $skrill_data = [
                                            'transaction_id' => md5(date('Y-m-d') . strtotime('Y-m-d H:i:s') . 'user_id'),
                                            'user_id' => 'user_id',
                                            'amount' => 'amount',
                                            'currency' => 'currency',
                                        ];
                                        session()->put('skrill_data', $skrill_data);
                                    @endphp

                                    <x-input.input type="hidden" name="transaction_id" value="{{ date('Y-m-d') . strtotime('Y-m-d H:i:s') . 'user_id' }}" />
                                    <x-input.input type="hidden" name="total_price" id="skrill_total_price" value="{{ $plan->price }}" class="form-control final-price"/>
                                    <x-input.input type="hidden" name="plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />

                                    <div class="grid grid-cols-1 gap-5 stripe-payment-div">
                                        <div class="row grid grid-cols-1 items-center">
                                            <x-label for="skrill_coupon" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                            <div class="flex items-between gap-2">
                                                <x-input.input type="text" name="coupon" id="skrill_coupon" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                                <x-tooltip.index>
                                                    <x-tooltip.trigger>
                                                        <x-button.index type="button" class="apply-coupon px-6">
                                                            <x-icons name="save" class="" width="14" height="14" />
                                                        </x-button.index>
                                                    </x-tooltip.trigger>
                                                    <x-tooltip.content>{{ __('Apply') }}</x-tooltip.content>
                                                </x-tooltip.index>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-8 flex justify-end">
                                        <x-button.index type="submit" class="px-6">
                                            {{ __('Pay Now') }}
                                        </x-button.index>
                                    </div>
                                </form>
                            </div>
                        </section>
                    @endif
                    {{-- Skrill payment end --}}

                    {{-- Coingate payment --}}
                    @if (isset($admin_payments_details['is_coingate_enabled']) && $admin_payments_details['is_coingate_enabled'] == 'on')
                        <section id="coingate_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('Coingate') }}</h2>
                                <hr class="border-t border-border mb-5" />

                                <form action="{{ route('coingate.prepare.plan') }}" method="POST" enctype="multipart/form-data" id="payment-form" role="form" class="needs-validation" novalidate>
                                    @csrf
                                    <x-input.input type="hidden" name="total_price" id="coingate_total_price" value="{{ $plan->price }}" class="form-control final-price"/>
                                    <x-input.input type="hidden" name="plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />

                                    <div class="grid grid-cols-1 gap-5 stripe-payment-div">
                                        <div class="row grid grid-cols-1 items-center">
                                            <x-label for="coingate_coupon" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                            <div class="flex items-between gap-2">
                                                <x-input.input type="text" name="coupon" id="coingate_coupon" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                                <x-tooltip.index>
                                                    <x-tooltip.trigger>
                                                        <x-button.index type="button" class="apply-coupon px-6">
                                                            <x-icons name="save" class="" width="14" height="14" />
                                                        </x-button.index>
                                                    </x-tooltip.trigger>
                                                    <x-tooltip.content>{{ __('Apply') }}</x-tooltip.content>
                                                </x-tooltip.index>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-8 flex justify-end">
                                        <x-button.index type="submit" class="px-6">
                                            {{ __('Pay Now') }}
                                        </x-button.index>
                                    </div>
                                </form>
                            </div>
                        </section>
                    @endif
                    {{-- Coingate payment end --}}

                    {{-- Paymentwall payment --}}
                    @if (isset($admin_payments_details['is_paymentwall_enabled']) && $admin_payments_details['is_paymentwall_enabled'] == 'on')
                        <section id="paymentwall_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('Paymentwall') }}</h2>
                                <hr class="border-t border-border mb-5" />

                                <form action="{{ route('paymentwall') }}" method="POST" enctype="multipart/form-data" id="paymentwall-payment-form" role="form" class="needs-validation" novalidate>
                                    @csrf
                                    <x-input.input type="hidden" name="total_price" value="{{ $plan->price }}" class="form-control final-price"/>
                                    <x-input.input type="hidden" name="plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />

                                    <div class="grid grid-cols-1 gap-5 stripe-payment-div">
                                        <div class="row grid grid-cols-1 items-center">
                                            <x-label for="paymentwall_coupon" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                            <div class="flex items-between gap-2">
                                                <x-input.input type="text" name="coupon" id="paymentwall_coupon" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                                <x-tooltip.index>
                                                    <x-tooltip.trigger>
                                                        <x-button.index type="button" class="apply-coupon px-6">
                                                            <x-icons name="save" class="" width="14" height="14" />
                                                        </x-button.index>
                                                    </x-tooltip.trigger>
                                                    <x-tooltip.content>{{ __('Apply') }}</x-tooltip.content>
                                                </x-tooltip.index>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-8 flex justify-end">
                                        <x-button.index type="submit" class="px-6" id="pay_with_paymentwall">
                                            {{ __('Pay Now') }}
                                        </x-button.index>
                                    </div>
                                </form>
                            </div>
                        </section>
                    @endif
                    {{-- Paymentwall payment end --}}

                    {{-- Toyyibpay payment end --}}
                    @if (isset($admin_payments_details['is_toyyibpay_enabled']) && $admin_payments_details['is_toyyibpay_enabled'] == 'on')
                        <section id="toyyibpay_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('Toyyibpay') }}</h2>
                                <hr class="border-t border-border mb-5" />
                        
                                <form action="{{ route('toyyibpay.prepare.plan') }}" method="post" id="toyyibpay-payment-form" class="needs-validation" novalidate>
                                    @csrf
                                    <div class="grid grid-cols-1 gap-5 stripe-payment-div">
                                        <div class="row grid grid-cols-1 items-center">
                                            <x-label for="toyyibpay_coupan" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                            <div class="flex items-between gap-2">
                                                <x-input.input type="text" name="coupon" id="toyyibpay_coupan" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                                <x-tooltip.index>
                                                    <x-tooltip.trigger>
                                                        <x-button.index type="button" class="apply-coupon px-6">
                                                            <x-icons name="save" class="" width="14" height="14" />
                                                        </x-button.index>
                                                    </x-tooltip.trigger>
                                                    <x-tooltip.content>{{ __('Apply') }}</x-tooltip.content>
                                                </x-tooltip.index>
                                            </div>
                                        </div>
                                    </div>
                        
                                    <div class="mt-8 flex justify-end">
                                        <x-input.input type="hidden" name="plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />
                                        <x-input.input type="hidden" name="total_price" value="{{ $plan->price }}" class="form-control final-price" />
                                        <x-button.index type="submit" class="px-6" id="pay_with_toyyibpay">
                                            {{ __('Pay Now') }}
                                        </x-button.index>
                                    </div>
                                </form>
                            </div>
                        </section>
                    @endif                    
                    {{-- Toyyibpay payment end --}}

                    {{-- Payfast payment end --}}
                    @if (isset($admin_payments_details['is_payfast_enabled']) && $admin_payments_details['is_payfast_enabled'] == 'on')
                        @php
                            $pfHost = $admin_payments_details['payfast_mode'] == 'sandbox' ? 'sandbox.payfast.co.za' : 'www.payfast.co.za';
                        @endphp
                        <section id="payfast_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('Payfast') }}</h2>
                                <hr class="border-t border-border mb-5" />
                        
                                <form action="{{ 'https://' . $pfHost . '/eng/process' }}" method="post" id="payfast-form" class="needs-validation" novalidate>
                                    @csrf
                                    <div class="grid grid-cols-1 gap-5 stripe-payment-div">
                                        <div class="row grid grid-cols-1 items-center">
                                            <x-label for="payfast_coupan" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                            <div class="flex items-between gap-2">
                                                <x-input.input type="text" name="coupon" id="payfast_coupan" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                                <x-tooltip.index>
                                                    <x-tooltip.trigger>
                                                        <x-button.index type="button" class="apply-coupon px-6">
                                                            <x-icons name="save" class="" width="14" height="14" />
                                                        </x-button.index>
                                                    </x-tooltip.trigger>
                                                    <x-tooltip.content>{{ __('Apply') }}</x-tooltip.content>
                                                </x-tooltip.index>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="get-payfast-inputs"></div>
                                    <div class="mt-8 flex justify-end">
                                        <x-input.input type="hidden" name="plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />
                                        <x-button.index type="submit" class="px-6" id="pay_with_payfast">
                                            {{ __('Pay Now') }}
                                        </x-button.index>
                                    </div>
                                </form>
                            </div>
                        </section>
                    @endif
                    {{-- Payfast payment end --}}

                    {{-- Iyzipay payment end --}}
                    @if (isset($admin_payments_details['is_iyzipay_enabled']) && $admin_payments_details['is_iyzipay_enabled'] == 'on')
                        <section id="iyzipay_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('Iyzipay') }}</h2>
                                <hr class="border-t border-border mb-5" />
                        
                                <form action="{{ route('iyzipay.payment.init') }}" method="post" id="iyzipay-form" class="needs-validation" novalidate>
                                    @csrf
                                    <div class="grid grid-cols-1 gap-5 stripe-payment-div">
                                        <div class="row grid grid-cols-1 items-center">
                                            <x-label for="iyzipay_coupan" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                            <div class="flex items-between gap-2">
                                                <x-input.input type="text" name="coupon" id="iyzipay_coupan" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                                <x-tooltip.index>
                                                    <x-tooltip.trigger>
                                                        <x-button.index type="button" class="apply-coupon px-6">
                                                            <x-icons name="save" class="" width="14" height="14" />
                                                        </x-button.index>
                                                    </x-tooltip.trigger>
                                                    <x-tooltip.content>{{ __('Apply') }}</x-tooltip.content>
                                                </x-tooltip.index>
                                            </div>
                                        </div>
                                    </div>
                        
                                    <div class="mt-8 flex justify-end">
                                        <x-input.input type="hidden" name="plan_id" id="plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />
                                        <x-button.index type="submit" class="px-6" id="pay_with_iyzipay">
                                            {{ __('Pay Now') }}
                                        </x-button.index>
                                    </div>
                                </form>
                            </div>
                        </section>
                    @endif                    
                    {{-- Iyzipay payment end --}}

                    {{-- Paytab payment end --}}
                    @if (isset($admin_payments_details['is_paytab_enabled']) && $admin_payments_details['is_paytab_enabled'] == 'on')
                        <section id="paytab_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('Paytab') }}</h2>
                                <hr class="border-t border-border mb-5" />
                        
                                <form action="{{ route('plan.pay.with.paytab') }}" method="post" id="paytab-payment-form" class="needs-validation" novalidate>
                                    @csrf
                                    <x-input.input type="hidden" name="plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />
                        
                                    <div class="grid grid-cols-1 gap-5 stripe-payment-div">
                                        <div class="row grid grid-cols-1 items-center">
                                            <x-label for="paytab_coupan" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                            <div class="flex items-between gap-2">
                                                <x-input.input type="text" name="coupon" id="paytab_coupan" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                                <x-tooltip.index>
                                                    <x-tooltip.trigger>
                                                        <x-button.index type="button" class="apply-coupon px-6">
                                                            <x-icons name="save" class="" width="14" height="14" />
                                                        </x-button.index>
                                                    </x-tooltip.trigger>
                                                    <x-tooltip.content>{{ __('Apply') }}</x-tooltip.content>
                                                </x-tooltip.index>
                                            </div>
                                        </div>
                                    </div>
                        
                                    <div class="mt-8 flex justify-end">
                                        <x-button.index type="submit" class="px-6">
                                            {{ __('Pay Now') }}
                                        </x-button.index>
                                    </div>
                                </form>
                            </div>
                        </section>
                    @endif                    
                    {{-- Paytab payment end --}}

                    {{-- Benefit payment end --}}
                    @if (isset($admin_payments_details['is_benefit_enabled']) && $admin_payments_details['is_benefit_enabled'] == 'on')
                        <section id="benefit_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('Benefit') }}</h2>
                                <hr class="border-t border-border mb-5" />
                        
                                <form action="{{ route('benefit.initiate') }}" method="post" id="benefit-payment-form" class="needs-validation" novalidate>
                                    @csrf
                                    <x-input.input type="hidden" name="plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />
                        
                                    <div class="grid grid-cols-1 gap-5 stripe-payment-div">
                                        <div class="row grid grid-cols-1 items-center">
                                            <x-label for="benefit_coupan" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                            <div class="flex items-between gap-2">
                                                <x-input.input type="text" name="coupon" id="benefit_coupan" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                                <x-tooltip.index>
                                                    <x-tooltip.trigger>
                                                        <x-button.index type="button" class="apply-coupon px-6">
                                                            <x-icons name="save" class="" width="14" height="14" />
                                                        </x-button.index>
                                                    </x-tooltip.trigger>
                                                    <x-tooltip.content>{{ __('Apply') }}</x-tooltip.content>
                                                </x-tooltip.index>
                                            </div>
                                        </div>
                                    </div>
                        
                                    <div class="mt-8 flex justify-end">
                                        <x-button.index type="submit" class="px-6">
                                            {{ __('Pay Now') }}
                                        </x-button.index>
                                    </div>
                                </form>
                            </div>
                        </section>
                    @endif                    
                    {{-- Benefit payment end --}}

                    {{-- Cashfree payment end --}}
                    @if (isset($admin_payments_details['is_cashfree_enabled']) && $admin_payments_details['is_cashfree_enabled'] == 'on')
                        <section id="cashfree_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('Cashfree') }}</h2>
                                <hr class="border-t border-border mb-5" />
                        
                                <form action="{{ route('cashfree.payment') }}" method="post" id="cashfree-payment-form" class="needs-validation" novalidate>
                                    @csrf
                                    <x-input.input type="hidden" name="plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />
                        
                                    <div class="grid grid-cols-1 gap-5 stripe-payment-div">
                                        <div class="row grid grid-cols-1 items-center">
                                            <x-label for="cashfree_coupan" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                            <div class="flex items-between gap-2">
                                                <x-input.input type="text" name="coupon" id="cashfree_coupan" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                                <x-tooltip.index>
                                                    <x-tooltip.trigger>
                                                        <x-button.index type="button" class="apply-coupon px-6">
                                                            <x-icons name="save" class="" width="14" height="14" />
                                                        </x-button.index>
                                                    </x-tooltip.trigger>
                                                    <x-tooltip.content>{{ __('Apply') }}</x-tooltip.content>
                                                </x-tooltip.index>
                                            </div>
                                        </div>
                                    </div>
                        
                                    <div class="mt-8 flex justify-end">
                                        <x-button.index type="submit" class="px-6">
                                            {{ __('Pay Now') }}
                                        </x-button.index>
                                    </div>
                                </form>
                            </div>
                        </section>
                    @endif
                    {{-- Cashfree payment end --}}

                    {{-- Aamarpay payment start --}}
                    @if (isset($admin_payments_details['is_aamarpay_enabled']) && $admin_payments_details['is_aamarpay_enabled'] == 'on')
                        <section id="aamarpay_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('Aamarpay') }}</h2>
                                <hr class="border-t border-border mb-5" />

                                <form action="{{ route('pay.aamarpay.payment') }}" method="post" id="aamarpay-payment-form" class="needs-validation" novalidate>
                                    @csrf
                                    <x-input.input type="hidden" name="plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />

                                    <div class="grid grid-cols-1 gap-5 stripe-payment-div">
                                        <div class="row grid grid-cols-1 items-center">
                                            <x-label for="aamarpay_coupan" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                            <div class="flex items-between gap-2">
                                                <x-input.input type="text" name="coupon" id="aamarpay_coupan" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                                <x-tooltip.index>
                                                    <x-tooltip.trigger>
                                                        <x-button.index type="button" class="apply-coupon px-6">
                                                            <x-icons name="save" class="" width="14" height="14" />
                                                        </x-button.index>
                                                    </x-tooltip.trigger>
                                                    <x-tooltip.content>{{ __('Apply') }}</x-tooltip.content>
                                                </x-tooltip.index>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-8 flex justify-end">
                                        <x-button.index type="submit" class="px-6">
                                            {{ __('Pay Now') }}
                                        </x-button.index>
                                    </div>
                                </form>
                            </div>
                        </section>
                    @endif
                    {{-- Aamarpay payment end --}}

                    {{-- PayTR payment start --}}
                    @if (isset($admin_payments_details['is_paytr_enabled']) && $admin_payments_details['is_paytr_enabled'] == 'on')
                        <section id="paytr_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('PayTR') }}</h2>
                                <hr class="border-t border-border mb-5" />

                                <form action="{{ route('plan.pay.with.paytr') }}" method="post" id="paytr-payment-form" class="needs-validation" novalidate>
                                    @csrf
                                    <x-input.input type="hidden" name="plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />

                                    <div class="grid grid-cols-1 gap-5 stripe-payment-div">
                                        <div class="row grid grid-cols-1 items-center">
                                            <x-label for="paytr_coupan" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                            <div class="flex items-between gap-2">
                                                <x-input.input type="text" name="coupon" id="paytr_coupan" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                                <x-tooltip.index>
                                                    <x-tooltip.trigger>
                                                        <x-button.index type="button" class="apply-coupon px-6">
                                                            <x-icons name="save" class="" width="14" height="14" />
                                                        </x-button.index>
                                                    </x-tooltip.trigger>
                                                    <x-tooltip.content>{{ __('Apply') }}</x-tooltip.content>
                                                </x-tooltip.index>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-8 flex justify-end">
                                        <x-button.index type="submit" class="px-6">
                                            {{ __('Pay Now') }}
                                        </x-button.index>
                                    </div>
                                </form>
                            </div>
                        </section>
                    @endif
                    {{-- PayTR payment end --}}

                    {{-- YooKassa payment start --}}
                    @if (isset($admin_payments_details['is_yookassa_enabled']) && $admin_payments_details['is_yookassa_enabled'] == 'on')
                        <section id="yookassa_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('YooKassa') }}</h2>
                                <hr class="border-t border-border mb-5" />

                                <form action="{{ route('plan.pay.with.yookassa') }}" method="get" id="yookassa-payment-form" class="needs-validation" novalidate>
                                    @csrf
                                    <x-input.input type="hidden" name="plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />

                                    <div class="grid grid-cols-1 gap-5 stripe-payment-div">
                                        <div class="row grid grid-cols-1 items-center">
                                            <x-label for="yookassa_coupan" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                            <div class="flex items-between gap-2">
                                                <x-input.input type="text" name="coupon" id="yookassa_coupan" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                                <x-tooltip.index>
                                                    <x-tooltip.trigger>
                                                        <x-button.index type="button" class="apply-coupon px-6">
                                                            <x-icons name="save" class="" width="14" height="14" />
                                                        </x-button.index>
                                                    </x-tooltip.trigger>
                                                    <x-tooltip.content>{{ __('Apply') }}</x-tooltip.content>
                                                </x-tooltip.index>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-8 flex justify-end">
                                        <x-button.index type="submit" class="px-6">
                                            {{ __('Pay Now') }}
                                        </x-button.index>
                                    </div>
                                </form>
                            </div>
                        </section>
                    @endif
                    {{-- YooKassa payment end --}}

                    {{-- Midtrans payment start --}}
                    @if (isset($admin_payments_details['is_midtrans_enabled']) && $admin_payments_details['is_midtrans_enabled'] == 'on')
                        <section id="midtrans_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('Midtrans') }}</h2>
                                <hr class="border-t border-border mb-5" />

                                <form action="{{ route('plan.get.midtrans') }}" method="get" id="midtrans-payment-form" class="needs-validation" novalidate>
                                    @csrf
                                    <x-input.input type="hidden" name="plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />

                                    <div class="grid grid-cols-1 gap-5 stripe-payment-div">
                                        <div class="row grid grid-cols-1 items-center">
                                            <x-label for="midtrans_coupan" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                            <div class="flex items-between gap-2">
                                                <x-input.input type="text" name="coupon" id="midtrans_coupan" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                                <x-tooltip.index>
                                                    <x-tooltip.trigger>
                                                        <x-button.index type="button" class="apply-coupon px-6">
                                                            <x-icons name="save" class="" width="14" height="14" />
                                                        </x-button.index>
                                                    </x-tooltip.trigger>
                                                    <x-tooltip.content>{{ __('Apply') }}</x-tooltip.content>
                                                </x-tooltip.index>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-8 flex justify-end">
                                        <x-button.index type="submit" class="px-6">
                                            {{ __('Pay Now') }}
                                        </x-button.index>
                                    </div>
                                </form>
                            </div>
                        </section>
                    @endif
                    {{-- Midtrans payment end --}}

                    {{-- Xendit payment start --}}
                    @if (isset($admin_payments_details['is_xendit_enabled']) && $admin_payments_details['is_xendit_enabled'] == 'on')
                        <section id="xendit_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('Xendit') }}</h2>
                                <hr class="border-t border-border mb-5" />

                                <form action="{{ route('plan.xendit.payment') }}" method="get" id="xendit-payment-form" class="needs-validation" novalidate>
                                    @csrf
                                    <x-input.input type="hidden" name="plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />

                                    <div class="grid grid-cols-1 gap-5 stripe-payment-div">
                                        <div class="row grid grid-cols-1 items-center">
                                            <x-label for="xendit_coupan" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                            <div class="flex items-between gap-2">
                                                <x-input.input type="text" name="coupon" id="xendit_coupan" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                                <x-tooltip.index>
                                                    <x-tooltip.trigger>
                                                        <x-button.index type="button" class="apply-coupon px-6">
                                                            <x-icons name="save" class="" width="14" height="14" />
                                                        </x-button.index>
                                                    </x-tooltip.trigger>
                                                    <x-tooltip.content>{{ __('Apply') }}</x-tooltip.content>
                                                </x-tooltip.index>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-8 flex justify-end">
                                        <x-button.index type="submit" class="px-6">
                                            {{ __('Pay Now') }}
                                        </x-button.index>
                                    </div>
                                </form>
                            </div>
                        </section>
                    @endif
                    {{-- Xendit payment end --}}

                    {{-- NepalSte payment start --}}
                    @if (isset($admin_payments_details['is_nepalste_enabled']) && $admin_payments_details['is_nepalste_enabled'] == 'on')
                        <section id="nepalste_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('NepalSte') }}</h2>
                                <hr class="border-t border-border mb-5" />

                                <form action="{{ route('plan.pay.with.nepalste') }}" method="post" id="nepalste-payment-form" class="needs-validation" novalidate>
                                    @csrf
                                    <x-input.input type="hidden" name="plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />

                                    <div class="grid grid-cols-1 gap-5 stripe-payment-div">
                                        <div class="row grid grid-cols-1 items-center">
                                            <x-label for="nepalste_coupan" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                            <div class="flex items-between gap-2">
                                                <x-input.input type="text" name="coupon" id="nepalste_coupan" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                                <x-tooltip.index>
                                                    <x-tooltip.trigger>
                                                        <x-button.index type="button" class="apply-coupon px-6">
                                                            <x-icons name="save" class="" width="14" height="14" />
                                                        </x-button.index>
                                                    </x-tooltip.trigger>
                                                    <x-tooltip.content>{{ __('Apply') }}</x-tooltip.content>
                                                </x-tooltip.index>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-8 flex justify-end">
                                        <x-button.index type="submit" class="px-6">
                                            {{ __('Pay Now') }}
                                        </x-button.index>
                                    </div>
                                </form>
                            </div>
                        </section>
                    @endif
                    {{-- NepalSte payment end --}}

                    {{-- Paiement Pro payment start --}}
                    @if (isset($admin_payments_details['is_paiementpro_enabled']) && $admin_payments_details['is_paiementpro_enabled'] == 'on')
                        <section id="paiementpro_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('Paiement Pro') }}</h2>
                                <hr class="border-t border-border mb-5" />

                                <form action="{{ route('plan.pay.with.paiementpro') }}" method="post" id="paiementpro-payment-form" class="needs-validation" novalidate>
                                    @csrf
                                    <x-input.input type="hidden" name="plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                        <div>
                                            <x-label for="mobile_number" class="block text-sm font-medium mb-1.5">{{ __('Mobile Number') }}</x-label>
                                            <x-input.input type="text" name="mobile_number" id="mobile_number" class="w-full mobile_number" placeholder="{{ __('Enter Mobile Number') }}" required />
                                        </div>
                                        <div>
                                            <x-label for="channel" class="block text-sm font-medium mb-1.5">{{ __('Channel') }}</x-label>
                                            <x-input.input type="text" name="channel" id="channel" class="w-full" placeholder="{{ __('Enter Channel Code') }}" required />
                                            <small class="text-xs text-danger mt-1 block">{{ __('Example: OMCIV2, MOMO, CARD, FLOOZ, PAYPAL') }}</small>
                                        </div>
                                    </div>

                                    <div class="mt-6">
                                        <x-label for="paiementpro_coupan" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                        <div class="flex items-center gap-2">
                                            <x-input.input type="text" name="coupon" id="paiementpro_coupan" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                            <x-tooltip.index>
                                                <x-tooltip.trigger>
                                                    <x-button.index type="button" class="apply-coupon px-6">
                                                        <x-icons name="save" width="14" height="14" />
                                                    </x-button.index>
                                                </x-tooltip.trigger>
                                                <x-tooltip.content>{{ __('Apply') }}</x-tooltip.content>
                                            </x-tooltip.index>
                                        </div>
                                    </div>

                                    <div class="mt-8 flex justify-end">
                                        <x-button.index type="submit" class="px-6">
                                            {{ __('Pay Now') }}
                                        </x-button.index>
                                    </div>
                                </form>
                            </div>
                        </section>
                    @endif
                    {{-- Paiement Pro payment end --}}

                    {{-- Fedapay payment start --}}
                    @if (isset($admin_payments_details['is_fedapay_enabled']) && $admin_payments_details['is_fedapay_enabled'] == 'on')
                        <section id="fedapay_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('FedaPay') }}</h2>
                                <hr class="border-t border-border mb-5" />

                                <form action="{{ route('plan.pay.with.fedapay') }}" method="post" id="fedapay-payment-form" class="needs-validation" novalidate>
                                    @csrf
                                    <x-input.input type="hidden" name="plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />

                                    <div class="grid grid-cols-1 gap-5">
                                        <div class="row grid grid-cols-1 items-center">
                                            <x-label for="fedapay_coupan" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                            <div class="flex items-between gap-2">
                                                <x-input.input type="text" name="coupon" id="fedapay_coupan" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                                <x-tooltip.index>
                                                    <x-tooltip.trigger>
                                                        <x-button.index type="button" class="apply-coupon px-6">
                                                            <x-icons name="save" width="14" height="14" />
                                                        </x-button.index>
                                                    </x-tooltip.trigger>
                                                    <x-tooltip.content>{{ __('Apply') }}</x-tooltip.content>
                                                </x-tooltip.index>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-8 flex justify-end">
                                        <x-button.index type="submit" class="px-6">
                                            {{ __('Pay Now') }}
                                        </x-button.index>
                                    </div>
                                </form>
                            </div>
                        </section>
                    @endif
                    {{-- Fedapay payment end --}}

                    {{-- PayHere payment start --}}
                    @if (isset($admin_payments_details['is_payhere_enabled']) && $admin_payments_details['is_payhere_enabled'] == 'on')
                        <section id="payhere_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('PayHere') }}</h2>
                                <hr class="border-t border-border mb-5" />

                                <form action="{{ route('plan.pay.with.payhere') }}" method="post" id="payhere-payment-form" class="needs-validation" novalidate>
                                    @csrf
                                    <x-input.input type="hidden" name="plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />

                                    <div class="grid grid-cols-1 gap-5">
                                        <div class="row grid grid-cols-1 items-center">
                                            <x-label for="payhere_coupan" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                            <div class="flex items-between gap-2">
                                                <x-input.input type="text" name="coupon" id="payhere_coupan" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                                <x-tooltip.index>
                                                    <x-tooltip.trigger>
                                                        <x-button.index type="button" class="apply-coupon px-6">
                                                            <x-icons name="save" width="14" height="14" />
                                                        </x-button.index>
                                                    </x-tooltip.trigger>
                                                    <x-tooltip.content>{{ __('Apply') }}</x-tooltip.content>
                                                </x-tooltip.index>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-8 flex justify-end">
                                        <x-button.index type="submit" class="px-6">
                                            {{ __('Pay Now') }}
                                        </x-button.index>
                                    </div>
                                </form>
                            </div>
                        </section>
                    @endif
                    {{-- PayHere payment end --}}

                    {{-- CinetPay payment start --}}
                    @if (isset($admin_payments_details['is_cinetpay_enabled']) && $admin_payments_details['is_cinetpay_enabled'] == 'on')
                        <section id="cinetpay_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('CinetPay') }}</h2>
                                <hr class="border-t border-border mb-5" />

                                <form action="{{ route('plan.pay.with.cinetpay') }}" method="post" id="cinetpay-payment-form" class="needs-validation" novalidate>
                                    @csrf
                                    <x-input.input type="hidden" name="plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />

                                    <div class="grid grid-cols-1 gap-5">
                                        <div class="row grid grid-cols-1 items-center">
                                            <x-label for="cinetpay_coupan" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                            <div class="flex items-between gap-2">
                                                <x-input.input type="text" name="coupon" id="cinetpay_coupan" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                                <x-tooltip.index>
                                                    <x-tooltip.trigger>
                                                        <x-button.index type="button" class="apply-coupon px-6">
                                                            <x-icons name="save" width="14" height="14" />
                                                        </x-button.index>
                                                    </x-tooltip.trigger>
                                                    <x-tooltip.content>{{ __('Apply') }}</x-tooltip.content>
                                                </x-tooltip.index>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-8 flex justify-end">
                                        <x-button.index type="submit" class="px-6">
                                            {{ __('Pay Now') }}
                                        </x-button.index>
                                    </div>
                                </form>
                            </div>
                        </section>
                    @endif
                    {{-- CinetPay payment end --}}

                    {{-- Tap payment start --}}
                    @if (isset($admin_payments_details['is_tap_enabled']) && $admin_payments_details['is_tap_enabled'] == 'on')
                        <section id="tap_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('Tap') }}</h2>
                                <hr class="border-t border-border mb-5" />

                                <form action="{{ route('plan.pay.with.tap') }}" method="post" id="tap-payment-form" class="needs-validation" novalidate>
                                    @csrf
                                    <x-input.input type="hidden" name="plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />

                                    <div class="grid grid-cols-1 gap-5">
                                        <div class="row grid grid-cols-1 items-center">
                                            <x-label for="tap_coupan" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                            <div class="flex items-between gap-2">
                                                <x-input.input type="text" name="coupon" id="tap_coupan" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                                <x-tooltip.index>
                                                    <x-tooltip.trigger>
                                                        <x-button.index type="button" class="apply-coupon px-6">
                                                            <x-icons name="save" width="14" height="14" />
                                                        </x-button.index>
                                                    </x-tooltip.trigger>
                                                    <x-tooltip.content>{{ __('Apply') }}</x-tooltip.content>
                                                </x-tooltip.index>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-8 flex justify-end">
                                        <x-button.index type="submit" class="px-6">
                                            {{ __('Pay Now') }}
                                        </x-button.index>
                                    </div>
                                </form>
                            </div>
                        </section>
                    @endif
                    {{-- Tap payment end --}}

                    {{-- AuthorizeNet payment start --}}
                    @if (isset($admin_payments_details['is_authorizenet_enabled']) && $admin_payments_details['is_authorizenet_enabled'] == 'on')
                        <section id="authorizenet_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('AuthorizeNet') }}</h2>
                                <hr class="border-t border-border mb-5" />

                                <form action="{{ route('plan.pay.with.authorizenet') }}" method="post" id="authorizenet-payment-form" class="needs-validation" novalidate>
                                    @csrf
                                    <x-input.input type="hidden" name="plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />

                                    <div class="grid grid-cols-1 gap-5">
                                        <div class="row grid grid-cols-1 items-center">
                                            <x-label for="authorizenet_coupan" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                            <div class="flex items-between gap-2">
                                                <x-input.input type="text" name="coupon" id="authorizenet_coupan" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                                <x-tooltip.index>
                                                    <x-tooltip.trigger>
                                                        <x-button.index type="button" class="apply-coupon px-6">
                                                            <x-icons name="save" width="14" height="14" />
                                                        </x-button.index>
                                                    </x-tooltip.trigger>
                                                    <x-tooltip.content>{{ __('Apply') }}</x-tooltip.content>
                                                </x-tooltip.index>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-8 flex justify-end">
                                        <x-button.index type="submit" class="px-6">
                                            {{ __('Pay Now') }}
                                        </x-button.index>
                                    </div>
                                </form>
                            </div>
                        </section>
                    @endif
                    {{-- AuthorizeNet payment end --}}

                    {{-- Khalti payment start --}}
                    @if (isset($admin_payments_details['is_khalti_enabled']) && $admin_payments_details['is_khalti_enabled'] == 'on')
                        <section id="khalti_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('Khalti') }}</h2>
                                <hr class="border-t border-border mb-5" />

                                <form action="{{ route('plan.pay.with.khalti') }}" method="post" id="khalti-payment-form" class="needs-validation" novalidate>
                                    @csrf
                                    <x-input.input type="hidden" name="plan_id" class="khalti_plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />

                                    <div class="grid grid-cols-1 gap-5">
                                        <div class="row grid grid-cols-1 items-center">
                                            <x-label for="khalti_coupan" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                            <div class="flex items-between gap-2">
                                                <x-input.input type="text" name="coupon" id="khalti_coupan" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                                <x-tooltip.index>
                                                    <x-tooltip.trigger>
                                                        <x-button.index type="button" class="apply-coupon px-6">
                                                            <x-icons name="save" width="14" height="14" />
                                                        </x-button.index>
                                                    </x-tooltip.trigger>
                                                    <x-tooltip.content>{{ __('Apply') }}</x-tooltip.content>
                                                </x-tooltip.index>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-8 flex justify-end">
                                        <x-button.index type="submit" id="pay_with_khalti" class="px-6">
                                            {{ __('Pay Now') }}
                                        </x-button.index>
                                    </div>
                                </form>
                            </div>
                        </section>
                    @endif
                    {{-- Khalti payment end --}}

                    {{-- Ozow payment start --}}
                    @if (isset($admin_payments_details['is_ozow_enabled']) && $admin_payments_details['is_ozow_enabled'] == 'on')
                        <section id="ozow_payment" class="scroll-mt-16 scrollspy-section">
                            <div class="bg-card border rounded-lg p-6 shadow-sm">
                                <h2 class="text-2xl font-semibold mb-6">{{ __('Ozow') }}</h2>
                                <hr class="border-t border-border mb-5" />

                                <form action="{{ route('plan.pay.with.ozow') }}" method="post" id="ozow-payment-form" class="needs-validation" novalidate>
                                    @csrf
                                    <x-input.input type="hidden" name="plan_id" value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}" />

                                    <div class="grid grid-cols-1 gap-5">
                                        <div class="row grid grid-cols-1 items-center">
                                            <x-label for="ozow_coupan" class="block text-sm font-medium mb-1.5">{{ __('Coupon') }}</x-label>
                                            <div class="flex items-between gap-2">
                                                <x-input.input type="text" name="coupon" id="ozow_coupan" placeholder="{{ __('Enter Coupon Code') }}" class="w-full coupon" />
                                                <x-tooltip.index>
                                                    <x-tooltip.trigger>
                                                        <x-button.index type="button" class="apply-coupon px-6">
                                                            <x-icons name="save" width="14" height="14" />
                                                        </x-button.index>
                                                    </x-tooltip.trigger>
                                                    <x-tooltip.content>{{ __('Apply') }}</x-tooltip.content>
                                                </x-tooltip.index>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-8 flex justify-end">
                                        <x-button.index type="submit" class="px-6">
                                            {{ __('Pay Now') }}
                                        </x-button.index>
                                    </div>
                                </form>
                            </div>
                        </section>
                    @endif
                    {{-- Ozow payment end --}}

                </div>
            </div>
        </div>
    </div>
</main>
@endsection
