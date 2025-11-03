@extends('layouts-1.admin')

@php
    $pageTitle = __('Orders');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Orders'), 'active' => true]
    ];
@endphp

@section('page-buttons')
    <x-tooltip.index>
        <x-tooltip.trigger>
            <a href="{{ route('order.export') }}">
                <x-button.index class="flex-1">
                    <x-icons name="export" class="" width="14" height="14" />
                </x-button.index>
            </a>
        </x-tooltip.trigger>
        <x-tooltip.content>
            {{ __('Export') }}
        </x-tooltip.content>
    </x-tooltip.index>
@endsection

@section('content')
    @if ($plan->storage_limit <= $user->storage_limit && $plan->storage_limit != -1)
        <small class="text-red-500 d-block mb-3">{{ __('Your plan storage limit is over , so you can not see customer uploaded payment receipt.') }}</small>
    @endif

    <x-table :data="$orders" :columns="$columns" :pagination="$orders" />
@endsection
