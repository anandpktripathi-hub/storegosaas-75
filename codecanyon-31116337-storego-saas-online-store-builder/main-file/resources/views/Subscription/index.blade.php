@extends('layouts-1.admin')

@php
    $pageTitle = __('Subscriber');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Subscriber'), 'active' => true]
    ];
@endphp

@section('page-buttons')
    @can('Create Subscriber')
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
            @component('Subscription.create')
            @endcomponent
        </x-dialog>
    @endcan
@endsection

@section('content')
    <x-table :data="$subs" :columns="$columns" :pagination="$subs" />
@endsection

@push('script-page')
@endpush
