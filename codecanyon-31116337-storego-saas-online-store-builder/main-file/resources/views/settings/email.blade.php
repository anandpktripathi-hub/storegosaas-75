<div class="bg-card border rounded-lg p-6 shadow-sm">
    <h2 class="text-2xl font-semibold mb-1">{{ __('Email Settings') }}</h2>
    @php
        $settings = $user->type == 'super admin' ? $settings : $store_settings;
    @endphp
    @if ($user->type == 'super admin')
        <p class="text-xs text-muted-foreground mb-6">{{ __('(This SMTP will be used for system-level email sending. Additionally, if a company user does not set their SMTP, then this SMTP will be used for sending emails.)') }}</p>
    @else
        <p class="text-xs text-muted-foreground mb-6">{{ __('( This SMTP will be used for sending your company-level email. If this field is empty, then SuperAdmin SMTP will be used for sending emails. )') }}</p>
    @endif
    <x-form.index action="{{ $user->type == 'super admin' ? route('email.setting') : route('owner.email.setting', $store_settings->slug) }}" method="POST" id="email_settings_form">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
            <!-- Mail Driver -->
            <div class="col-span-1">
                <x-label for="mail_driver" class="mb-1.5">{{ __('Mail Driver') }}</x-label>
                <x-input.input type="text" name="mail_driver" id="mail_driver" value="{{ $settings['mail_driver'] ?? '' }}" placeholder="{{ __('Enter Mail Driver') }}" class="w-full" />
            </div>
            
            <!-- Mail Host -->
            <div class="col-span-1">
                <x-label for="mail_host" class="mb-1.5">{{ __('Mail Host') }}</x-label>
                <x-input.input type="text" name="mail_host" id="mail_host" value="{{ $settings['mail_host'] ?? '' }}" placeholder="{{ __('Enter Mail Host') }}" class="w-full" />
            </div>
            
            <!-- Mail Port -->
            <div class="col-span-1">
                <x-label for="mail_port" class="mb-1.5">{{ __('Mail Port') }}</x-label>
                <x-input.input type="text" name="mail_port" id="mail_port" value="{{ $settings['mail_port'] ?? '' }}" placeholder="{{ __('Enter Mail Port') }}" class="w-full" />
            </div>
            
            <!-- Mail Username -->
            <div class="col-span-1">
                <x-label for="mail_username" class="mb-1.5">{{ __('Mail Username') }}</x-label>
                <x-input.input type="text" name="mail_username" id="mail_username" value="{{ $settings['mail_username'] ?? '' }}" placeholder="{{ __('Enter Mail Username') }}" class="w-full" />
            </div>
            
            <!-- Mail Password -->
            <div class="col-span-1">
                <x-label for="mail_password" class="mb-1.5">{{ __('Mail Password') }}</x-label>
                <x-input.input type="password" name="mail_password" id="mail_password" value="{{ $settings['mail_password'] ?? '' }}" placeholder="{{ __('Enter Mail Password') }}" class="w-full" />
            </div>
            
            <!-- Mail Encryption -->
            <div class="col-span-1">
                <x-label for="mail_encryption" class="mb-1.5">{{ __('Mail Encryption') }}</x-label>
                <x-input.input type="text" name="mail_encryption" id="mail_encryption" value="{{ $settings['mail_encryption'] ?? '' }}" placeholder="{{ __('Enter Mail Encryption') }}" class="w-full" />
            </div>
            
            <!-- Mail From Address -->
            <div class="col-span-1">
                <x-label for="mail_from_address" class="mb-1.5">{{ __('Mail From Address') }}</x-label>
                <x-input.input type="email" name="mail_from_address" id="mail_from_address" value="{{ $settings['mail_from_address'] ?? '' }}" placeholder="{{ __('Enter Mail From Address') }}" class="w-full" />
            </div>
            
            <!-- Mail From Name -->
            <div class="col-span-1">
                <x-label for="mail_from_name" class="mb-1.5">{{ __('Mail From Name') }}</x-label>
                <x-input.input type="text" name="mail_from_name" id="mail_from_name" value="{{ $settings['mail_from_name'] ?? '' }}" placeholder="{{ __('Enter Mail From Name') }}" class="w-full" />
            </div>
        </div>
        
        <div class="mt-8 flex flex-wrap justify-between gap-2">
            <x-dialog>
                <x-dialog.trigger>
                    <x-tooltip.index>
                        <x-tooltip.trigger>
                            <x-button.index type="button" id="send_mail" class="flex-1">
                                {{ __('Send Test Mail') }}
                            </x-button.index>
                        </x-tooltip.trigger>
                        <x-tooltip.content>
                            {{ __('Send Test Mail') }}
                        </x-tooltip.content>
                    </x-tooltip.index>
                </x-dialog.trigger>
                @component('settings.test_mail', ['settings' => $settings])
                @endcomponent
            </x-dialog>
            
            <x-button.index type="submit" class="px-6">
                {{ __('Save Changes') }}
            </x-button.index>
        </div>
    </x-form.index>
</div>

@push('script-page')
    <script type="text/javascript">
        // Populate test mail modal with current form values
        document.addEventListener('DOMContentLoaded', function() {
            const testMailButton = document.getElementById('send_mail');
            if (testMailButton) {
                testMailButton.addEventListener('click', function() {
                    document.getElementById('test_mail_driver').value = document.getElementById('mail_driver').value;
                    document.getElementById('test_mail_host').value = document.getElementById('mail_host').value;
                    document.getElementById('test_mail_port').value = document.getElementById('mail_port').value;
                    document.getElementById('test_mail_username').value = document.getElementById('mail_username').value;
                    document.getElementById('test_mail_password').value = document.getElementById('mail_password').value;
                    document.getElementById('test_mail_encryption').value = document.getElementById('mail_encryption').value;
                    document.getElementById('test_mail_from_address').value = document.getElementById('mail_from_address').value;
                    document.getElementById('test_mail_from_name').value = document.getElementById('mail_from_name').value;
                });
            }
        });

        $(document).on('click', '#send_test_mail_btn', function(e) {
            e.preventDefault();
            $("#email_sending").show();
            
            var formData = {
                _token: $('meta[name="csrf-token"]').attr('content') || $('input[name="_token"]').val(),
                mail_driver: $('#test_mail_driver').val(),
                mail_host: $('#test_mail_host').val(),
                mail_port: $('#test_mail_port').val(),
                mail_username: $('#test_mail_username').val(),
                mail_password: $('#test_mail_password').val(),
                mail_encryption: $('#test_mail_encryption').val(),
                mail_from_address: $('#test_mail_from_address').val(),
                mail_from_name: $('#test_mail_from_name').val(),
                email: $('#email').val()
            };
            
            console.log(formData);
            
            $.ajax({
                type: "post",
                url: '{{ route("test.send.mail") }}',
                data: formData,
                cache: false,
                beforeSend: function() {
                    $(this).attr('disabled', 'disabled');
                },
                success: function(data) {
                    if (data.is_success) {
                        show_toastr('Success', data.message, 'success');
                        $('[data-state="open"]').click();
                    } else {
                        show_toastr('Error', data.message, 'error');
                    }
                    $("#email_sending").hide();
                },
                complete: function() {
                    $('#send_test_mail_btn').removeAttr('disabled');
                },
            });
        });
    </script>
@endpush