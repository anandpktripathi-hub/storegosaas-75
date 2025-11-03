@extends('layouts-1.admin')

@php
    $pageTitle = __('Customers');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Customers'), 'active' => true]
    ];

@endphp

@section('page-buttons')
    <x-tooltip.index>
        <x-tooltip.trigger>
            <a href="{{ route('customer.export') }}">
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
    <x-table :data="$customers" :columns="$columns" :pagination="$customers" />
@endsection
