@extends('layouts-1.admin')

@php
    $pageTitle = __('Product Tax');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Product Tax'), 'active' => true]
    ];
@endphp

@section('page-buttons')
    @can('Create Product Tax')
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
            @component('producttax.create')
            @endcomponent
        </x-dialog>
    @endcan
@endsection

@section('content')
    <x-table :data="$product_taxs" :columns="$columns" :pagination="$product_taxs" />
@endsection
