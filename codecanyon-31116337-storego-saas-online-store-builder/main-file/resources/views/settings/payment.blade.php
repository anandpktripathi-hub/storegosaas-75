<div class="bg-card border rounded-lg p-6 shadow-sm">
    <h2 class="text-2xl font-semibold mb-1">{{ __('Payment Settings') }}</h2>
    <p class="text-xs text-muted-foreground mb-6">{{ __('These details will be used to collect subscription plan payments. Each subscription plan will have a payment button based on the below configuration.') }}</p>
    @php
        $payment_setting = $user->type == 'super admin' ? $admin_payment_setting : $store_payment_setting;
    @endphp
    <x-form.index action="{{ $user->type == 'super admin' ? route('payment.setting') : route('owner.payment.setting', $store_settings->slug) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        @if ($user->type == 'super admin')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5 mb-6">
                <!-- Currency -->
                <div class="col-span-1">
                    <x-label for="currency" class="mb-1.5">{{ __('Currency') }}</x-label>
                    <x-input.input type="text" name="currency" id="currency" value="{{ $payment_setting['currency'] ?? '' }}" placeholder="{{ __('Enter Currency') }}" class="w-full" required />
                    <p class="text-xs text-muted-foreground mt-1">
                        {{ __('Note: Add currency code as per three-letter ISO code.') }} &nbsp;
                        <a href="https://stripe.com/docs/currencies" class="text-primary" target="_blank">{{ __('You can find out how to do that here.') }}</a>
                    </p>
                </div>
                
                <!-- Currency Symbol -->
                <div class="col-span-1">
                    <x-label for="currency_symbol" class="mb-1.5">{{ __('Currency Symbol') }}</x-label>
                    <x-input.input type="text" name="currency_symbol" id="currency_symbol" value="{{ $payment_setting['currency_symbol'] ?? '' }}" placeholder="{{ __('Enter Currency Symbol') }}" class="w-full" required />
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5 mb-6">
                <!-- Currency -->
                <div class="col-span-1">
                    <x-label for="currency" class="mb-1.5">{{ __('Currency') }}</x-label>
                    <x-input.input type="text" name="currency" id="currency" value="{{ $store_settings['currency_code'] ?? '' }}" placeholder="{{ __('Enter Currency') }}" class="w-full" required />
                    <p class="text-xs text-muted-foreground mt-1">
                        {{ __('Note: Add currency code as per three-letter ISO code.') }} &nbsp;
                        <a href="https://stripe.com/docs/currencies" class="text-primary" target="_blank">{{ __('You can find out how to do that here.') }}</a>
                    </p>
                </div>
                
                <!-- Currency Symbol -->
                <div class="col-span-1">
                    <x-label for="currency_symbol" class="mb-1.5">{{ __('Currency Symbol') }}</x-label>
                    <x-input.input type="text" name="currency_symbol" id="currency_symbol" value="{{ $store_settings['currency'] ?? '' }}" placeholder="{{ __('Enter Currency Symbol') }}" class="w-full" required />
                </div>
            </div>
            <div class="mt-8 p-6 bg-muted/30 rounded-md border">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <x-label class="mb-2">{{ __('Currency Symbol Position') }}</x-label>
                        <x-radio.index name="currency_symbol_position" value="{{ (!isset($store_settings['currency_symbol_position']) || $store_settings['currency_symbol_position'] == 'pre') ? 'pre' : 'post' }}" class="flex flex-row !space-y-0 space-x-4 gap-8">
                            <x-radio.item value="pre">{{ __('Pre') }}</x-radio.item>
                            <x-radio.item value="post">{{ __('Post') }}</x-radio.item>
                        </x-radio.index>
                    </div>
                    <div>
                        <x-label class="mb-2">{{ __('Currency Symbol Space') }}</x-label>
                        <x-radio.index name="currency_symbol_space" value="{{ (!isset($store_settings['currency_symbol_space']) || $store_settings['currency_symbol_space'] == 'without') ? 'without' : 'with' }}" class="flex flex-row !space-y-0 space-x-4 gap-8">
                            <x-radio.item value="with">{{ __('With Space') }}</x-radio.item>
                            <x-radio.item value="without">{{ __('Without Space') }}</x-radio.item>
                        </x-radio.index>
                    </div>
                    <div class="col-span-1 md:col-span-2">
                        <h3 class="text-md font-medium">{{ __('Custom Field For Checkout') }}</h3>
                    </div>
                    @for ($i = 1; $i < 5; $i++)
                        <div>
                            <x-label for="custom_field_title_{{ $i }}">{{ __('Custom Field Title') }}</x-label>
                            <x-input.input id="custom_field_title_{{ $i }}" name="custom_field_title_{{ $i }}" type="text" value="{{ $payment_setting['custom_field_title_' . $i] ?? '' }}" placeholder="{{ __('Enter Custom Field Title') }}" class="mt-1 block w-full" />
                        </div>
                    @endfor
                </div>
            </div>
        @endif
        
        <!-- Payment Gateways -->
        <div class="space-y-4">
            @if ($user->type != 'super admin')
                <!-- COD Payment -->
                <div class="border rounded-lg overflow-hidden">
                    <div class="flex items-center justify-between p-4 bg-muted/30">
                        <h3 class="text-sm font-medium">{{ __('COD') }}</h3>
                        <div class="flex items-center gap-2 justify-between">
                            <x-label class="">{{ __('On/Off :') }}</x-label>
                            <x-switch name="enable_cod" :checked="($store_settings['enable_cod'] ?? 'off') == 'on'" />
                        </div>
                    </div>
                    <div class="p-4">
                        <p class="text-sm text-muted-foreground">{{ __('Note : Enable or disable cash on delivery.') }}</p>
                        <p class="text-sm text-muted-foreground">{{ __('This detail will use for make checkout of shopping cart.') }}</p>
                    </div>
                </div>

                <!-- Telegram -->
                <div class="border rounded-lg overflow-hidden">
                    <div class="flex items-center justify-between p-4 bg-muted/30">
                        <h3 class="text-sm font-medium">{{ __('Telegram') }}</h3>
                        <div class="flex items-center gap-2 justify-between">
                            <x-label class="">{{ __('On/Off :') }}</x-label>
                            <x-switch name="enable_telegram" :checked="($store_settings['enable_telegram'] ?? 'off') == 'on'" />
                        </div>
                    </div>
                    <div class="p-4 space-y-4">
                        <p class="text-sm text-muted-foreground">{{ __('Note: This detail will use for make checkout of shopping cart.') }}</p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <x-label for="telegrambot" class="mb-1.5">{{ __('Telegram Access Token') }}</x-label>
                                <x-input.input type="text" name="telegrambot" id="telegrambot" value="{{ $store_settings['telegrambot'] ?? '' }}" placeholder="{{ __('Enter Telegram Access Token') }}" class="w-full" />
                                <p class="text-sm text-muted-foreground">{{ __('Get Chat ID') }} : <a href="https://api.telegram.org/bot-TOKEN-/getUpdates" target="_blank" class="text-primary">https://api.telegram.org/bot-TOKEN-/getUpdates</a></p>
                            </div>
                            <div>
                                <x-label for="telegramchatid" class="mb-1.5">{{ __('Telegram Chat Id') }}</x-label>
                                <x-input.input type="text" name="telegramchatid" id="telegramchatid" value="{{ $store_settings['telegramchatid'] ?? '' }}" placeholder="{{ __('Enter Telegram Chat Id') }}" class="w-full" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Whatsapp -->
                <div class="border rounded-lg overflow-hidden">
                    <div class="flex items-center justify-between p-4 bg-muted/30">
                        <h3 class="text-sm font-medium">{{ __('Whatsapp') }}</h3>
                        <div class="flex items-center gap-2 justify-between">
                            <x-label class="">{{ __('On/Off :') }}</x-label>
                            <x-switch name="enable_whatsapp" :checked="($store_settings['enable_whatsapp'] ?? 'off') == 'on'" />
                        </div>
                    </div>
                    <div class="p-4 space-y-4">
                        <p class="text-sm text-muted-foreground">{{ __('Note: This detail will use for make checkout of shopping cart.') }}</p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <x-label for="whatsapp_number" class="mb-1.5">{{ __('Whatsapp Number') }}</x-label>
                                <x-input.input type="text" name="whatsapp_number" id="whatsapp_number" data-mask="+00 00000000000" value="{{ $store_settings['whatsapp_number'] ?? '' }}" placeholder="{{ __('Enter Whatsapp Number') }}" class="w-full" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bank Transfer -->
                <div class="border rounded-lg overflow-hidden">
                    <div class="flex items-center justify-between p-4 bg-muted/30">
                        <h3 class="text-sm font-medium">{{ __('Bank Transfer') }}</h3>
                        <div class="flex items-center gap-2 justify-between">
                            <x-label class="">{{ __('On/Off :') }}</x-label>
                            <x-switch name="enable_bank" :checked="($store_settings['enable_bank'] ?? 'off') == 'on'" />
                        </div>
                    </div>
                    <div class="p-4">
                        <x-label for="bank_number" class="mb-1.5">{{ __('Bank Details') }}</x-label>
                        <x-textarea.textarea name="bank_number" id="bank_number" rows="4" :value="$store_settings['bank_number'] ?? ''" class="w-full" placeholder="{{ __('Enter Bank Transfer Number') }}"></x-textarea.textarea>
                        <p class="text-xs text-muted-foreground mt-1">{{ __('Example: Bank: bank name, </br> Account Number: 0000 0000 </br>') }}</p>
                    </div>
                </div>
            @endif
            <!-- Stripe -->
            <div class="border rounded-lg overflow-hidden">
                <div class="flex items-center justify-between p-4 bg-muted/30">
                    <h3 class="text-sm font-medium">{{ __('Stripe') }}</h3>
                    <div class="flex items-center gap-2 justify-between">
                        <x-label class="">{{ __('On/Off :') }}</x-label>
                        <x-switch name="is_stripe_enabled" :checked="($payment_setting['is_stripe_enabled'] ?? 'off') == 'on'" />
                    </div>
                </div>
                <div class="p-4 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-label for="stripe_key" class="mb-1.5">{{ __('Stripe Key') }}</x-label>
                            <x-input.input type="text" name="stripe_key" id="stripe_key" value="{{ $payment_setting['stripe_key'] ?? '' }}" placeholder="{{ __('Enter Stripe Key') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="stripe_secret" class="mb-1.5">{{ __('Stripe Secret') }}</x-label>
                            <x-input.input type="text" name="stripe_secret" id="stripe_secret" value="{{ $payment_setting['stripe_secret'] ?? '' }}" placeholder="{{ __('Enter Stripe Secret') }}" class="w-full" />
                        </div>
                    </div>
                </div>
            </div>

            @if ($user->type == 'super admin')
                <!-- Manual Payment -->
                <div class="border rounded-lg overflow-hidden">
                    <div class="flex items-center justify-between p-4 bg-muted/30">
                        <h3 class="text-sm font-medium">{{ __('Manually') }}</h3>
                        <div class="flex items-center gap-2 justify-between">
                            <x-label class="">{{ __('On/Off :') }}</x-label>
                            <x-switch name="manually_enabled" :checked="($payment_setting['manually_enabled'] ?? 'off') == 'on'" />
                        </div>
                    </div>
                    <div class="p-4">
                        <p class="text-sm text-muted-foreground">{{ __('Requesting manual payment for the planned amount for the subscriptions plan.') }}</p>
                    </div>
                </div>

                <!-- Bank Transfer -->
                <div class="border rounded-lg overflow-hidden">
                    <div class="flex items-center justify-between p-4 bg-muted/30">
                        <h3 class="text-sm font-medium">{{ __('Bank Transfer') }}</h3>
                        <div class="flex items-center gap-2 justify-between">
                            <x-label class="">{{ __('On/Off :') }}</x-label>
                            <x-switch name="enable_bank" :checked="($payment_setting['enable_bank'] ?? 'off') == 'on'" />
                        </div>
                    </div>
                    <div class="p-4">
                        <x-label for="bank_number" class="mb-1.5">{{ __('Bank Details') }}</x-label>
                        <x-textarea.textarea name="bank_number" id="bank_number" rows="4" :value="$payment_setting['bank_number'] ?? ''" class="w-full" placeholder="{{ __('Enter Bank Transfer Number') }}"></x-textarea.textarea>
                        <p class="text-xs text-muted-foreground mt-1">{{ __('Example: Bank: bank name, </br> Account Number: 0000 0000 </br>') }}</p>
                    </div>
                </div>
            @endif
            
            <!-- PayPal -->
            <div class="border rounded-lg overflow-hidden">
                <div class="flex items-center justify-between p-4 bg-muted/30">
                    <h3 class="text-sm font-medium">{{ __('PayPal') }}</h3>
                    <div class="flex items-center gap-2 justify-between">
                        <x-label class="">{{ __('On/Off :') }}</x-label>
                        <x-switch name="is_paypal_enabled" :checked="($payment_setting['is_paypal_enabled'] ?? 'off') == 'on'" />
                    </div>
                </div>
                <div class="p-4 space-y-4">
                    <div class="mb-4">
                        <x-label class="mb-2">{{ __('PayPal Mode') }}</x-label>
                        <x-radio.index name="paypal_mode" value="{{ (!isset($payment_setting['paypal_mode']) || $payment_setting['paypal_mode'] == 'sandbox') ? 'sandbox' : 'live' }}" class="flex flex-row !space-y-0 space-x-4">
                            <x-radio.item value="sandbox">{{ __('Sandbox') }}</x-radio.item>
                            <x-radio.item value="live">{{ __('Live') }}</x-radio.item>
                        </x-radio.index>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-label for="paypal_client_id" class="mb-1.5">{{ __('Client ID') }}</x-label>
                            <x-input.input type="text" name="paypal_client_id" id="paypal_client_id" value="{{ $payment_setting['paypal_client_id'] ?? '' }}" placeholder="{{ __('Enter Client ID') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="paypal_secret_key" class="mb-1.5">{{ __('Secret Key') }}</x-label>
                            <x-input.input type="text" name="paypal_secret_key" id="paypal_secret_key" value="{{ $payment_setting['paypal_secret_key'] ?? '' }}" placeholder="{{ __('Enter Secret Key') }}" class="w-full" />
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Paystack -->
            <div class="border rounded-lg overflow-hidden">
                <div class="flex items-center justify-between p-4 bg-muted/30">
                    <h3 class="text-sm font-medium">{{ __('Paystack') }}</h3>
                    <div class="flex items-center gap-2 justify-between">
                        <x-label class="">{{ __('On/Off :') }}</x-label>
                        <x-switch name="is_paystack_enabled" :checked="($payment_setting['is_paystack_enabled'] ?? 'off') == 'on'" />
                    </div>
                </div>
                <div class="p-4 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-label for="paystack_public_key" class="mb-1.5">{{ __('Public Key') }}</x-label>
                            <x-input.input type="text" name="paystack_public_key" id="paystack_public_key" value="{{ $payment_setting['paystack_public_key'] ?? '' }}" placeholder="{{ __('Enter Public Key') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="paystack_secret_key" class="mb-1.5">{{ __('Secret Key') }}</x-label>
                            <x-input.input type="text" name="paystack_secret_key" id="paystack_secret_key" value="{{ $payment_setting['paystack_secret_key'] ?? '' }}" placeholder="{{ __('Enter Secret Key') }}" class="w-full" />
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Flutterwave -->
            <div class="border rounded-lg overflow-hidden">
                <div class="flex items-center justify-between p-4 bg-muted/30">
                    <h3 class="text-sm font-medium">{{ __('Flutterwave') }}</h3>
                    <div class="flex items-center gap-2 justify-between">
                        <x-label class="">{{ __('On/Off :') }}</x-label>
                        <x-switch name="is_flutterwave_enabled" :checked="($payment_setting['is_flutterwave_enabled'] ?? 'off') == 'on'" />
                    </div>
                </div>
                <div class="p-4 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-label for="flutterwave_public_key" class="mb-1.5">{{ __('Public Key') }}</x-label>
                            <x-input.input type="text" name="flutterwave_public_key" id="flutterwave_public_key" value="{{ $payment_setting['flutterwave_public_key'] ?? '' }}" placeholder="{{ __('Enter Public Key') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="flutterwave_secret_key" class="mb-1.5">{{ __('Secret Key') }}</x-label>
                            <x-input.input type="text" name="flutterwave_secret_key" id="flutterwave_secret_key" value="{{ $payment_setting['flutterwave_secret_key'] ?? '' }}" placeholder="{{ __('Enter Secret Key') }}" class="w-full" />
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Razorpay -->
            <div class="border rounded-lg overflow-hidden">
                <div class="flex items-center justify-between p-4 bg-muted/30">
                    <h3 class="text-sm font-medium">{{ __('Razorpay') }}</h3>
                    <div class="flex items-center gap-2 justify-between">
                        <x-label class="">{{ __('On/Off :') }}</x-label>
                        <x-switch name="is_razorpay_enabled" :checked="($payment_setting['is_razorpay_enabled'] ?? 'off') == 'on'" />
                    </div>
                </div>
                <div class="p-4 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-label for="razorpay_public_key" class="mb-1.5">{{ __('Public Key') }}</x-label>
                            <x-input.input type="text" name="razorpay_public_key" id="razorpay_public_key" value="{{ $payment_setting['razorpay_public_key'] ?? '' }}" placeholder="{{ __('Enter Public Key') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="razorpay_secret_key" class="mb-1.5">{{ __('Secret Key') }}</x-label>
                            <x-input.input type="text" name="razorpay_secret_key" id="razorpay_secret_key" value="{{ $payment_setting['razorpay_secret_key'] ?? '' }}" placeholder="{{ __('Enter Secret Key') }}" class="w-full" />
                        </div>
                    </div>
                </div>
            </div>
            <!-- Paytm -->
            <div class="border rounded-lg overflow-hidden">
                <div class="flex items-center justify-between p-4 bg-muted/30">
                    <h3 class="text-sm font-medium">{{ __('Paytm') }}</h3>
                    <div class="flex items-center gap-2 justify-between">
                        <x-label class="">{{ __('On/Off :') }}</x-label>
                        <x-switch name="is_paytm_enabled" :checked="($payment_setting['is_paytm_enabled'] ?? 'off') == 'on'" />
                    </div>
                </div>
                <div class="p-4 space-y-4">
                    <div class="mb-4">
                        <x-label class="mb-2">{{ __('Paytm Environment') }}</x-label>
                        <x-radio.index name="paytm_mode" value="{{ (!isset($payment_setting['paytm_mode']) || $payment_setting['paytm_mode'] == 'local') ? 'local' : 'production' }}" class="flex flex-row !space-y-0 space-x-4">
                            <x-radio.item value="local">{{ __('Local') }}</x-radio.item>
                            <x-radio.item value="production">{{ __('Production') }}</x-radio.item>
                        </x-radio.index>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <x-label for="paytm_merchant_id" class="mb-1.5">{{ __('Merchant ID') }}</x-label>
                            <x-input.input type="text" name="paytm_merchant_id" id="paytm_merchant_id" value="{{ $payment_setting['paytm_merchant_id'] ?? '' }}" placeholder="{{ __('Enter Merchant ID') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="paytm_merchant_key" class="mb-1.5">{{ __('Merchant Key') }}</x-label>
                            <x-input.input type="text" name="paytm_merchant_key" id="paytm_merchant_key" value="{{ $payment_setting['paytm_merchant_key'] ?? '' }}" placeholder="{{ __('Enter Merchant Key') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="paytm_industry_type" class="mb-1.5">{{ __('Industry Type') }}</x-label>
                            <x-input.input type="text" name="paytm_industry_type" id="paytm_industry_type" value="{{ $payment_setting['paytm_industry_type'] ?? '' }}" placeholder="{{ __('Enter Industry Type') }}" class="w-full" />
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Mercado Pago -->
            <div class="border rounded-lg overflow-hidden">
                <div class="flex items-center justify-between p-4 bg-muted/30">
                    <h3 class="text-sm font-medium">{{ __('Mercado Pago') }}</h3>
                    <div class="flex items-center gap-2 justify-between">
                        <x-label class="">{{ __('On/Off :') }}</x-label>
                        <x-switch name="is_mercado_enabled" :checked="($payment_setting['is_mercado_enabled'] ?? 'off') == 'on'" />
                    </div>
                </div>
                <div class="p-4 space-y-4">
                    <div class="mb-4">
                        <x-label class="mb-2">{{ __('Mercado Mode') }}</x-label>
                        <x-radio.index name="mercado_mode" value="{{ (!isset($payment_setting['mercado_mode']) || $payment_setting['mercado_mode'] == 'sandbox') ? 'sandbox' : 'live' }}" class="flex flex-row !space-y-0 space-x-4">
                            <x-radio.item value="sandbox">{{ __('Sandbox') }}</x-radio.item>
                            <x-radio.item value="live">{{ __('Live') }}</x-radio.item>
                        </x-radio.index>
                    </div>
                    <div>
                        <x-label for="mercado_access_token" class="mb-1.5">{{ __('Access Token') }}</x-label>
                        <x-input.input type="text" name="mercado_access_token" id="mercado_access_token" value="{{ $payment_setting['mercado_access_token'] ?? '' }}" placeholder="{{ __('Enter Access Token') }}" class="w-full" />
                    </div>
                </div>
            </div>
            
            <!-- Mollie -->
            <div class="border rounded-lg overflow-hidden">
                <div class="flex items-center justify-between p-4 bg-muted/30">
                    <h3 class="text-sm font-medium">{{ __('Mollie') }}</h3>
                    <div class="flex items-center gap-2 justify-between">
                        <x-label class="">{{ __('On/Off :') }}</x-label>
                        <x-switch name="is_mollie_enabled" :checked="($payment_setting['is_mollie_enabled'] ?? 'off') == 'on'" />
                    </div>
                </div>
                <div class="p-4 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <x-label for="mollie_api_key" class="mb-1.5">{{ __('Mollie Api Key') }}</x-label>
                            <x-input.input type="text" name="mollie_api_key" id="mollie_api_key" value="{{ $payment_setting['mollie_api_key'] ?? '' }}" placeholder="{{ __('Enter Mollie Api Key') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="mollie_profile_id" class="mb-1.5">{{ __('Mollie Profile Id') }}</x-label>
                            <x-input.input type="text" name="mollie_profile_id" id="mollie_profile_id" value="{{ $payment_setting['mollie_profile_id'] ?? '' }}" placeholder="{{ __('Enter Mollie Profile Id') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="mollie_partner_id" class="mb-1.5">{{ __('Mollie Partner Id') }}</x-label>
                            <x-input.input type="text" name="mollie_partner_id" id="mollie_partner_id" value="{{ $payment_setting['mollie_partner_id'] ?? '' }}" placeholder="{{ __('Enter Mollie Partner Id') }}" class="w-full" />
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Skrill -->
            <div class="border rounded-lg overflow-hidden">
                <div class="flex items-center justify-between p-4 bg-muted/30">
                    <h3 class="text-sm font-medium">{{ __('Skrill') }}</h3>
                    <div class="flex items-center gap-2 justify-between">
                        <x-label class="">{{ __('On/Off :') }}</x-label>
                        <x-switch name="is_skrill_enabled" :checked="($payment_setting['is_skrill_enabled'] ?? 'off') == 'on'" />
                    </div>
                </div>
                <div class="p-4">
                    <div>
                        <x-label for="skrill_email" class="mb-1.5">{{ __('Skrill Email') }}</x-label>
                        <x-input.input type="email" name="skrill_email" id="skrill_email" value="{{ $payment_setting['skrill_email'] ?? '' }}" placeholder="{{ __('Enter Skrill Email') }}" class="w-full" />
                    </div>
                </div>
            </div>
            
            <!-- CoinGate -->
            <div class="border rounded-lg overflow-hidden">
                <div class="flex items-center justify-between p-4 bg-muted/30">
                    <h3 class="text-sm font-medium">{{ __('CoinGate') }}</h3>
                    <div class="flex items-center gap-2 justify-between">
                        <x-label class="">{{ __('On/Off :') }}</x-label>
                        <x-switch name="is_coingate_enabled" :checked="($payment_setting['is_coingate_enabled'] ?? 'off') == 'on'" />
                    </div>
                </div>
                <div class="p-4 space-y-4">
                    <div class="mb-4">
                        <x-label class="mb-2">{{ __('CoinGate Mode') }}</x-label>
                        <x-radio.index name="coingate_mode" value="{{ (!isset($payment_setting['coingate_mode']) || $payment_setting['coingate_mode'] == 'sandbox') ? 'sandbox' : 'live' }}" class="flex flex-row !space-y-0 space-x-4">
                            <x-radio.item value="sandbox">{{ __('Sandbox') }}</x-radio.item>
                            <x-radio.item value="live">{{ __('Live') }}</x-radio.item>
                        </x-radio.index>
                    </div>
                    <div>
                        <x-label for="coingate_auth_token" class="mb-1.5">{{ __('CoinGate Auth Token') }}</x-label>
                        <x-input.input type="text" name="coingate_auth_token" id="coingate_auth_token" value="{{ $payment_setting['coingate_auth_token'] ?? '' }}" placeholder="{{ __('Enter CoinGate Auth Token') }}" class="w-full" />
                    </div>
                </div>
            </div>
            
            <!-- PaymentWall -->
            <div class="border rounded-lg overflow-hidden">
                <div class="flex items-center justify-between p-4 bg-muted/30">
                    <h3 class="text-sm font-medium">{{ __('PaymentWall') }}</h3>
                    <div class="flex items-center gap-2 justify-between">
                        <x-label class="">{{ __('On/Off :') }}</x-label>
                        <x-switch name="is_paymentwall_enabled" :checked="($payment_setting['is_paymentwall_enabled'] ?? 'off') == 'on'" />
                    </div>
                </div>
                <div class="p-4 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-label for="paymentwall_public_key" class="mb-1.5">{{ __('Public Key') }}</x-label>
                            <x-input.input type="text" name="paymentwall_public_key" id="paymentwall_public_key" value="{{ $payment_setting['paymentwall_public_key'] ?? '' }}" placeholder="{{ __('Enter Public Key') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="paymentwall_private_key" class="mb-1.5">{{ __('Private Key') }}</x-label>
                            <x-input.input type="text" name="paymentwall_private_key" id="paymentwall_private_key" value="{{ $payment_setting['paymentwall_private_key'] ?? '' }}" placeholder="{{ __('Enter Private Key') }}" class="w-full" />
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Toyyibpay -->
            <div class="border rounded-lg overflow-hidden">
                <div class="flex items-center justify-between p-4 bg-muted/30">
                    <h3 class="text-sm font-medium">{{ __('Toyyibpay') }}</h3>
                    <div class="flex items-center gap-2 justify-between">
                        <x-label class="">{{ __('On/Off :') }}</x-label>
                        <x-switch name="is_toyyibpay_enabled" :checked="($payment_setting['is_toyyibpay_enabled'] ?? 'off') == 'on'" />
                    </div>
                </div>
                <div class="p-4 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-label for="toyyibpay_category_code" class="mb-1.5">{{ __('Category Code') }}</x-label>
                            <x-input.input type="text" name="toyyibpay_category_code" id="toyyibpay_category_code" value="{{ $payment_setting['toyyibpay_category_code'] ?? '' }}" placeholder="{{ __('Enter Category Code') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="toyyibpay_secret_key" class="mb-1.5">{{ __('Secret Key') }}</x-label>
                            <x-input.input type="text" name="toyyibpay_secret_key" id="toyyibpay_secret_key" value="{{ $payment_setting['toyyibpay_secret_key'] ?? '' }}" placeholder="{{ __('Enter Secret Key') }}" class="w-full" />
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Payfast -->
            <div class="border rounded-lg overflow-hidden">
                <div class="flex items-center justify-between p-4 bg-muted/30">
                    <h3 class="text-sm font-medium">{{ __('Payfast') }}</h3>
                    <div class="flex items-center gap-2 justify-between">
                        <x-label class="">{{ __('On/Off :') }}</x-label>
                        <x-switch name="is_payfast_enabled" :checked="($payment_setting['is_payfast_enabled'] ?? 'off') == 'on'" />
                    </div>
                </div>
                <div class="p-4 space-y-4">
                    <div class="mb-4">
                        <x-label class="mb-2">{{ __('Payfast Mode') }}</x-label>
                        <x-radio.index name="payfast_mode" value="{{ (!isset($payment_setting['payfast_mode']) || $payment_setting['payfast_mode'] == 'sandbox') ? 'sandbox' : 'live' }}" class="flex flex-row !space-y-0 space-x-4">
                            <x-radio.item value="sandbox">{{ __('Sandbox') }}</x-radio.item>
                            <x-radio.item value="live">{{ __('Live') }}</x-radio.item>
                        </x-radio.index>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <x-label for="payfast_merchant_id" class="mb-1.5">{{ __('Merchant ID') }}</x-label>
                            <x-input.input type="text" name="payfast_merchant_id" id="payfast_merchant_id" value="{{ $payment_setting['payfast_merchant_id'] ?? '' }}" placeholder="{{ __('Enter Merchant ID') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="payfast_merchant_key" class="mb-1.5">{{ __('Merchant Key') }}</x-label>
                            <x-input.input type="text" name="payfast_merchant_key" id="payfast_merchant_key" value="{{ $payment_setting['payfast_merchant_key'] ?? '' }}" placeholder="{{ __('Enter Merchant Key') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="payfast_signature" class="mb-1.5">{{ __('Salt Passphrase') }}</x-label>
                            <x-input.input type="text" name="payfast_signature" id="payfast_signature" value="{{ $payment_setting['payfast_signature'] ?? '' }}" placeholder="{{ __('Enter Salt Passphrase') }}" class="w-full" />
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Iyzipay -->
            <div class="border rounded-lg overflow-hidden">
                <div class="flex items-center justify-between p-4 bg-muted/30">
                    <h3 class="text-sm font-medium">{{ __('Iyzipay') }}</h3>
                    <div class="flex items-center gap-2 justify-between">
                        <x-label class="">{{ __('On/Off :') }}</x-label>
                        <x-switch name="is_iyzipay_enabled" :checked="($payment_setting['is_iyzipay_enabled'] ?? 'off') == 'on'" />
                    </div>
                </div>
                <div class="p-4 space-y-4">
                    <div class="mb-4">
                        <x-label class="mb-2">{{ __('Iyzipay Mode') }}</x-label>
                        <x-radio.index name="iyzipay_mode" value="{{ (!isset($payment_setting['iyzipay_mode']) || $payment_setting['iyzipay_mode'] == 'sandbox') ? 'sandbox' : 'live' }}" class="flex flex-row !space-y-0 space-x-4">
                            <x-radio.item value="sandbox">{{ __('Sandbox') }}</x-radio.item>
                            <x-radio.item value="live">{{ __('Live') }}</x-radio.item>
                        </x-radio.index>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-label for="iyzipay_key" class="mb-1.5">{{ __('Iyzipay Key') }}</x-label>
                            <x-input.input type="text" name="iyzipay_key" id="iyzipay_key" value="{{ $payment_setting['iyzipay_key'] ?? '' }}" placeholder="{{ __('Enter Iyzipay Key') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="iyzipay_secret" class="mb-1.5">{{ __('Iyzipay Secret') }}</x-label>
                            <x-input.input type="text" name="iyzipay_secret" id="iyzipay_secret" value="{{ $payment_setting['iyzipay_secret'] ?? '' }}" placeholder="{{ __('Enter Iyzipay Secret') }}" class="w-full" />
                        </div>
                    </div>
                </div>
            </div>
            <!-- Paytab -->
            <div class="border rounded-lg overflow-hidden">
                <div class="flex items-center justify-between p-4 bg-muted/30">
                    <h3 class="text-sm font-medium">{{ __('Paytab') }}</h3>
                    <div class="flex items-center gap-2 justify-between">
                        <x-label class="">{{ __('On/Off :') }}</x-label>
                        <x-switch name="is_paytab_enabled" :checked="($payment_setting['is_paytab_enabled'] ?? 'off') == 'on'" />
                    </div>
                </div>
                <div class="p-4 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <x-label for="paytab_profile_id" class="mb-1.5">{{ __('Profile Id') }}</x-label>
                            <x-input.input type="text" name="paytab_profile_id" id="paytab_profile_id" value="{{ $payment_setting['paytab_profile_id'] ?? '' }}" placeholder="{{ __('Enter Profile Id') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="paytab_server_key" class="mb-1.5">{{ __('Server Key') }}</x-label>
                            <x-input.input type="text" name="paytab_server_key" id="paytab_server_key" value="{{ $payment_setting['paytab_server_key'] ?? '' }}" placeholder="{{ __('Enter Server Key') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="paytab_region" class="mb-1.5">{{ __('Region') }}</x-label>
                            <x-input.input type="text" name="paytab_region" id="paytab_region" value="{{ $payment_setting['paytab_region'] ?? '' }}" placeholder="{{ __('Enter Region') }}" class="w-full" />
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Benefit -->
            <div class="border rounded-lg overflow-hidden">
                <div class="flex items-center justify-between p-4 bg-muted/30">
                    <h3 class="text-sm font-medium">{{ __('Benefit') }}</h3>
                    <div class="flex items-center gap-2 justify-between">
                        <x-label class="">{{ __('On/Off :') }}</x-label>
                        <x-switch name="is_benefit_enabled" :checked="($payment_setting['is_benefit_enabled'] ?? 'off') == 'on'" />
                    </div>
                </div>
                <div class="p-4 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-label for="benefit_api_key" class="mb-1.5">{{ __('Benefit Key') }}</x-label>
                            <x-input.input type="text" name="benefit_api_key" id="benefit_api_key" value="{{ $payment_setting['benefit_api_key'] ?? '' }}" placeholder="{{ __('Enter Benefit Key') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="benefit_secret_key" class="mb-1.5">{{ __('Benefit Secret Key') }}</x-label>
                            <x-input.input type="text" name="benefit_secret_key" id="benefit_secret_key" value="{{ $payment_setting['benefit_secret_key'] ?? '' }}" placeholder="{{ __('Enter Benefit Secret key') }}" class="w-full" />
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Cashfree -->
            <div class="border rounded-lg overflow-hidden">
                <div class="flex items-center justify-between p-4 bg-muted/30">
                    <h3 class="text-sm font-medium">{{ __('Cashfree') }}</h3>
                    <div class="flex items-center gap-2 justify-between">
                        <x-label class="">{{ __('On/Off :') }}</x-label>
                        <x-switch name="is_cashfree_enabled" :checked="($payment_setting['is_cashfree_enabled'] ?? 'off') == 'on'" />
                    </div>
                </div>
                <div class="p-4 space-y-4">
                    <div class="mb-4">
                        <x-label class="mb-2">{{ __('Cashfree Mode') }}</x-label>
                        <x-radio.index name="cashfree_mode" value="{{ (!isset($payment_setting['cashfree_mode']) || $payment_setting['cashfree_mode'] == 'sandbox') ? 'sandbox' : 'live' }}" class="flex flex-row !space-y-0 space-x-4">
                            <x-radio.item value="sandbox">{{ __('Sandbox') }}</x-radio.item>
                            <x-radio.item value="live">{{ __('Live') }}</x-radio.item>
                        </x-radio.index>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-label for="cashfree_api_key" class="mb-1.5">{{ __('Cashfree Key') }}</x-label>
                            <x-input.input type="text" name="cashfree_api_key" id="cashfree_api_key" value="{{ $payment_setting['cashfree_api_key'] ?? '' }}" placeholder="{{ __('Enter Cashfree Key') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="cashfree_secret_key" class="mb-1.5">{{ __('Cashfree Secret Key') }}</x-label>
                            <x-input.input type="text" name="cashfree_secret_key" id="cashfree_secret_key" value="{{ $payment_setting['cashfree_secret_key'] ?? '' }}" placeholder="{{ __('Enter Cashfree Secret key') }}" class="w-full" />
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Aamarpay -->
            <div class="border rounded-lg overflow-hidden">
                <div class="flex items-center justify-between p-4 bg-muted/30">
                    <h3 class="text-sm font-medium">{{ __('Aamarpay') }}</h3>
                    <div class="flex items-center gap-2 justify-between">
                        <x-label class="">{{ __('On/Off :') }}</x-label>
                        <x-switch name="is_aamarpay_enabled" :checked="($payment_setting['is_aamarpay_enabled'] ?? 'off') == 'on'" />
                    </div>
                </div>
                <div class="p-4 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <x-label for="aamarpay_store_id" class="mb-1.5">{{ __('Store Id') }}</x-label>
                            <x-input.input type="text" name="aamarpay_store_id" id="aamarpay_store_id" value="{{ $payment_setting['aamarpay_store_id'] ?? '' }}" placeholder="{{ __('Enter Store Id') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="aamarpay_signature_key" class="mb-1.5">{{ __('Signature Key') }}</x-label>
                            <x-input.input type="text" name="aamarpay_signature_key" id="aamarpay_signature_key" value="{{ $payment_setting['aamarpay_signature_key'] ?? '' }}" placeholder="{{ __('Enter Signature Key') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="aamarpay_description" class="mb-1.5">{{ __('Description') }}</x-label>
                            <x-input.input type="text" name="aamarpay_description" id="aamarpay_description" value="{{ $payment_setting['aamarpay_description'] ?? '' }}" placeholder="{{ __('Enter Description') }}" class="w-full" />
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Paytr -->
            <div class="border rounded-lg overflow-hidden">
                <div class="flex items-center justify-between p-4 bg-muted/30">
                    <h3 class="text-sm font-medium">{{ __('Paytr') }}</h3>
                    <div class="flex items-center gap-2 justify-between">
                        <x-label class="">{{ __('On/Off :') }}</x-label>
                        <x-switch name="is_paytr_enabled" :checked="($payment_setting['is_paytr_enabled'] ?? 'off') == 'on'" />
                    </div>
                </div>
                <div class="p-4 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <x-label for="paytr_merchant_id" class="mb-1.5">{{ __('Merchant Id') }}</x-label>
                            <x-input.input type="text" name="paytr_merchant_id" id="paytr_merchant_id" value="{{ $payment_setting['paytr_merchant_id'] ?? '' }}" placeholder="{{ __('Enter Merchant Id') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="paytr_merchant_key" class="mb-1.5">{{ __('Merchant Key') }}</x-label>
                            <x-input.input type="text" name="paytr_merchant_key" id="paytr_merchant_key" value="{{ $payment_setting['paytr_merchant_key'] ?? '' }}" placeholder="{{ __('Enter Merchant Key') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="paytr_merchant_salt" class="mb-1.5">{{ __('Merchant Salt') }}</x-label>
                            <x-input.input type="text" name="paytr_merchant_salt" id="paytr_merchant_salt" value="{{ $payment_setting['paytr_merchant_salt'] ?? '' }}" placeholder="{{ __('Enter Merchant Salt') }}" class="w-full" />
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Yookassa -->
            <div class="border rounded-lg overflow-hidden">
                <div class="flex items-center justify-between p-4 bg-muted/30">
                    <h3 class="text-sm font-medium">{{ __('Yookassa') }}</h3>
                    <div class="flex items-center gap-2 justify-between">
                        <x-label class="">{{ __('On/Off :') }}</x-label>
                        <x-switch name="is_yookassa_enabled" :checked="($payment_setting['is_yookassa_enabled'] ?? 'off') == 'on'" />
                    </div>
                </div>
                <div class="p-4 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-label for="yookassa_shop_id" class="mb-1.5">{{ __('Shop ID Key') }}</x-label>
                            <x-input.input type="text" name="yookassa_shop_id" id="yookassa_shop_id" value="{{ $payment_setting['yookassa_shop_id'] ?? '' }}" placeholder="{{ __('Enter Shop ID Key') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="yookassa_secret" class="mb-1.5">{{ __('Secret Key') }}</x-label>
                            <x-input.input type="text" name="yookassa_secret" id="yookassa_secret" value="{{ $payment_setting['yookassa_secret'] ?? '' }}" placeholder="{{ __('Enter Secret Key') }}" class="w-full" />
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Midtrans -->
            <div class="border rounded-lg overflow-hidden">
                <div class="flex items-center justify-between p-4 bg-muted/30">
                    <h3 class="text-sm font-medium">{{ __('Midtrans') }}</h3>
                    <div class="flex items-center gap-2 justify-between">
                        <x-label class="">{{ __('On/Off :') }}</x-label>
                        <x-switch name="is_midtrans_enabled" :checked="($payment_setting['is_midtrans_enabled'] ?? 'off') == 'on'" />
                    </div>
                </div>
                <div class="p-4 space-y-4">
                    <div class="mb-4">
                        <x-label class="mb-2">{{ __('Midtrans Mode') }}</x-label>
                        <x-radio.index name="midtrans_mode" value="{{ (!isset($payment_setting['midtrans_mode']) || $payment_setting['midtrans_mode'] == 'sandbox') ? 'sandbox' : 'live' }}" class="flex flex-row !space-y-0 space-x-4">
                            <x-radio.item value="sandbox">{{ __('Sandbox') }}</x-radio.item>
                            <x-radio.item value="live">{{ __('Live') }}</x-radio.item>
                        </x-radio.index>
                    </div>
                    <div>
                        <x-label for="midtrans_secret" class="mb-1.5">{{ __('Secret Key') }}</x-label>
                        <x-input.input type="text" name="midtrans_secret" id="midtrans_secret" value="{{ $payment_setting['midtrans_secret'] ?? '' }}" placeholder="{{ __('Enter Secret Key') }}" class="w-full" />
                    </div>
                </div>
            </div>
            
            <!-- Xendit -->
            <div class="border rounded-lg overflow-hidden">
                <div class="flex items-center justify-between p-4 bg-muted/30">
                    <h3 class="text-sm font-medium">{{ __('Xendit') }}</h3>
                    <div class="flex items-center gap-2 justify-between">
                        <x-label class="">{{ __('On/Off :') }}</x-label>
                        <x-switch name="is_xendit_enabled" :checked="($payment_setting['is_xendit_enabled'] ?? 'off') == 'on'" />
                    </div>
                </div>
                <div class="p-4 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-label for="xendit_api" class="mb-1.5">{{ __('API Key') }}</x-label>
                            <x-input.input type="text" name="xendit_api" id="xendit_api" value="{{ $payment_setting['xendit_api'] ?? '' }}" placeholder="{{ __('Enter API Key') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="xendit_token" class="mb-1.5">{{ __('Token') }}</x-label>
                            <x-input.input type="text" name="xendit_token" id="xendit_token" value="{{ $payment_setting['xendit_token'] ?? '' }}" placeholder="{{ __('Enter Token') }}" class="w-full" />
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Nepalste -->
            <div class="border rounded-lg overflow-hidden">
                <div class="flex items-center justify-between p-4 bg-muted/30">
                    <h3 class="text-sm font-medium">{{ __('Nepalste') }}</h3>
                    <div class="flex items-center gap-2 justify-between">
                        <x-label class="">{{ __('On/Off :') }}</x-label>
                        <x-switch name="is_nepalste_enabled" :checked="($payment_setting['is_nepalste_enabled'] ?? 'off') == 'on'" />
                    </div>
                </div>
                <div class="p-4 space-y-4">
                    <div class="mb-4">
                        <x-label class="mb-2">{{ __('Nepalste Mode') }}</x-label>
                        <x-radio.index name="nepalste_mode" value="{{ (!isset($payment_setting['nepalste_mode']) || $payment_setting['nepalste_mode'] == 'sandbox') ? 'sandbox' : 'live' }}" class="flex flex-row !space-y-0 space-x-4">
                            <x-radio.item value="sandbox">{{ __('Sandbox') }}</x-radio.item>
                            <x-radio.item value="live">{{ __('Live') }}</x-radio.item>
                        </x-radio.index>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-label for="nepalste_public_key" class="mb-1.5">{{ __('Public Key') }}</x-label>
                            <x-input.input type="text" name="nepalste_public_key" id="nepalste_public_key" value="{{ $payment_setting['nepalste_public_key'] ?? '' }}" placeholder="{{ __('Enter Public Key') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="nepalste_secret_key" class="mb-1.5">{{ __('Secret Key') }}</x-label>
                            <x-input.input type="text" name="nepalste_secret_key" id="nepalste_secret_key" value="{{ $payment_setting['nepalste_secret_key'] ?? '' }}" placeholder="{{ __('Enter Secret Key') }}" class="w-full" />
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Paiement Pro -->
            <div class="border rounded-lg overflow-hidden">
                <div class="flex items-center justify-between p-4 bg-muted/30">
                    <h3 class="text-sm font-medium">{{ __('Paiement Pro') }}</h3>
                    <div class="flex items-center gap-2 justify-between">
                        <x-label class="">{{ __('On/Off :') }}</x-label>
                        <x-switch name="is_paiementpro_enabled" :checked="($payment_setting['is_paiementpro_enabled'] ?? 'off') == 'on'" />
                    </div>
                </div>
                <div class="p-4">
                    <div>
                        <x-label for="paiementpro_merchant_id" class="mb-1.5">{{ __('Merchant Id') }}</x-label>
                        <x-input.input type="text" name="paiementpro_merchant_id" id="paiementpro_merchant_id" value="{{ $payment_setting['paiementpro_merchant_id'] ?? '' }}" placeholder="{{ __('Enter Merchant Id') }}" class="w-full" />
                    </div>
                </div>
            </div>
            
            <!-- Fedapay -->
            <div class="border rounded-lg overflow-hidden">
                <div class="flex items-center justify-between p-4 bg-muted/30">
                    <h3 class="text-sm font-medium">{{ __('Fedapay') }}</h3>
                    <div class="flex items-center gap-2 justify-between">
                        <x-label class="">{{ __('On/Off :') }}</x-label>
                        <x-switch name="is_fedapay_enabled" :checked="($payment_setting['is_fedapay_enabled'] ?? 'off') == 'on'" />
                    </div>
                </div>
                <div class="p-4 space-y-4">
                    <div class="mb-4">
                        <x-label class="mb-2">{{ __('Fedapay Mode') }}</x-label>
                        <x-radio.index name="fedapay_mode" value="{{ (!isset($payment_setting['fedapay_mode']) || $payment_setting['fedapay_mode'] == 'sandbox') ? 'sandbox' : 'live' }}" class="flex flex-row !space-y-0 space-x-4">
                            <x-radio.item value="sandbox">{{ __('Sandbox') }}</x-radio.item>
                            <x-radio.item value="live">{{ __('Live') }}</x-radio.item>
                        </x-radio.index>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-label for="fedapay_public_key" class="mb-1.5">{{ __('Public Key') }}</x-label>
                            <x-input.input type="text" name="fedapay_public_key" id="fedapay_public_key" value="{{ $payment_setting['fedapay_public_key'] ?? '' }}" placeholder="{{ __('Enter Public Key') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="fedapay_secret_key" class="mb-1.5">{{ __('Secret Key') }}</x-label>
                            <x-input.input type="text" name="fedapay_secret_key" id="fedapay_secret_key" value="{{ $payment_setting['fedapay_secret_key'] ?? '' }}" placeholder="{{ __('Enter Secret Key') }}" class="w-full" />
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- PayHere -->
            <div class="border rounded-lg overflow-hidden">
                <div class="flex items-center justify-between p-4 bg-muted/30">
                    <h3 class="text-sm font-medium">{{ __('PayHere') }}</h3>
                    <div class="flex items-center gap-2 justify-between">
                        <x-label class="">{{ __('On/Off :') }}</x-label>
                        <x-switch name="is_payhere_enabled" :checked="($payment_setting['is_payhere_enabled'] ?? 'off') == 'on'" />
                    </div>
                </div>
                <div class="p-4 space-y-4">
                    <div class="mb-4">
                        <x-label class="mb-2">{{ __('PayHere Mode') }}</x-label>
                        <x-radio.index name="payhere_mode" value="{{ (!isset($payment_setting['payhere_mode']) || $payment_setting['payhere_mode'] == 'sandbox') ? 'sandbox' : 'live' }}" class="flex flex-row !space-y-0 space-x-4">
                            <x-radio.item value="sandbox">{{ __('Sandbox') }}</x-radio.item>
                            <x-radio.item value="live">{{ __('Live') }}</x-radio.item>
                        </x-radio.index>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-label for="payhere_merchant_id" class="mb-1.5">{{ __('Merchant ID') }}</x-label>
                            <x-input.input type="text" name="payhere_merchant_id" id="payhere_merchant_id" value="{{ $payment_setting['payhere_merchant_id'] ?? '' }}" placeholder="{{ __('Enter Merchant ID') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="payhere_merchant_secret" class="mb-1.5">{{ __('Merchant Secret') }}</x-label>
                            <x-input.input type="text" name="payhere_merchant_secret" id="payhere_merchant_secret" value="{{ $payment_setting['payhere_merchant_secret'] ?? '' }}" placeholder="{{ __('Enter Merchant Secret') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="payhere_app_id" class="mb-1.5">{{ __('App ID') }}</x-label>
                            <x-input.input type="text" name="payhere_app_id" id="payhere_app_id" value="{{ $payment_setting['payhere_app_id'] ?? '' }}" placeholder="{{ __('Enter App ID') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="payhere_app_secret" class="mb-1.5">{{ __('App Secret') }}</x-label>
                            <x-input.input type="text" name="payhere_app_secret" id="payhere_app_secret" value="{{ $payment_setting['payhere_app_secret'] ?? '' }}" placeholder="{{ __('Enter App Secret') }}" class="w-full" />
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- CinetPay -->
            <div class="border rounded-lg overflow-hidden">
                <div class="flex items-center justify-between p-4 bg-muted/30">
                    <h3 class="text-sm font-medium">{{ __('CinetPay') }}</h3>
                    <div class="flex items-center gap-2 justify-between">
                        <x-label class="">{{ __('On/Off :') }}</x-label>
                        <x-switch name="is_cinetpay_enabled" :checked="($payment_setting['is_cinetpay_enabled'] ?? 'off') == 'on'" />
                    </div>
                </div>
                <div class="p-4 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-label for="cinetpay_site_id" class="mb-1.5">{{ __('CinetPay Site ID') }}</x-label>
                            <x-input.input type="text" name="cinetpay_site_id" id="cinetpay_site_id" value="{{ $payment_setting['cinetpay_site_id'] ?? '' }}" placeholder="{{ __('Enter CinetPay Site ID') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="cinetpay_api_key" class="mb-1.5">{{ __('CinetPay API Key') }}</x-label>
                            <x-input.input type="text" name="cinetpay_api_key" id="cinetpay_api_key" value="{{ $payment_setting['cinetpay_api_key'] ?? '' }}" placeholder="{{ __('Enter CinetPay API Key') }}" class="w-full" />
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Tap -->
            <div class="border rounded-lg overflow-hidden">
                <div class="flex items-center justify-between p-4 bg-muted/30">
                    <h3 class="text-sm font-medium">{{ __('Tap') }}</h3>
                    <div class="flex items-center gap-2 justify-between">
                        <x-label class="">{{ __('On/Off :') }}</x-label>
                        <x-switch name="is_tap_enabled" :checked="($payment_setting['is_tap_enabled'] ?? 'off') == 'on'" />
                    </div>
                </div>
                <div class="p-4">
                    <div>
                        <x-label for="tap_secret_key" class="mb-1.5">{{ __('Secret Key') }}</x-label>
                        <x-input.input type="text" name="tap_secret_key" id="tap_secret_key" value="{{ $payment_setting['tap_secret_key'] ?? '' }}" placeholder="{{ __('Enter Secret Key') }}" class="w-full" />
                    </div>
                </div>
            </div>
            
            <!-- AuthorizeNet -->
            <div class="border rounded-lg overflow-hidden">
                <div class="flex items-center justify-between p-4 bg-muted/30">
                    <h3 class="text-sm font-medium">{{ __('AuthorizeNet') }}</h3>
                    <div class="flex items-center gap-2 justify-between">
                        <x-label class="">{{ __('On/Off :') }}</x-label>
                        <x-switch name="is_authorizenet_enabled" :checked="($payment_setting['is_authorizenet_enabled'] ?? 'off') == 'on'" />
                    </div>
                </div>
                <div class="p-4 space-y-4">
                    <div class="mb-4">
                        <x-label class="mb-2">{{ __('AuthorizeNet Mode') }}</x-label>
                        <x-radio.index name="authorizenet_mode" value="{{ (!isset($payment_setting['authorizenet_mode']) || $payment_setting['authorizenet_mode'] == 'sandbox') ? 'sandbox' : 'live' }}" class="flex flex-row !space-y-0 space-x-4">
                            <x-radio.item value="sandbox">{{ __('Sandbox') }}</x-radio.item>
                            <x-radio.item value="live">{{ __('Live') }}</x-radio.item>
                        </x-radio.index>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-label for="authorizenet_merchant_login_id" class="mb-1.5">{{ __('Merchant Login ID') }}</x-label>
                            <x-input.input type="text" name="authorizenet_merchant_login_id" id="authorizenet_merchant_login_id" value="{{ $payment_setting['authorizenet_merchant_login_id'] ?? '' }}" placeholder="{{ __('Enter Merchant Login ID') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="authorizenet_merchant_transaction_key" class="mb-1.5">{{ __('Merchant Transaction Key') }}</x-label>
                            <x-input.input type="text" name="authorizenet_merchant_transaction_key" id="authorizenet_merchant_transaction_key" value="{{ $payment_setting['authorizenet_merchant_transaction_key'] ?? '' }}" placeholder="{{ __('Enter Merchant Transaction Key') }}" class="w-full" />
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Khalti -->
            <div class="border rounded-lg overflow-hidden">
                <div class="flex items-center justify-between p-4 bg-muted/30">
                    <h3 class="text-sm font-medium">{{ __('Khalti') }}</h3>
                    <div class="flex items-center gap-2 justify-between">
                        <x-label class="">{{ __('On/Off :') }}</x-label>
                        <x-switch name="is_khalti_enabled" :checked="($payment_setting['is_khalti_enabled'] ?? 'off') == 'on'" />
                    </div>
                </div>
                <div class="p-4 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-label for="khalti_public_key" class="mb-1.5">{{ __('Public Key') }}</x-label>
                            <x-input.input type="text" name="khalti_public_key" id="khalti_public_key" value="{{ $payment_setting['khalti_public_key'] ?? '' }}" placeholder="{{ __('Enter Public Key') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="khalti_secret_key" class="mb-1.5">{{ __('Secret Key') }}</x-label>
                            <x-input.input type="text" name="khalti_secret_key" id="khalti_secret_key" value="{{ $payment_setting['khalti_secret_key'] ?? '' }}" placeholder="{{ __('Enter Secret Key') }}" class="w-full" />
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Ozow -->
            <div class="border rounded-lg overflow-hidden">
                <div class="flex items-center justify-between p-4 bg-muted/30">
                    <h3 class="text-sm font-medium">{{ __('Ozow') }}</h3>
                    <div class="flex items-center gap-2 justify-between">
                        <x-label class="">{{ __('On/Off :') }}</x-label>
                        <x-switch name="is_ozow_enabled" :checked="($payment_setting['is_ozow_enabled'] ?? 'off') == 'on'" />
                    </div>
                </div>
                <div class="p-4 space-y-4">
                    <div class="mb-4">
                        <x-label class="mb-2">{{ __('Ozow Mode') }}</x-label>
                        <x-radio.index name="ozow_mode" value="{{ (!isset($payment_setting['ozow_mode']) || $payment_setting['ozow_mode'] == 'sandbox') ? 'sandbox' : 'live' }}" class="flex flex-row !space-y-0 space-x-4">
                            <x-radio.item value="sandbox">{{ __('Sandbox') }}</x-radio.item>
                            <x-radio.item value="live">{{ __('Live') }}</x-radio.item>
                        </x-radio.index>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <x-label for="ozow_site_key" class="mb-1.5">{{ __('Site Key') }}</x-label>
                            <x-input.input type="text" name="ozow_site_key" id="ozow_site_key" value="{{ $payment_setting['ozow_site_key'] ?? '' }}" placeholder="{{ __('Enter Site Key') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="ozow_private_key" class="mb-1.5">{{ __('Private Key') }}</x-label>
                            <x-input.input type="text" name="ozow_private_key" id="ozow_private_key" value="{{ $payment_setting['ozow_private_key'] ?? '' }}" placeholder="{{ __('Enter Private Key') }}" class="w-full" />
                        </div>
                        <div>
                            <x-label for="ozow_api_key" class="mb-1.5">{{ __('Api Key') }}</x-label>
                            <x-input.input type="text" name="ozow_api_key" id="ozow_api_key" value="{{ $payment_setting['ozow_api_key'] ?? '' }}" placeholder="{{ __('Enter Api Key') }}" class="w-full" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-8 flex justify-end">
            <x-button.index type="submit" class="px-6">
                {{ __('Save Changes') }}
            </x-button.index>
        </div>
    </x-form.index>
</div>