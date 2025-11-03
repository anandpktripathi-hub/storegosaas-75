@extends('layouts-1.admin')

@php
    $pageTitle = __('Users');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => '/', 'active' => false],
        ['title' => __('Users'), 'active' => true]
    ];

    $profile = \App\Models\Utility::get_file('uploads/profile/');
@endphp

@section('page-buttons')
    @can('Create User')
        <x-dialog>
            <x-dialog.trigger>
                <x-tooltip.index>
                    <x-tooltip.trigger>
                        <x-button.index class="flex-1">
                            <x-icons name="plus" class="" width="14" height="14" />
                        </x-button.index>
                    </x-tooltip.trigger>
                    <x-tooltip.content>
                        {{ __('Create') }}
                    </x-tooltip.content>
                </x-tooltip.index>
            </x-dialog.trigger>
            @component('users.create', ['roles' => $roles])
            @endcomponent
        </x-dialog>
    @endcan
    {{-- <x-input.input type="text" id="user-search" class="form-control btn-badge user-search" placeholder="{{ __('Search Users') }}" style="width: 200px;" /> --}}
@endsection

@section('content')
<main class="flex-1">
    <div class="flex flex-col gap-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 xl:grid-cols-3 gap-3" id="user-list">
            @forelse($users as $user)
                <x-card class="p-0 overflow-hidden hover:shadow-md transition-shadow user-card">
                    <div class="p-3">
                        <div class="flex items-center justify-between user-details">
                            <div class="flex items-center gap-2.5">
                                <x-avatar class="size-9">
                                    @if($user->avatar)
                                        <x-avatar.image src="{{ $profile .'/'. $user->avatar }}" alt="{{ $user->name }}" />
                                    @else
                                        <x-avatar.fallback>{{ substr($user->name, 0, 2) }}</x-avatar.fallback>
                                    @endif
                                </x-avatar>
                                <div>
                                    <h3 class="font-medium text-sm line-clamp-1">{{ $user->name }}</h3>
                                    <p class="text-xs text-muted-foreground line-clamp-1">{{ $user->email }}</p>
                                </div>
                            </div>
                            <span class="inline-flex items-center rounded-full bg-primary/10 px-2 py-0.5 text-xs font-medium ring-1 ring-inset ring-primary/20">
                                {{ ucfirst($user->type) }}
                            </span>
                        </div>
                    </div>
                    @if (Gate::check('Edit User') || Gate::check('Delete User'))
                        <div class="border-t bg-muted/20 py-1.5 px-3 flex justify-between items-center">
                            <div class="text-xs text-muted-foreground flex items-center gap-1">
                                {{-- <x-icons name="reload" class="h-3.5 w-3.5" />
                                <span>{{ \Carbon\Carbon::parse($user->last_login)->diffForHumans() }}</span> --}}
                            </div>
                            @if($user->is_active == 1)
                                <div class="flex gap-1">
                                    @can('Edit User')
                                        <x-dialog>
                                            <x-dialog.trigger>
                                                <x-tooltip.index>
                                                    <x-tooltip.trigger>
                                                        <x-button.index type="button" variant="outline" size="sm"> {{-- class="inline-flex h-7 w-7 items-center justify-center rounded-md border border-input bg-background p-0 text-sm font-medium shadow-sm transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50" --}}
                                                            <x-icons name="pencil" class="w-3.5 h-3.5" />
                                                        </x-button.index>
                                                    </x-tooltip.trigger>
                                                    <x-tooltip.content>
                                                        {{ __('Edit') }}
                                                    </x-tooltip.content>
                                                </x-tooltip.index>
                                            </x-dialog.trigger>
                                            @component('users.edit', ['user' => $user, 'roles' => $roles])
                                            @endcomponent
                                        </x-dialog>
                                    @endcan
                                    
                                    @can('Reset Password')
                                        <x-dialog>
                                            <x-dialog.trigger>
                                                <x-tooltip.index>
                                                    <x-tooltip.trigger>
                                                        <x-button.index type="button" variant="outline" size="sm"> {{-- class="inline-flex h-7 w-7 items-center justify-center rounded-md border border-input bg-background p-0 text-sm font-medium shadow-sm transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50" --}}
                                                            <x-icons name="key" class="w-3.5 h-3.5" />
                                                        </x-button.index>
                                                    </x-tooltip.trigger>
                                                    <x-tooltip.content>
                                                        {{ __('Reset Password') }}
                                                    </x-tooltip.content>
                                                </x-tooltip.index>
                                            </x-dialog.trigger>
                                            @component('users.reset', ['user' => $user])
                                            @endcomponent
                                        </x-dialog>
                                    @endcan

                                    @if ($user->is_enable_login == 1)
                                        <x-tooltip>
                                            <x-tooltip.trigger>
                                                <a href="{{ route('owner.users.login', \Crypt::encrypt($user->id)) }}">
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
                                                        <x-button.index type="button" variant="outline" size="sm" class="login_enable"> {{-- class="inline-flex h-7 w-7 items-center justify-center rounded-md border border-input bg-background p-0 text-sm font-medium shadow-sm transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50" --}}
                                                            <x-icons name="road-sign" class="w-3.5 h-3.5" />
                                                        </x-button.index>
                                                    </x-tooltip.trigger>
                                                    <x-tooltip.content>
                                                        {{ __('Login Enable') }}
                                                    </x-tooltip.content>
                                                </x-tooltip.index>
                                            </x-dialog.trigger>
                                            @component('users.reset', ['user' => $user])
                                            @endcomponent
                                        </x-dialog>
                                    @else
                                        <x-tooltip>
                                            <x-tooltip.trigger>
                                                <a href="{{ route('owner.users.login', \Crypt::encrypt($user->id)) }}">
                                                <x-button.index type="button" variant="outline" size="sm"> 
                                                    <x-icons name="road-sign" class="w-3.5 h-3.5" />
                                                </x-button.index>
                                                </a>
                                            </x-tooltip.trigger>
                                            <x-tooltip.content>
                                                {{ __('Login Enable') }}
                                            </x-tooltip.content>
                                        </x-tooltip>
                                    @endif
                                    
                                    @can('Delete User')
                                        <x-dialog>
                                            <x-dialog.trigger>
                                                <x-tooltip.index>
                                                    <x-tooltip.trigger>
                                                        <x-button.index variant="outline" size="sm" class="text-destructive hover:text-destructive">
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
                                                    {{ __('Are you sure you want to delete this user? This action cannot be undone.') }}
                                                </div>
                                                <x-dialog.footer>
                                                    <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
                                                    <form method="POST" action="{{ route('users.destroy', $user->id) }}" id="delete-form-{{ $user->id }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <x-button.index type="submit" variant="destructive">{{ __('Yes, Delete') }}</x-button.index>
                                                    </form>
                                                </x-dialog.footer>
                                            </x-dialog.content>
                                        </x-dialog>
                                    @endcan
                                </div>
                            @else
                                <div class="flex gap-1">
                                    <x-tooltip>
                                        <x-tooltip.trigger>
                                            <x-button.index type="button" variant="outline" size="sm"> {{-- class="inline-flex h-7 w-7 items-center justify-center rounded-md border border-input bg-background p-0 text-sm font-medium shadow-sm transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50" --}}
                                                <x-icons name="lock" class="w-3.5 h-3.5" />
                                            </x-button.index>
                                        </x-tooltip.trigger>
                                        <x-tooltip.content>
                                            {{ __('Lock') }}
                                        </x-tooltip.content>
                                    </x-tooltip>
                                </div>
                            @endif
                        </div>
                    @endif
                </x-card>
            @empty
                <div class="col-span-full">
                    @can('Create User')
                        <x-dialog>
                            <x-dialog.trigger>
                                <div class="flex flex-col items-center justify-center rounded-lg border border-dashed p-8">
                                    <div class="rounded-full bg-primary/10 p-3 text-primary">
                                        <x-icons name="user-plus" class="h-6 w-6" />
                                    </div>
                                    <h3 class="mt-4 text-lg font-semibold">{{ __('No users found') }}</h3>
                                    <p class="mt-2 text-sm text-muted-foreground">{{ __('Get started by creating a new user.') }}</p>
                                    <x-tooltip.index>
                                        <x-tooltip.trigger>
                                            <x-button.index type="button" variant="outline" size="sm" class="mt-4 gap-2"> {{-- class="inline-flex h-7 w-7 items-center justify-center rounded-md border border-input bg-background p-0 text-sm font-medium shadow-sm transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50" --}}
                                                <x-icons name="user-plus" class="h-4 w-4" />
                                                {{ __('Create New User') }}
                                            </x-button.index>
                                        </x-tooltip.trigger>
                                        <x-tooltip.content>
                                            {{ __('Create') }}
                                        </x-tooltip.content>
                                    </x-tooltip.index>
                                </div>
                            </x-dialog.trigger>
                            @component('users.create', ['roles' => $roles])
                            @endcomponent
                        </x-dialog>
                    @endcan
                </div>
            @endforelse
        </div>
        
        <!-- Pagination -->
        {!! $users->links('users.global-pagination') !!}
    </div>
</main>
@endsection

@push('script-page')
    {{-- Password  --}}
    <script>
        $(document).on('click', '#password_switch', function () {
            setTimeout(function () {
                const isEnabled = $('input[name="password_switch"]').val() === 'on';

                if (isEnabled) {
                    $('.ps_div').removeClass('hidden');
                    $('#password').attr("required", true);
                } else {
                    $('.ps_div').addClass('hidden');
                    $('#password').removeAttr("required");
                }
            }, 10);
        });
        $(document).on('click', '.login_enable', function() {
            setTimeout(function() {
                $('.login_field').append($('<input>', {
                    type: 'hidden',
                    val: 'true',
                    name: 'login_enable'
                }));
            }, 2000);
        });
        $(document).on('keyup', '#user-search', function() {
            var searchValue = $(this).val().toLowerCase();
            
            $('#user-list .user-card').filter(function() {
                $(this).toggle($(this).find('.user-details h3').text().toLowerCase().indexOf(searchValue) > -1 || 
                            $(this).find('.user-details p').text().toLowerCase().indexOf(searchValue) > -1 || 
                            $(this).find('.user-details span').text().toLowerCase().indexOf(searchValue) > -1);
            });
        });
    </script>
@endpush
