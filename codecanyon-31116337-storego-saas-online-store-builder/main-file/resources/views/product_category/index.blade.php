@extends('layouts-1.admin')

@php
    $pageTitle = __('Product Category');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Product Category'), 'active' => true]
    ];
@endphp

@section('page-buttons')
    @can('Create Product category')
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
            @component('product_category.create', ['product_category_image' => $product_category_image, 'plan' => $plan, 'templateName' => $templateName, 'currantLang' => $currantLang])
            @endcomponent
        </x-dialog>
    @endcan
@endsection

@section('content')
    <x-table :data="$product_categorys" :columns="$columns" :pagination="$product_categorys" />
@endsection
