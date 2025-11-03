@props(['settings'])

<x-dialog.content>
    <x-dialog.header>
        <x-dialog.title>{{ __('Send Test Mail') }}</x-dialog.title>
    </x-dialog.header>

    <x-form.index action="{{ route('test.send.mail') }}" method="POST" id="test_email" enctype="multipart/form-data" class="needs-validation" novalidate>
        <input type="hidden" name="test_mail_driver" id="test_mail_driver" value="{{ $settings['mail_driver'] ?? 'smtp' }}" />
        <input type="hidden" name="test_mail_host" id="test_mail_host" value="{{ $settings['mail_host'] ?? '' }}" />
        <input type="hidden" name="test_mail_port" id="test_mail_port" value="{{ $settings['mail_port'] ?? '587' }}" />
        <input type="hidden" name="test_mail_username" id="test_mail_username" value="{{ $settings['mail_username'] ?? '' }}" />
        <input type="hidden" name="test_mail_password" id="test_mail_password" value="{{ $settings['mail_password'] ?? '' }}" />
        <input type="hidden" name="test_mail_encryption" id="test_mail_encryption" value="{{ $settings['mail_encryption'] ?? '' }}" />
        <input type="hidden" name="test_mail_from_address" id="test_mail_from_address" value="{{ $settings['mail_from_address'] ?? '' }}" />
        <input type="hidden" name="test_mail_from_name" id="test_mail_from_name" value="{{ $settings['mail_from_name'] ?? '' }}" />

        <div class="mb-4">
            <x-label for="email" class="mb-1.5">{{ __('E-Mail Address') }} <x-required></x-required></x-label>
            <x-input.input type="email" name="email" id="email" placeholder="{{ __('Enter Email') }}" class="w-full" />
        </div>
        
        <x-dialog.footer>
            <span id="email_sending" class="hidden">{{ __('Sending...') }}</span>
            <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
            <x-button.index type="button" id="send_test_mail_btn">{{ __('Send Test Mail') }}</x-button.index>
        </x-dialog.footer>
    </x-form.index>
</x-dialog.content>