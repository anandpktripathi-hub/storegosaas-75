@extends('layouts-1.admin')

@php
    $pageTitle = __('Custom Domain');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Stores'), 'url' => 'store-resource', 'active' => false],
        ['title' => __('Custom Domain'), 'active' => true]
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
            <a href="{{ route('store-resource.index') }}">
                <x-button.index class="flex-1">
                    <x-icons name="list-view" class="" width="14" height="14" />
                </x-button.index>
            </a>
        </x-tooltip.trigger>
        <x-tooltip.content>
            {{ __('List View') }}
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
    <small class="text-red-500 d-block mb-3">{{ __('If you\'re using cPanel or Plesk then you need to manually add below custom domain in your server with the same root directory as the script\'s installation. and user need to point their custom domain A record with your server IP '.$serverIp.'') }}</small>
    <x-table :data="$stores" :columns="$columns" :pagination="$stores" />
@endsection

@push('script-page')
{{-- Password  --}}
<script>
    $(document).on('change', '#password_switch', function() {
        if ($(this).is(':checked')) {
            $('.ps_div').removeClass('d-none');
            $('#password').attr("required", true);

        } else {
            $('.ps_div').addClass('d-none');
            $('#password').val(null);
            $('#password').removeAttr("required");
        }
    });
</script>
@endpush
