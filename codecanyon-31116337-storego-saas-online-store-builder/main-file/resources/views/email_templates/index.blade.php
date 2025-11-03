@extends('layouts-1.admin')

@php
    $pageTitle = __('Email Templates');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Email Templates'), 'active' => true]
    ];
@endphp

@section('content')
    <x-table :data="$EmailTemplates" :columns="$columns" :pagination="$EmailTemplates" />
@endsection
