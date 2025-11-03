<div class="bg-card border rounded-lg p-6 shadow-sm">
    <h2 class="text-2xl font-semibold mb-6">{{ __('Twilio Settings') }}</h2>
    
    <x-form.index action="{{ route('owner.twilio.setting', $store_settings->slug) }}" method="POST">
        <div class="space-y-6">
            <!-- Enable Twilio -->
            <div class="p-4 bg-muted/30 rounded-md border">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-medium">{{ __('Enable Twilio') }}</h3>
                        {{-- <p class="text-sm text-muted-foreground">{{ __('Send SMS notifications using Twilio') }}</p> --}}
                    </div>
                    <x-switch name="is_twilio_enabled" :checked="($store_settings['is_twilio_enabled'] ?? 'off') == 'on'" />
                </div>
            </div>
            
            <!-- Twilio Configuration -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
                <div class="col-span-1">
                    <x-label for="twilio_sid" class="mb-1.5">{{ __('Twilio SID') }}</x-label>
                    <x-input.input type="text" name="twilio_sid" id="twilio_sid" value="{{ $store_settings['twilio_sid'] ?? '' }}" placeholder="{{__('Enter Twilio SID')}}" class="w-full" />
                </div>
                <div class="col-span-1">
                    <x-label for="twilio_token" class="mb-1.5">{{ __('Twilio Token') }}</x-label>
                    <x-input.input type="text" name="twilio_token" id="twilio_token" value="{{ $store_settings['twilio_token'] ?? '' }}" placeholder="{{__('Enter Twilio Token')}}" class="w-full" />
                </div>
                <div class="col-span-1">
                    <x-label for="twilio_from" class="mb-1.5">{{ __('Twilio From') }}</x-label>
                    <x-input.input type="text" name="twilio_from" id="twilio_from" value="{{ $store_settings['twilio_from'] ?? '' }}" placeholder="{{__('Enter Twilio From')}}" class="w-full" />
                </div>
                <div class="col-span-1">
                    <x-label for="notification_number" class="mb-1.5">{{ __('Notification Number') }}</x-label>
                    <x-input.input type="text" name="notification_number" id="notification_number" value="{{ $store_settings['notification_number'] ?? '' }}" placeholder="{{__('Enter Notification Number')}}" class="w-full" />
                    <p class="text-xs text-muted-foreground mt-1">{{ __('Note : Use country code with your number.') }}</p>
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
