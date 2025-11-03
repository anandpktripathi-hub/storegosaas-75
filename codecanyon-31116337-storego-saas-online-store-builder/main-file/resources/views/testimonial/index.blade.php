@extends('layouts-1.admin')

@php
    $pageTitle = __('Testimonials');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Testimonials'), 'active' => true]
    ];
@endphp

@section('page-buttons')
    @can('Create Testimonial')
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
            @component('testimonial.create', ['testimonial_image' => $testimonial_image])
            @endcomponent
        </x-dialog>
    @endcan
@endsection

@section('content')
    <x-table :data="$testimonials" :columns="$columns" :pagination="$testimonials" />
@endsection

@push('script-page')
    
@endpush
