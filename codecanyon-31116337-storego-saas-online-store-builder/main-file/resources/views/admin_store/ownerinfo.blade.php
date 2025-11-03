@props(['user', 'users_data', 'store_data'])
<x-dialog.content size="lg">
    <x-dialog.header>
        <x-dialog.title>{{ __('Owner Info') }}</x-dialog.title>
    </x-dialog.header>
    @php
        $profile = \App\Models\Utility::get_file('uploads/profile/');
    @endphp
    <div class="py-4">
        <x-card class="mb-4">
            <x-card.content>
                <div class="grid grid-cols-3 gap-4">
                    <div class="text-center">
                        <h6 class="text-gray-700 text-sm font-semibold">{{ __('Total Store') }}</h6>
                        <p class="text-lg font-medium text-yellow-500">
                            <i class="ti ti-users mr-1"></i><span class="total_store">{{ $store_data['total_store'] }}</span>
                        </p>
                    </div>
                    <div class="text-center">
                        <h6 class="text-gray-700 text-sm font-semibold">{{ __('Active Store') }}</h6>
                        <p class="text-lg font-medium text-blue-600">
                            <i class="ti ti-users mr-1"></i><span class="active_store">{{ $store_data['active_store'] }}</span>
                        </p>
                    </div>
                    <div class="text-center">
                        <h6 class="text-gray-700 text-sm font-semibold">{{ __('Disable Store') }}</h6>
                        <p class="text-lg font-medium text-red-600">
                            <i class="ti ti-users mr-1"></i><span class="disable_store">{{ $store_data['disable_store'] }}</span>
                        </p>
                    </div>
                </div>
            </x-card.content>
        </x-card>

        <x-card>
            <x-card.content>
                @php
                    $firstStore = reset($users_data);
                    $storeId = $firstStore['store_id'];
                @endphp
                <!-- Custom Tab Section -->
                <div class="custom-tabs">
                    <!-- Tab Navigation -->
                    <div class="grid grid-cols-[repeat(auto-fit,minmax(120px,1fr))] gap-2 border-b border-gray-200 mb-4 pb-2">
                        @foreach ($users_data as $key => $user_data)
                            @php $store = \App\Models\Store::find($user_data['store_id']); @endphp
                            <button 
                                class="tab-button w-full px-3 py-2 text-sm text-center font-medium whitespace-nowrap transition-colors {{ $loop->first ? 'bg-primary text-primary-foreground' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50' }}"
                                data-tab="store-{{ $store->id }}"
                                onclick="switchTab('store-{{ $store->id }}', this)"
                            >
                                {{ $store->name }}
                            </button>
                        @endforeach
                    </div>

                    <!-- Tab Content -->
                    @foreach ($users_data as $key => $user_data)
                        @php
                            $users = \App\Models\User::where('created_by', $user->id)->where('current_store', $user_data['store_id'])->get();
                            $store = \App\Models\Store::find($user_data['store_id']);
                        @endphp
                        <div 
                            id="store-{{ $store->id }}" 
                            class="tab-content {{ $loop->first ? '' : 'hidden' }}"
                        >
                            <div class="space-y-4">
                                <div class="flex justify-end items-center mb-4">
                                    <small class="text-red-600">{{ __('* Please ensure that if you disable the store, all users within this store are also disabled.') }}</small>
                                    <label class="inline-flex items-center cursor-pointer ml-3 store_display_switch">
                                        <x-switch name="store_display" id="store_display" class="is_store_enabled" :checked="isset($store) && $store->is_store_enabled == '1' ? true : false"
                                            data-id="{{ $store->id }}"
                                            data-owner="{{ $user->id }}"
                                            data-name="store" />
                                    </label>
                                </div>
                                <hr class="my-2">
                                <div class="grid grid-cols-3 gap-4 text-center mb-4" data-store-id="{{ $store->id }}">
                                    <div>
                                        <p class="text-sm text-gray-600">{{ __('Total Users') }}</p>
                                        <p class="text-lg font-medium text-yellow-500 total_users">{{ $user_data['total_users'] }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">{{ __('Active Users') }}</p>
                                        <p class="text-lg font-medium text-blue-600 active_users">{{ $user_data['active_users'] }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">{{ __('Disable Users') }}</p>
                                        <p class="text-lg font-medium text-red-600 disable_users">{{ $user_data['disable_users'] }}</p>
                                    </div>
                                </div>
            
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4" id="user_section_{{ $store->id }}">
                                    @forelse ($users as $userData)
                                        <div class="flex items-center justify-between bg-gray-100 p-3 rounded">
                                            <div class="flex items-center">
                                                <x-avatar class="size-9 border-2 border-primary-500 mr-3">
                                                    @if($userData->avatar)
                                                        <x-avatar.image src="{{ $profile . '/' . $userData->avatar }}" alt="{{ $userData->name }}" />
                                                    @else
                                                        <x-avatar.fallback>{{ strtoupper(substr($userData->name, 0, 2)) }}</x-avatar.fallback>
                                                    @endif
                                                </x-avatar> 
                                                <span class="text-sm font-medium">{{ $userData->name }}</span>
                                            </div>
                                            <label class="inline-flex items-center cursor-pointer store_display_switch">
                                                @if ($store->is_store_enabled == 1)
                                                    <x-switch name="store_display" id="store_display" class="is_store_enabled" :checked="isset($userData) && $userData->is_active == '1' ? true : false"
                                                        data-id="{{ $userData->id }}"
                                                        data-owner="{{ $userData->id }}"
                                                        data-name="user" />
                                                @else
                                                    <x-switch name="store_display" id="store_display" class="is_store_enabled" :checked="isset($userData) && $userData->is_active == '1' ? true : false"
                                                        data-id="{{ $userData->id }}"
                                                        data-owner="{{ $userData->id }}"
                                                        data-name="user"
                                                        disabled />
                                                @endif
                                            </label>
                                        </div>
                                    @empty
                                        <div class="col-span-full text-center text-sm text-gray-500">{{ __('User not found.!') }}</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <script>
                    function switchTab(tabId, buttonElement) {
                        // Hide all tab contents
                        document.querySelectorAll('.tab-content').forEach(content => {
                            content.classList.add('hidden');
                        });
                        
                        // Remove active styles from all buttons
                        document.querySelectorAll('.tab-button').forEach(button => {
                            button.classList.remove('bg-primary', 'text-primary-foreground');
                            button.classList.add('text-gray-500', 'hover:text-gray-700', 'hover:bg-gray-50');
                            button.removeAttribute('style');
                        });
                        
                        // Show selected tab content
                        document.getElementById(tabId).classList.remove('hidden');
                        
                        // Add active styles to clicked button
                        buttonElement.classList.remove('text-gray-500', 'hover:text-gray-700', 'hover:bg-gray-50');
                        buttonElement.classList.add('bg-primary', 'text-primary-foreground');
                    }
                </script>
            </x-card.content>
        </x-card>

    </div>
</x-dialog.content>
