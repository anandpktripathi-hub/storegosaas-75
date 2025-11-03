@extends('layouts-1.admin')

@php
    $pageTitle = __('Store Analytics');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Store Analytics'), 'active' => true]
    ];
@endphp

@section('content')
<div class="space-y-6">
    <!-- Visitor Analytics Card -->
    <x-card>
        <x-card.header>
            <x-card.title>{{ __('Visitor Analytics') }}</x-card.title>
        </x-card.header>
        <x-card.content>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $totalVisitors ?? '4,354' }}</h2>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('Total Visitors') }}</p>
                </div>
            </div>
            <div class="h-80 overflow-hidden">
                <div id="Analytics"></div>
            </div>
        </x-card.content>
    </x-card>

    <!-- Analytics Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Top URLs -->
        <div class="lg:col-span-4">
            <x-card class="h-full">
                <x-card.header>
                    <x-card.title>{{ __('Top URLs') }}</x-card.title>
                </x-card.header>
                <x-card.content>
                    <div class="h-80 overflow-y-auto" style="scrollbar-width: thin; scrollbar-color: #D1D5DB #F3F4F6;">
                        <style>
                            .h-80::-webkit-scrollbar {
                                width: 6px;
                            }
                            .h-80::-webkit-scrollbar-track {
                                background: #F3F4F6;
                                border-radius: 3px;
                            }
                            .h-80::-webkit-scrollbar-thumb {
                                background: #D1D5DB;
                                border-radius: 3px;
                            }
                            .h-80::-webkit-scrollbar-thumb:hover {
                                background: #9CA3AF;
                            }
                        </style>
                        <div class="border rounded-md overflow-auto shadow-sm">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="bg-muted/50">
                                        <th class="px-4 py-3 text-left font-medium">#</th>
                                        <th class="px-4 py-3 text-left font-medium">{{ __('URL') }}</th>
                                        <th class="px-4 py-3 text-left font-medium">{{ __('Views')}}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y">
                                    @forelse($visitor_url as $key => $url)
                                        <tr>
                                            <td class="px-4 py-3"> {{( ++ $key)}} </td>
                                            <td class="px-4 py-3">
                                                <a href="{{ $url->url }}" class="text-primary hover:text-primary/80 text-sm truncate block max-w-[200px]">
                                                    {{ $slug }}
                                                </a>
                                            </td>
                                            <td class="px-4 py-3">
                                                <x-badge variant="secondary">{{ $url->total }}</x-badge>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="p-4 text-center text-muted-foreground">
                                                {{ __('No records found') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </x-card.content>
            </x-card>
        </div>

        <!-- Platform Analytics -->
        <div class="lg:col-span-8">
            <x-card class="h-full">
                <x-card.header>
                    <x-card.title>{{ __('Platform Analytics') }}</x-card.title>
                </x-card.header>
                <x-card.content>
                    <div class="h-80 overflow-hidden">
                        <div id="user-chart"></div>
                    </div>
                </x-card.content>
            </x-card>
        </div>
    </div>

    <!-- Device & Browser Analytics -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Device Analytics -->
        <x-card>
            <x-card.header>
                <x-card.title>{{ __('Device Analytics') }}</x-card.title>
            </x-card.header>
            <x-card.content>
                <div class="h-80 flex items-center justify-center">
                    <div id="WebKit"></div>
                </div>
            </x-card.content>
        </x-card>

        <!-- Browser Analytics -->
        <x-card>
            <x-card.header>
                <x-card.title>{{ __('Browser Analytics') }}</x-card.title>
            </x-card.header>
            <x-card.content>
                <div class="h-80 flex items-center justify-center">
                    <div id="Safari"></div>
                </div>
            </x-card.content>
        </x-card>
    </div>
</div>
@endsection

@push('script-page')
<script>
    // Visitor Analytics Chart
    (function () {
        var options = {
            chart: {
                height: 320,
                type: 'area',
                toolbar: { show: false },
                background: 'transparent'
            },
            dataLabels: { enabled: false },
            stroke: { width: 3, curve: 'smooth' },
            series: [{
                name: "{{ __('Referral') }}",
                data: {!! json_encode($chartData['data']) !!}
            }, {
                name: "{{ __('Organic Search') }}",
                data: {!! json_encode($chartData['unique_data']) !!}
            }],
            xaxis: {
                categories: {!! json_encode($chartData['label']) !!},
                labels: { style: { colors: '#6B7280' } },
                axisBorder: { show: false },
                axisTicks: { show: false }
            },
            yaxis: {
                labels: { style: { colors: '#6B7280' } }
            },
            colors: ['#3B82F6', '#16a34a'],
            grid: {
                strokeDashArray: 4,
                borderColor: '#E5E7EB'
            },
            legend: {
                position: 'top',
                horizontalAlign: 'right'
            },
            fill: {
                type: 'gradient',
                gradient: {
                    shade: 'light',
                    type: 'vertical',
                    opacityFrom: 0.4,
                    opacityTo: 0.1
                }
            }
        };
        var chart = new ApexCharts(document.querySelector("#Analytics"), options);
        chart.render();
    })();

    // Platform Chart
    (function () {
        var options = {
            chart: {
                type: 'bar',
                height: 320,
                toolbar: { show: false },
                background: 'transparent'
            },
            dataLabels: { enabled: false },
            plotOptions: {
                bar: {
                    columnWidth: '60%',
                    borderRadius: 4
                }
            },
            series: [{
                name: "{{ __('Platform') }}",
                data: {!! json_encode($platformarray['data']) !!}
            }],
            colors: ['#3B82F6'],
            xaxis: {
                categories: {!! json_encode($platformarray['label']) !!},
                labels: { style: { colors: '#6B7280' } },
                axisBorder: { show: false },
                axisTicks: { show: false }
            },
            yaxis: {
                labels: { style: { colors: '#6B7280' } }
            },
            grid: {
                borderColor: '#E5E7EB',
                strokeDashArray: 4
            }
        };
        var chart = new ApexCharts(document.querySelector("#user-chart"), options);
        chart.render();
    })();

    // Device Chart
    var deviceOptions = {
        series: {!! json_encode($devicearray['data']) !!},
        chart: {
            width: 350,
            type: 'donut'
        },
        colors: ['#3B82F6', '#16a34a', '#F59E0B', '#EF4444', '#8B5CF6'],
        labels: {!! json_encode($devicearray['label']) !!},
        legend: {
            position: 'bottom'
        },
        responsive: [{
            breakpoint: 480,
            options: {
                chart: { width: 280 },
                legend: { position: 'bottom' }
            }
        }]
    };
    var deviceChart = new ApexCharts(document.querySelector("#WebKit"), deviceOptions);
    deviceChart.render();

    // Browser Chart
    var browserOptions = {
        series: {!! json_encode($browserarray['data']) !!},
        chart: {
            width: 350,
            type: 'donut'
        },
        colors: ['#3B82F6', '#16a34a', '#F59E0B', '#EF4444', '#8B5CF6'],
        labels: {!! json_encode($browserarray['label']) !!},
        legend: {
            position: 'bottom'
        },
        responsive: [{
            breakpoint: 480,
            options: {
                chart: { width: 280 },
                legend: { position: 'bottom' }
            }
        }]
    };
    var browserChart = new ApexCharts(document.querySelector("#Safari"), browserOptions);
    browserChart.render();
</script>
@endpush
