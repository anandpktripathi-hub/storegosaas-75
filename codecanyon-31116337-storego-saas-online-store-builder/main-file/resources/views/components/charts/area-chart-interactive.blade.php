@props([
    'data' => [],
    'timeRange' => '90d',
    'title' => 'Area Chart - Interactive',
    'description' => 'Showing total visitors for the last 3 months',
    'className' => '',
])

<div {{ $attributes->merge(['class' => 'w-full h-full ' . $className]) }}>
    <div class="card pt-0">
        <div class="flex items-center gap-2 space-y-0 border-b py-5 sm:flex-row px-6">
            <div class="grid flex-1 gap-1">
                <h3 class="text-lg font-medium">{{ $title }}</h3>
                <p class="text-sm text-muted-foreground">{{ $description }}</p>
            </div>
            <div x-data="{ timeRange: @js($timeRange) }">
                <x-select>
                    <x-slot name="trigger">
                        <button
                            class="hidden w-[160px] rounded-lg sm:ml-auto sm:flex"
                            aria-label="Select a value"
                        >
                            <span x-text="timeRange === '90d' ? 'Last 3 months' : (timeRange === '30d' ? 'Last 30 days' : 'Last 7 days')"></span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-2 h-4 w-4 shrink-0 opacity-50"><path d="m6 9 6 6 6-6"/></svg>
                        </button>
                    </x-slot>
                    <x-select.option value="90d" x-on:click="timeRange = '90d'" class="rounded-lg">
                        Last 3 months
                    </x-select.option>
                    <x-select.option value="30d" x-on:click="timeRange = '30d'" class="rounded-lg">
                        Last 30 days
                    </x-select.option>
                    <x-select.option value="7d" x-on:click="timeRange = '7d'" class="rounded-lg">
                        Last 7 days
                    </x-select.option>
                </x-select>
            </div>
        </div>
        <div class="px-2 pt-4 sm:px-6 sm:pt-6">
            <div 
                x-data="{
                    chartData: @js($data),
                    timeRange: @js($timeRange),
                    chart: null,
                    
                    init() {
                        this.initChart();
                        
                        this.$watch('timeRange', () => {
                            this.updateChart();
                        });
                    },
                    
                    initChart() {
                        const ctx = this.$refs.chart.getContext('2d');
                        
                        // Filter data based on timeRange
                        const filteredData = this.filterDataByTimeRange();
                        
                        // Extract dates for x-axis
                        const labels = filteredData.map(item => item.date);
                        
                        // Create gradient for desktop
                        const desktopGradient = ctx.createLinearGradient(0, 0, 0, 300);
                        desktopGradient.addColorStop(0.05, 'rgba(59, 130, 246, 0.8)');
                        desktopGradient.addColorStop(0.95, 'rgba(59, 130, 246, 0.1)');
                        
                        // Create gradient for mobile
                        const mobileGradient = ctx.createLinearGradient(0, 0, 0, 300);
                        mobileGradient.addColorStop(0.05, 'rgba(16, 185, 129, 0.8)');
                        mobileGradient.addColorStop(0.95, 'rgba(16, 185, 129, 0.1)');
                        
                        this.chart = new Chart(ctx, {
                            type: 'line',
                            data: {
                                labels: labels,
                                datasets: [
                                    {
                                        label: 'Mobile',
                                        data: filteredData.map(item => item.mobile),
                                        borderColor: 'rgb(16, 185, 129)',
                                        backgroundColor: mobileGradient,
                                        fill: true,
                                        tension: 0.4,
                                        stack: 'stack'
                                    },
                                    {
                                        label: 'Desktop',
                                        data: filteredData.map(item => item.desktop),
                                        borderColor: 'rgb(59, 130, 246)',
                                        backgroundColor: desktopGradient,
                                        fill: true,
                                        tension: 0.4,
                                        stack: 'stack'
                                    }
                                ]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                interaction: {
                                    mode: 'index',
                                    intersect: false,
                                },
                                plugins: {
                                    legend: {
                                        position: 'top',
                                        labels: {
                                            usePointStyle: true,
                                        }
                                    },
                                    tooltip: {
                                        callbacks: {
                                            title: function(context) {
                                                const date = new Date(context[0].label);
                                                return date.toLocaleDateString('en-US', {
                                                    month: 'short',
                                                    day: 'numeric'
                                                });
                                            }
                                        }
                                    }
                                },
                                scales: {
                                    x: {
                                        grid: {
                                            display: true,
                                            drawBorder: false,
                                            drawOnChartArea: true,
                                            drawTicks: true,
                                        },
                                        ticks: {
                                            maxRotation: 0,
                                            minRotation: 0,
                                            maxTicksLimit: 8,
                                            callback: function(value, index, values) {
                                                const date = new Date(this.getLabelForValue(value));
                                                return date.toLocaleDateString('en-US', {
                                                    month: 'short',
                                                    day: 'numeric'
                                                });
                                            }
                                        }
                                    },
                                    y: {
                                        grid: {
                                            display: true,
                                            drawBorder: false,
                                            drawOnChartArea: true,
                                            drawTicks: true,
                                        },
                                        stacked: true
                                    }
                                }
                            }
                        });
                    },
                    
                    updateChart() {
                        if (!this.chart) return;
                        
                        // Filter data based on timeRange
                        const filteredData = this.filterDataByTimeRange();
                        
                        // Update chart data
                        this.chart.data.labels = filteredData.map(item => item.date);
                        this.chart.data.datasets[0].data = filteredData.map(item => item.mobile);
                        this.chart.data.datasets[1].data = filteredData.map(item => item.desktop);
                        
                        this.chart.update();
                    },
                    
                    filterDataByTimeRange() {
                        const referenceDate = new Date('2024-06-30');
                        let daysToSubtract = 90;
                        
                        if (this.timeRange === '30d') {
                            daysToSubtract = 30;
                        } else if (this.timeRange === '7d') {
                            daysToSubtract = 7;
                        }
                        
                        const startDate = new Date(referenceDate);
                        startDate.setDate(startDate.getDate() - daysToSubtract);
                        
                        return this.chartData.filter(item => {
                            const date = new Date(item.date);
                            return date >= startDate;
                        });
                    }
                }"
                class="aspect-auto h-[250px] w-full"
            >
                <canvas x-ref="chart"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Chart.js is now loaded in the main layout --}}