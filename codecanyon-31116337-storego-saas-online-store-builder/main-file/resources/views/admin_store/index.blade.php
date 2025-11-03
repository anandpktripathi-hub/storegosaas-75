@extends('layouts-1.admin')

@php
    $pageTitle = __('Stores');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => '/', 'active' => false],
        ['title' => __('Stores'), 'active' => true]
    ];
@endphp

@section('page-buttons')
    <x-tooltip.index>
        <x-tooltip.trigger>
            <a href="{{ route('store.subDomain') }}">
                <x-button.index class="flex-1" size="sm">
                    {{ __('Sub Domain') }}
                </x-button.index>
            </a>
        </x-tooltip.trigger>
        <x-tooltip.content>
            {{ __('Sub Domain') }}
        </x-tooltip.content>
    </x-tooltip.index>

    <x-tooltip.index>
        <x-tooltip.trigger>
            <a href="{{ route('store.customDomain') }}">
                <x-button.index class="flex-1" size="sm">
                    {{ __('Custom Domain') }}
                </x-button.index>
            </a>
        </x-tooltip.trigger>
        <x-tooltip.content>
            {{ __('Custom Domain') }}
        </x-tooltip.content>
    </x-tooltip.index>
    
    @can('Create Store')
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
            @component('admin_store.create', ['settings' => $settings, 'templateName' => $templateName, 'currantLang' => $currantLang])
            @endcomponent
        </x-dialog>
    @endcan
@endsection

@section('content')
    <x-table :data="$users" :columns="$columns" :pagination="$users" />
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
    
    function myStoreFunction(id) {
        var copyText = document.getElementById(id);
        copyText.select();
        copyText.setSelectionRange(0, 99999)
        document.execCommand("copy");
        show_toastr('Success', '{{ __('Link copied') }}', 'success')
    }

    $(document).on('click', '.login_enable', function() {
        setTimeout(function() {
            $('.login_field').append($('<input>', {
                type: 'hidden',
                val: 'true',
                name: 'login_enable'
            }));
        }, 2000);
    });

    $(document).on("click", ".is_store_enabled", function() {
        var $container = $(this).closest('.store_display_switch');
        var id = $(this).attr('data-id');
        var name = $(this).attr('data-name');
        var owner_id = $(this).attr('data-owner');
        var is_store_enabled = $container.find('input[name="store_display"]').val() === 'on' ? 1 : 0;
        
        $.ajax({
            url: '{{ route('user.unable') }}',
            type: 'POST',
            data: {
                "is_store_enabled": is_store_enabled,
                "id": id,
                "name": name,
                "owner_id": owner_id,
                "_token": "{{ csrf_token() }}",
            },
            success: function(data) {
                if(data.success)
                {
                    if (name == 'store')
                    {
                        var container = document.getElementById('user_section_'+id);
                        var checkboxes = container.querySelectorAll('input[type="checkbox"]');
                        checkboxes.forEach(function(checkbox) {
                            if(is_store_enabled == 0){
                                checkbox.disabled = true;
                                checkbox.checked = false;
                            }else{
                                checkbox.disabled = false;
                            }
                        });

                    }
                    $('.active_store').text(data.store_data.active_store);
                    $('.disable_store').text(data.store_data.disable_store);
                    $('.total_store').text(data.store_data.total_store);
                    $.each(data.users_data, function(storeName, userData)
                    {
                        var $storeElements = $('.store[data-store-id="' + userData.store_id + '"]');
                        // Update total_users, active_users, and disable_users for each store
                        $storeElements.find('.total_users').text(userData.total_users);
                        $storeElements.find('.active_users').text(userData.active_users);
                        $storeElements.find('.disable_users').text(userData.disable_users);
                    });

                    show_toastr('success', data.success, 'success');
                }else{
                    show_toastr('error', data.error, 'error');

                }

            }
        });
    });
</script>
@endpush
