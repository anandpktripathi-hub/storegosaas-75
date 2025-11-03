@extends('layouts-1.admin')

@php
    $pageTitle = __('Custom Page');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Custom Page'), 'active' => true]
    ];
@endphp

@section('page-buttons')
    @can('Create Custom Page')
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
            @component('pageoption.create', ['plan' => $plan, 'templateName' => $templateName, 'currantLang' => $currantLang])
            @endcomponent
        </x-dialog>
    @endcan
@endsection

@section('content')
    <x-table :data="$pageoptions" :columns="$columns" :pagination="$pageoptions" />
@endsection

