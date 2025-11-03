<div class="bg-card border rounded-lg p-6 shadow-sm">
    <h2 class="text-2xl font-semibold mb-6">{{ __('Chat GPT Settings') }}</h2>
    
    <x-form.index action="{{ route('settings.chatgptkey') }}" method="POST">
        <div class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <x-label for="chatgpt_key" class="mb-1.5">{{ __('Chat GPT Key') }}</x-label>
                    <x-input.input type="text" name="chatgpt_key" id="chatgpt_key" value="{{ $settings['chatgpt_key'] ?? '' }}" placeholder="{{ __('Enter Chat GPT Key') }}" class="w-full pr-10" />
                </div>
                <div>
                    <x-label for="chatgpt_model_name" class="mb-1.5">{{ __('Chat GPT Model') }}</x-label>
                    <select name="chatgpt_model_name" id="chatgpt_model_name" class="flex w-full rounded-md border border-input bg-background ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 h-10 px-3 py-2 text-sm pr-10" required>
                        @foreach($aiModels as $groupLabel => $options)
                            @if(is_array($options))
                                <optgroup label="{{ $groupLabel }}">
                                    @foreach($options as $key => $model)
                                        <option value="{{ $key }}" {{ isset($settings['chatgpt_model_name']) && $settings['chatgpt_model_name'] == $key ? 'selected' : '' }}>
                                            {{ $model }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endif
                        @endforeach
                    </select>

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
