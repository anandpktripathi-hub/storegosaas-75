@extends('layouts-1.admin')

@php
    $pageTitle = __('Custom Domain Requests');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Custom Domain Requests'), 'active' => true]
    ];

@endphp

@section('content')

<x-table :data="$custom_domain_requests" :columns="$columns" :pagination="$custom_domain_requests" />

@endsection