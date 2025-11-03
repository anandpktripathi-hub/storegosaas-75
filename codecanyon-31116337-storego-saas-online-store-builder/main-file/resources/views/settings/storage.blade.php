<div class="bg-card border rounded-lg p-6 shadow-sm">
    <h2 class="text-2xl font-semibold mb-6">{{ __('Storage Settings') }}</h2>
    
    <x-form.index action="{{ route('storage.setting.store') }}" method="POST">
        <div>
            <h3 class="text-lg font-medium mb-2">{{ __('Storage Type') }}</h3>
            <x-tabs defaultValue="{{ $storagesetting['storage_setting'] ?? 'local' }}" class="overflow-x-auto">
                <x-tabs.list>
                    <x-tabs.trigger class="px-4 py-4 text-sm rounded-t-md aria-selected:bg-background aria-selected:border-b-2 aria-selected:border-primary hover:bg-muted transition" value="local">{{ __('Local Storage') }}</x-tabs.trigger>
                    <x-tabs.trigger class="px-4 py-4 text-sm rounded-t-md aria-selected:bg-background aria-selected:border-b-2 aria-selected:border-primary hover:bg-muted transition" value="s3">{{ __('AWS S3 Storage') }}</x-tabs.trigger>
                    <x-tabs.trigger class="px-4 py-4 text-sm rounded-t-md aria-selected:bg-background aria-selected:border-b-2 aria-selected:border-primary hover:bg-muted transition" value="wasabi">{{ __('Wasabi Storage') }}</x-tabs.trigger>
                </x-tabs.list>
                <input type="hidden" name="storage_setting" id="storage_setting" value="{{ $storagesetting['storage_setting'] ?? 'local' }}" />
                <x-tabs.content value="local" class="pt-4">
                    <div class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <x-label for="local_storage_validation" class="mb-1.5">{{ __('Only Upload Files') }}</x-label>
                                <x-select.multiple name="local_storage_validation[]" :value="$local_storage_validations ?? []" :options="$file_type" placeholder="{{ __('Select file types') }}" class="w-full" />
                            </div>
                            <div>
                                <x-label for="local_storage_max_upload_size" class="mb-1.5">{{ __('Max upload size ( In KB)') }}</x-label>
                                <x-input.input type="number" name="local_storage_max_upload_size" id="local_storage_max_upload_size" value="{{ $settings['local_storage_max_upload_size'] ?? '' }}" placeholder="{{ __('Max upload size') }}" class="w-full" />
                            </div>
                        </div>
                    </div>
                </x-tabs.content>
                <x-tabs.content value="s3" class="pt-4">
                    <div class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <x-label for="s3_key" class="mb-1.5">{{ __('S3 Key') }}</x-label>
                                <x-input.input type="text" name="s3_key" id="s3_key" value="{{ $settings['s3_key'] ?? '' }}" placeholder="{{ __('Enter S3 Key') }}" class="w-full" />
                            </div>
                            <div>
                                <x-label for="s3_secret" class="mb-1.5">{{ __('S3 Secret') }}</x-label>
                                <x-input.input type="password" name="s3_secret" id="s3_secret" value="{{ $settings['s3_secret'] ?? '' }}" placeholder="{{ __('Enter S3 Secret') }}" class="w-full" />
                            </div>
                            <div>
                                <x-label for="s3_region" class="mb-1.5">{{ __('S3 Region') }}</x-label>
                                <x-input.input type="text" name="s3_region" id="s3_region" value="{{ $settings['s3_region'] ?? '' }}" placeholder="{{ __('Enter S3 Region') }}" class="w-full" />
                            </div>
                            <div>
                                <x-label for="s3_bucket" class="mb-1.5">{{ __('S3 Bucket') }}</x-label>
                                <x-input.input type="text" name="s3_bucket" id="s3_bucket" value="{{ $settings['s3_bucket'] ?? '' }}" placeholder="{{ __('Enter S3 Bucket') }}" class="w-full" />
                            </div>
                            <div>
                                <x-label for="s3_url" class="mb-1.5">{{ __('S3 URL') }}</x-label>
                                <x-input.input type="text" name="s3_url" id="s3_url" value="{{ $settings['s3_url'] ?? '' }}" placeholder="{{ __('Enter S3 URL') }}" class="w-full" />
                            </div>
                            <div>
                                <x-label for="s3_endpoint" class="mb-1.5">{{ __('S3 Endpoint') }}</x-label>
                                <x-input.input type="text" name="s3_endpoint" id="s3_endpoint" value="{{ $settings['s3_endpoint'] ?? '' }}" placeholder="{{ __('Enter S3 Endpoint') }}" class="w-full" />
                            </div>
                            <div>
                                <x-label for="s3_storage_validation" class="mb-1.5">{{ __('Only Upload Files') }}</x-label>
                                <x-select.multiple name="s3_storage_validation[]" :value="$s3_storage_validations ?? []" :options="$file_type" placeholder="{{ __('Select file types') }}" class="w-full" />
                            </div>
                            <div>
                                <x-label for="s3_max_upload_size" class="mb-1.5">{{ __('Max upload size ( In KB)') }}</x-label>
                                <x-input.input type="number" name="s3_max_upload_size" id="s3_max_upload_size" value="{{ $settings['s3_max_upload_size'] ?? '' }}" placeholder="{{ __('Max upload size') }}" class="w-full" />
                            </div>
                        </div>
                    </div>
                </x-tabs.content>
                <x-tabs.content value="wasabi" class="pt-4">
                    <div class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <x-label for="wasabi_key" class="mb-1.5">{{ __('Wasabi Key') }}</x-label>
                                <x-input.input type="text" name="wasabi_key" id="wasabi_key" value="{{ $settings['wasabi_key'] ?? '' }}" placeholder="{{ __('Enter Wasabi Key') }}" class="w-full" />
                            </div>
                            <div>
                                <x-label for="wasabi_secret" class="mb-1.5">{{ __('Wasabi Secret') }}</x-label>
                                <x-input.input type="password" name="wasabi_secret" id="wasabi_secret" value="{{ $settings['wasabi_secret'] ?? '' }}" placeholder="{{ __('Enter Wasabi Secret') }}" class="w-full" />
                            </div>
                            <div>
                                <x-label for="wasabi_region" class="mb-1.5">{{ __('Wasabi Region') }}</x-label>
                                <x-input.input type="text" name="wasabi_region" id="wasabi_region" value="{{ $settings['wasabi_region'] ?? '' }}" placeholder="{{ __('Enter Wasabi Region') }}" class="w-full" />
                            </div>
                            <div>
                                <x-label for="wasabi_bucket" class="mb-1.5">{{ __('Wasabi Bucket') }}</x-label>
                                <x-input.input type="text" name="wasabi_bucket" id="wasabi_bucket" value="{{ $settings['wasabi_bucket'] ?? '' }}" placeholder="{{ __('Enter Wasabi Bucket') }}" class="w-full" />
                            </div>
                            <div>
                                <x-label for="wasabi_url" class="mb-1.5">{{ __('Wasabi URL') }}</x-label>
                                <x-input.input type="text" name="wasabi_url" id="wasabi_url" value="{{ $settings['wasabi_url'] ?? '' }}" placeholder="{{ __('Enter Wasabi URL') }}" class="w-full" />
                            </div>
                            <div>
                                <x-label for="wasabi_root" class="mb-1.5">{{ __('Wasabi Root') }}</x-label>
                                <x-input.input type="text" name="wasabi_root" id="wasabi_root" value="{{ $settings['wasabi_root'] ?? '' }}" placeholder="{{ __('Enter Wasabi Root') }}" class="w-full" />
                            </div>
                            <div>
                                <x-label for="wasabi_storage_validation" class="mb-1.5">{{ __('Only Upload Files') }}</x-label>
                                <x-select.multiple name="wasabi_storage_validation[]" :value="$wasabi_storage_validations ?? []" :options="$file_type" placeholder="{{ __('Select file types') }}" class="w-full" />
                            </div>
                            <div>
                                <x-label for="wasabi_max_upload_size" class="mb-1.5">{{ __('Max upload size ( In KB)') }}</x-label>
                                <x-input.input type="number" name="wasabi_max_upload_size" id="wasabi_max_upload_size" value="{{ $settings['wasabi_max_upload_size'] ?? '' }}" placeholder="{{ __('Max upload size') }}" class="w-full" />
                            </div>
                        </div>
                    </div>
                </x-tabs.content>
            </x-tabs>
        </div>

        <div class="mt-8 flex justify-end">
            <x-button.index type="submit" class="px-6">
                {{ __('Save Changes') }}
            </x-button.index>
        </div>
    </x-form.index>
</div>

@push('script-page')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tabTriggers = document.querySelectorAll('[data-value="local"], [data-value="s3"], [data-value="wasabi"]');
            const storageInput = document.getElementById('storage_setting');
            
            tabTriggers.forEach(trigger => {
                trigger.addEventListener('click', function() {
                    const value = this.getAttribute('data-value');
                    storageInput.value = value;
                });
            });
        });
    </script>
@endpush