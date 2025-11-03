@extends('layouts-1.admin')

@php
    $pageTitle = __('Plan Requests');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Plan Requests'), 'active' => true]
    ];
@endphp

@section('content')

<x-table :data="$plan_requests" :columns="$columns" :pagination="$plan_requests" />

@endsection
