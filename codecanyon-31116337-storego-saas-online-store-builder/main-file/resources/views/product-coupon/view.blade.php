@extends('layouts-1.admin')

@php
    $pageTitle = __('Coupon Detail') .' ('. $productCoupon->code .')';
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Product Coupons'), 'url' => 'product-coupon', 'active' => false],
        ['title' => __('Coupon Detail') .' ('. $productCoupon->code .')', 'active' => true]
    ];
@endphp

@section('content')
    <x-table :data="$productCoupons" :columns="$columns" :pagination="$productCoupons" />
@endsection