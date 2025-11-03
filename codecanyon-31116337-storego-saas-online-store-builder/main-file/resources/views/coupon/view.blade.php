@extends('layouts-1.admin')

@php
    $pageTitle = __('Coupon Detail') .' ('. $coupon->code .')';
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Coupons'), 'url' => 'coupons', 'active' => false],
        ['title' => __('Coupon Detail') .' ('. $coupon->code .')', 'active' => true]
    ];
@endphp

@section('content')

    <x-table :data="$userCoupons" :columns="$columns" :pagination="$userCoupons" />

@endsection

