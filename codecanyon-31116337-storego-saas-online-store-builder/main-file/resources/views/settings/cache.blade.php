<div class="bg-card border rounded-lg p-6 shadow-sm">
    <h2 class="text-2xl font-semibold mb-6">{{ __('Cache Settings') }}</h2>
    
    <div class="space-y-6">
        <div class="grid grid-cols-1">
            <div>
                <p class="text-sm text-muted-foreground mb-4">{{ __('This is a page meant for more advanced users, simply ignore it if you do not understand what cache is.') }}</p>
                <div class="relative mt-1">
                    <x-input.input type="text" name="mail_driver" id="mail_driver" value="{{ \App\Models\Utility::GetCacheSize() }}" class="block w-full bg-muted" readonly />
                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                        {{ __('MB') }}
                    </div>
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <a href = "{{ url('config-cache') }}">
                    <x-button.index type="button" class="px-6">
                        {{ __('Clear Cache') }}
                    </x-button.index>
                </a>
            </div>
        </div>
    </div>
</div>