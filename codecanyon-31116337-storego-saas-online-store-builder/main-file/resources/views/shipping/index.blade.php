@extends('layouts-1.admin')

@php
    $pageTitle = __('Shipping');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Shipping'), 'active' => true]
    ];
@endphp

@section('page-buttons')
    <x-tooltip.index>
        <x-tooltip.trigger>
            <a href="{{ route('shipping.export') }}">
                <x-button.index class="flex-1">
                    <x-icons name="export" class="" width="14" height="14" />
                </x-button.index>
            </a>
        </x-tooltip.trigger>
        <x-tooltip.content>
            {{ __('Export') }}
        </x-tooltip.content>
    </x-tooltip.index>

    @can('Create Shipping')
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
            @component('shipping.import', [])
            @endcomponent
        </x-dialog>
    @endcan
@endsection

@section('content')
    <div>
        <x-tabs defaultValue="location" class="">
            <x-tabs.list>
                <x-tabs.trigger class="px-4 py-4 " value="location">
                    <x-icons name="location" class="" width="14" height="14" />
                    {{ __('Location') }}
                </x-tabs.trigger>
                <x-tabs.trigger class="px-4 py-4 " value="shipping">
                    <x-icons name="shipping" class="" width="14" height="14" />
                    {{ __('Shipping') }}
                </x-tabs.trigger>
            </x-tabs.list>
            <x-tabs.content value="location">
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <h4 class="text-xl font-medium">{{ __('Location') }}</h4>
                        @can('Create Location')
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
                                @component('location.create', [])
                                @endcomponent
                            </x-dialog>
                        @endcan
                    </div>
                    {{-- <x-table :data="$locations ?? []" :columns="$columns2 ?? []" :pagination="$locations ?? []" /> --}}
                    <div class="bg-card border rounded-lg p-6 shadow-sm">
                        {{-- <h2 class="text-2xl font-semibold mb-6">{{ __('Payout Request') }}</h2> --}}
                        <div class="border rounded-md overflow-auto shadow-sm">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="bg-muted/50">
                                        <th class="px-4 py-3 text-left font-medium">#</th>
                                        <th class="px-4 py-3 text-left font-medium">{{ __('Name') }}</th>
                                        <th class="px-4 py-3 text-left font-medium">{{ __('Created At')}}</th>
                                        <th class="px-4 py-3 text-left font-medium">{{ __('Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y">
                                    @forelse($locations as $key => $location)
                                        <tr>
                                            <td class="px-4 py-3"> {{( ++ $key)}} </td>
                                            <td class="px-4 py-3">{{ $location->name }}</td>
                                            <td class="px-4 py-3">{{ \App\Models\Utility::dateFormat($location->created_at) }}</td>
                                            <td class="px-4 py-3">
                                                <div class="flex justify-start gap-2">
                                                    @include('location.action')
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="p-4 text-center text-muted-foreground">
                                                {{ __('No records found') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </x-tabs.content>
            <x-tabs.content value="shipping">
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <h4 class="text-xl font-medium">{{ __('Shipping') }}</h4>
                        @can('Create Shipping')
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
                                @component('shipping.create', ['locations' => $locations, 'plan' => $plan, 'templateName' => $templateName, 'currantLang' => $currantLang])
                                @endcomponent
                            </x-dialog>
                        @endcan
                    </div>
                    <x-table :data="$shippings ?? []" :columns="$columns ?? []" :pagination="$shippings ?? []" />
                </div>
            </x-tabs.content>
        </x-tabs>
    </div>
@endsection



{{-- @extends('layouts.admin')
@section('page-title')
    {{ __('Shipping') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Home') }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ __('Shipping') }}</li>
@endsection
@section('action-btn')
<div class="action-btn-wrapper d-flex">
    <a class="btn btn-sm btn-icon  bg-primary text-white me-1" href="{{ route('shipping.export') }}" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Export') }}" data-title="{{ __('Export') }}">
        <i  data-feather="download"></i>
    </a>
    @can('Create Shipping')
        <a href="#!" class="btn btn-sm btn-icon text-white  bg-primary" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Import') }}" data-ajax-popup="true" data-size="lg" data-title="{{ __('Import Shipping CSV File') }}" data-url="{{ route('shipping.file.import') }}">
            <i  data-feather="upload"></i>
        </a>
    @endcan
</div>
@endsection
@section('content')
    <!-- [ sample-page ] start -->
    <div class="col-sm-4 col-md-4 col-xxl-3">
        <div class="p-2 card mt-3">
            <ul class="nav nav-pills nav-fill" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="pills-user-tab-1" data-bs-toggle="pill"
                        data-bs-target="#pills-user-1" type="button"> <i
                            class="fas fa-location-arrow mx-2"></i>{{ __('Location') }}</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-user-tab-2" data-bs-toggle="pill"
                        data-bs-target="#pills-user-2" type="button"> <i class="fas fa-shipping-fast mx-2"></i>
                        {{ __('Shipping') }}</button>
                </li>
            </ul>
        </div>
    </div>
    <div class="col-sm-12 col-md-12 col-xxl-12">
        <div class="card">
            <div class="card-body location-table-wrp pb-0">
                <div class="tab-content" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="pills-user-1" role="tabpanel"
                        aria-labelledby="pills-user-tab-1">
                        <div class="d-flex justify-content-between action-btn-wrapper">
                            <h3 class="mb-0">{{ __('Location') }}</h3>
                            @can('Create Location')
                                <a class="btn btn-sm btn-icon  btn-primary text-white" data-url="{{ route('location.create') }}" data-title="{{ __('Create New Location') }}" data-ajax-popup="true" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Create New Location') }}">
                                    <i  data-feather="plus"></i>
                                </a>
                            @endcan
                        </div>
                        <div class="row mt-3">
                                <div class="card-body pb-0 table-border-style">
                                <div class="table-responsive">
                                    <table class="table mb-0 dataTable ">
                                        <thead>
                                            <tr>
                                                <th>{{ __('Name') }}</th>
                                                <th>{{ __('Created At') }}</th>
                                                <th width="250px" class="text-right">{{ __('Action') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($locations as $location)
                                                <tr data-name="{{ $location->name }}">
                                                    <td>{{ $location->name }}</td>
                                                    <td>{{ \App\Models\Utility::dateFormat($location->created_at) }}</td>
                                                    <td>
                                                        <div class="d-flex action-btn-wrapper">
                                                            @can('Edit Location')
                                                                <a href="#!" class="btn btn-sm btn-icon  bg-info text-white me-2" data-title="{{ __('Edit Location') }}" data-url="{{ route('location.edit', $location->id) }}" data-ajax-popup="true" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Edit') }}">
                                                                    <i  class=" ti ti-pencil f-20"></i>
                                                                </a>
                                                            @endcan
                                                            @can('Delete Location')
                                                                <a class="bs-pass-para btn btn-sm btn-icon bg-danger text-white" href="#"
                                                                    data-title="{{ __('Delete Lead') }}"
                                                                    data-confirm="{{ __('Are You Sure?') }}"
                                                                    data-text="{{ __('This action can not be undone. Do you want to continue?') }}"
                                                                    data-confirm-yes="delete-form-{{ $location->id }}"
                                                                    data-bs-toggle="tooltip" data-bs-placement="top"
                                                                    title="{{ __('Delete') }}">
                                                                    <i class="ti ti-trash f-20"></i>
                                                                </a>
                                                                {!! Form::open(['method' => 'DELETE', 'route' => ['location.destroy', $location->id], 'id' => 'delete-form-' . $location->id]) !!}
                                                                {!! Form::close() !!}
                                                            @endcan
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-user-2" role="tabpanel" aria-labelledby="pills-user-tab-2">
                        <div class="d-flex justify-content-between action-btn-wrapper">
                            <h3 class="mb-0"> {{ __('Shipping') }}</h3>
                            @can('Create Shipping')
                                <a class="btn btn-sm btn-icon  btn-primary text-white" data-url="{{ route('shipping.create') }}" data-title="{{ __('Create New Shipping') }}" data-ajax-popup="true" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Create New Shipping') }}">
                                    <i  data-feather="plus"></i>
                                </a>
                            @endcan
                        </div>

                        <div class="row mt-3">
                                <div class="card-body pb-0 table-border-style">
                                <div class="table-responsive">
                                    <table class="table mb-0 dataTable1 ">
                                        <thead>
                                            <tr>
                                                <th>{{ __('Name') }}</th>
                                                <th>{{ __('Price') }}</th>
                                                <th>{{ __('Location') }}</th>
                                                <th>{{ __('Created At') }}</th>
                                                <th class="text-right">{{ __('Action') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($shippings as $shipping)
                                                <tr data-name="{{ $shipping->name }}">
                                                    <td>{{ $shipping->name }}</td>
                                                    <td>{{ \App\Models\Utility::priceFormat($shipping->price) }}</td>
                                                    <td>{{ !empty($shipping->locationName()) ? $shipping->locationName() : '-' }}
                                                    </td>
                                                    <td>{{ \App\Models\Utility::dateFormat($shipping->created_at) }}</td>
                                                    <td class="Action">
                                                        <div class="d-flex action-btn-wrapper">
                                                            @can('Edit Shipping')
                                                                <a href="#!" class="btn btn-sm btn-icon  bg-info text-white me-2" data-title="{{ __('Edit Shipping') }}" data-url="{{ route('shipping.edit', $shipping->id) }}" data-ajax-popup="true" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Edit') }}">
                                                                    <i  class=" ti ti-pencil f-20"></i>
                                                                </a>
                                                            @endcan
                                                            @can('Delete Shipping')
                                                                <a class="bs-pass-para btn btn-sm btn-icon bg-danger text-white" href="#"
                                                                    data-title="{{ __('Delete Lead') }}"
                                                                    data-confirm="{{ __('Are You Sure?') }}"
                                                                    data-text="{{ __('This action can not be undone. Do you want to continue?') }}"
                                                                    data-confirm-yes="delete-form-{{ $shipping->id }}"
                                                                    data-bs-toggle="tooltip" data-bs-placement="top"
                                                                    title="{{ __('Delete') }}">
                                                                    <i class="ti ti-trash f-20"></i>
                                                                </a>
                                                                {!! Form::open(['method' => 'DELETE', 'route' => ['shipping.destroy', $shipping->id], 'id' => 'delete-form-' . $shipping->id]) !!}
                                                                {!! Form::close() !!}
                                                            @endcan
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- [ Main Content ] end -->
@endsection --}}
