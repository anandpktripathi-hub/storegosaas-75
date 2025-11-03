@extends('layouts-1.admin')

@php
    $pageTitle = __('Products');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Products'), 'active' => true]
    ];
@endphp

@section('page-buttons')
    <x-tooltip.index>
        <x-tooltip.trigger>
            <a href="{{ route('product.export') }}">
                <x-button.index class="flex-1">
                    <x-icons name="export" class="" width="14" height="14" />
                </x-button.index>
            </a>
        </x-tooltip.trigger>
        <x-tooltip.content>
            {{ __('Export') }}
        </x-tooltip.content>
    </x-tooltip.index>

    @can('Create Products')
        <x-dialog>
            <x-dialog.trigger>
                <x-tooltip.index>
                    <x-tooltip.trigger>
                        <x-button.index class="flex-1">
                            <x-icons name="import" class="" width="14" height="14" />
                        </x-button.index>
                    </x-tooltip.trigger>
                    <x-tooltip.content>
                        {{ __('Import') }}
                    </x-tooltip.content>
                </x-tooltip.index>
            </x-dialog.trigger>
            @component('product.import', [])
            @endcomponent
        </x-dialog>
    @endcan

    <x-tooltip.index>
        <x-tooltip.trigger>
            <a href="{{ route('product.grid') }}">
                <x-button.index class="flex-1">
                    <x-icons name="grid-view" class="" width="14" height="14" />
                </x-button.index>
            </a>
        </x-tooltip.trigger>
        <x-tooltip.content>
            {{ __('Grid View') }}
        </x-tooltip.content>
    </x-tooltip.index>
    
    @can('Create Products')
        <x-tooltip.index>
            <x-tooltip.trigger>
                <a href="{{ route('product.create') }}">
                    <x-button.index class="flex-1">
                        <x-icons name="plus" class="" width="14" height="14" />
                    </x-button.index>
                </a>
            </x-tooltip.trigger>
            <x-tooltip.content>
                {{ __('Create') }}
            </x-tooltip.content>
        </x-tooltip.index>
    @endcan
@endsection

@section('content')
    <x-table :data="$products" :columns="$columns" :pagination="$products" />
@endsection

