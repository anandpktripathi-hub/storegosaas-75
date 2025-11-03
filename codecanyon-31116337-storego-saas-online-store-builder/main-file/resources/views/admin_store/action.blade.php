<div class="flex items-center justify-start gap-2">
    @if(Auth::user()->type == "super admin")
        <x-dialog>
            <x-dialog.trigger>
                <x-tooltip.index>
                    <x-tooltip.trigger>
                        <x-button.index type="button" variant="outline" size="sm">
                            <x-icons name="atom" class="w-3.5 h-3.5" />
                        </x-button.index>
                    </x-tooltip.trigger>
                    <x-tooltip.content>
                        {{ __('Owner Info') }}
                    </x-tooltip.content>
                </x-tooltip.index>
            </x-dialog.trigger>
            @component('admin_store.ownerinfo', ['user' => $user, 'users_data' => $users_data, 'store_data' => $store_data])
            @endcomponent
        </x-dialog>

        <x-tooltip>
            <x-tooltip.trigger>
                <a href="{{ route('login.with.owner', $user->id) }}">
                    <x-button.index type="button" variant="outline" size="sm" class=""> 
                        <x-icons name="replace" class="w-3.5 h-3.5" />
                    </x-button.index>
                </a>
            </x-tooltip.trigger>
            <x-tooltip.content>
                {{ __('Login As Owner') }}
            </x-tooltip.content>
        </x-tooltip>

        <x-dialog>
            <x-dialog.trigger>
                <x-tooltip.index>
                    <x-tooltip.trigger>
                        <x-button.index type="button" variant="outline" size="sm">
                            <x-icons name="adjustments" class="w-3.5 h-3.5" />
                        </x-button.index>
                    </x-tooltip.trigger>
                    <x-tooltip.content>
                        {{ __('Store Links') }}
                    </x-tooltip.content>
                </x-tooltip.index>
            </x-dialog.trigger>
            @component('admin_store.storelinks', ['user' => $user, 'stores' => $stores, 'storesNames' => $storesNames])
            @endcomponent
        </x-dialog>
    @endif

    @if ($user->is_enable_login == 1)
        <x-tooltip>
            <x-tooltip.trigger>
                <a href="{{ route('users.login', \Crypt::encrypt($user->id)) }}">
                <x-button.index type="button" variant="outline" size="sm" class="text-destructive hover:text-destructive"> 
                    <x-icons name="road-sign" class="w-3.5 h-3.5" />
                </x-button.index>
                </a>
            </x-tooltip.trigger>
            <x-tooltip.content>
                {{ __('Login Disable') }}
            </x-tooltip.content>
        </x-tooltip>
    @elseif ($user->is_enable_login == 0 && $user->password == null)
        <x-dialog>
            <x-dialog.trigger>
                <x-tooltip.index>
                    <x-tooltip.trigger>
                        <x-button.index type="button" variant="outline" size="sm" class="text-green-700 hover:text-green-700 login_enable"> 
                            <x-icons name="road-sign" class="w-3.5 h-3.5" />
                        </x-button.index>
                    </x-tooltip.trigger>
                    <x-tooltip.content>
                        {{ __('Login Enable') }}
                    </x-tooltip.content>
                </x-tooltip.index>
            </x-dialog.trigger>
            @component('admin_store.reset', ['user' => $user])
            @endcomponent
        </x-dialog>
    @else
        <x-tooltip>
            <x-tooltip.trigger>
                <a href="{{ route('users.login', \Crypt::encrypt($user->id)) }}">
                <x-button.index type="button" variant="outline" size="sm" class="text-green-700 hover:text-green-700"> 
                    <x-icons name="road-sign" class="w-3.5 h-3.5" />
                </x-button.index>
                </a>
            </x-tooltip.trigger>
            <x-tooltip.content>
                {{ __('Login Enable') }}
            </x-tooltip.content>
        </x-tooltip>
    @endif

    @can('Upgrade Plans')
        <x-dialog>
            <x-dialog.trigger>
                <x-tooltip.index>
                    <x-tooltip.trigger>
                        <x-button.index type="button" variant="outline" size="sm">
                            <x-icons name="trophy" class="w-3.5 h-3.5" />
                        </x-button.index>
                    </x-tooltip.trigger>
                    <x-tooltip.content>
                        {{ __('Upgrade Plan') }}
                    </x-tooltip.content>
                </x-tooltip.index>
            </x-dialog.trigger>
            @component('user.plan', ['user' => $user, 'plans' => $plans, 'admin_payments_setting' => $admin_payments_setting])
            @endcomponent
        </x-dialog>
    @endcan

    @can('Reset Password')
        <x-dialog>
            <x-dialog.trigger>
                <x-tooltip.index>
                    <x-tooltip.trigger>
                        <x-button.index type="button" variant="outline" size="sm">
                            <x-icons name="key" class="w-3.5 h-3.5" />
                        </x-button.index>
                    </x-tooltip.trigger>
                    <x-tooltip.content>
                        {{ __('Reset Password') }}
                    </x-tooltip.content>
                </x-tooltip.index>
            </x-dialog.trigger>
            @component('admin_store.reset', ['user' => $user])
            @endcomponent
        </x-dialog>
    @endcan
    
    @can('Edit Store')
        <x-dialog>
            <x-dialog.trigger>
                <x-tooltip.index>
                    <x-tooltip.trigger>
                        <x-button.index size="sm">
                            <x-icons name="pencil" class="w-4 h-4" />
                        </x-button.index>
                    </x-tooltip.trigger>
                    <x-tooltip.content>
                        {{ __('Edit') }}
                    </x-tooltip.content>
                </x-tooltip.index>
            </x-dialog.trigger>
            @component('admin_store.edit', ['user' => $user])
            @endcomponent
        </x-dialog>
    @endcan

    @if($user->id != 2)
        @can('Delete Store')
            <x-dialog>
                <x-dialog.trigger>
                    <x-tooltip.index>
                        <x-tooltip.trigger>
                            <x-button.index type="button" variant="destructive" size="sm">
                                <x-icons name="trash" class="w-4 h-4" />
                            </x-button.index>
                        </x-tooltip.trigger>
                        <x-tooltip.content>{{ __('Delete') }}</x-tooltip.content>
                    </x-tooltip.index>
                </x-dialog.trigger>
                <x-dialog.content>
                    <x-dialog.header>
                        <x-dialog.title>{{ __('Confirm Deletion') }}</x-dialog.title>
                    </x-dialog.header>
                    <div class="py-4">
                        {{ __('Are you sure you want to delete this store? This action cannot be undone.') }}
                    </div>
                    <x-dialog.footer>
                        <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
                        <form method="POST" action="{{ route('store-resource.destroy', $user->id) }}" id="delete-form-{{ $user->id }}">
                            @csrf
                            @method('DELETE')
                            <x-button.index type="submit" variant="destructive">{{ __('Yes, Delete') }}</x-button.index>
                        </form>
                    </x-dialog.footer>
                </x-dialog.content>
            </x-dialog>
        @endcan
    @endif
</div>
