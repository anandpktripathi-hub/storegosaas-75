@props([
    'data' => [],
    'title' => 'Stacked Area Chart',
    'description' => 'Showing stacked area values',
    'className' => '',
])

<div {{ $attributes->merge(['class' => 'w-full h-full ' . $className]) }}>
    <div class="card">
        <div class="flex items-center gap-2 space-y-0 border-b py-5 sm:flex-row px-6">
            <div class="grid flex-1 gap-1">
                <h3 class="text-lg font-medium">{{ $title }}</h3>
                <p class="text-sm text-muted-foreground">{{ $description }}</p>
            </div>
        </div>
        <div class="px-2 pt-4 sm:px-6 sm:pt-6">
            <div 
                x-data="{
                    chartData: @js($data),
                    chart: null,
                    
                    init() {
                        this.initChart();
                    },
                    
                    initChart() {
                        const ctx = this.$refs.chart.getContext('2d');
                        
                        // Extract dates for x-axis
                        const labels = this.chartData.map(item => item.date);
                        
                        // Get all keys except 'date' to use as datasets
                        const keys = Object.keys(this.chartData[0]).filter(key => key !== 'date');
                        
                        // Create gradients for each dataset
                        const colors = [
                            { stroke: 'rgb(59, 130, 246)', fill: 'rgba(59, 130, 246, 0.5)' },
                            { stroke: 'rgb(16, 185, 129)', fill: 'rgba(16, 185, 129, 0.5)' },
                            { stroke: 'rgb(239, 68, 68)', fill: 'rgba(239, 68, 68, 0.5)' },
                            { stroke: 'rgb(234, 179, 8)', fill: 'rgba(234, 179, 8, 0.5)' }
                        ];
                        
                        // Create datasets
                        const datasets = keys.map((key, index) => {
                            const color = colors[index % colors.length];
                            
                            return {
                                label: key.charAt(0).toUpperCase() + key.slice(1),
                                data: this.chartData.map(item => item[key]),
                                borderColor: color.stroke,
                                backgroundColor: color.fill,
                                fill: true,
                                tension: 0.4
                            };
                        });
                        
                        this.chart = new Chart(ctx, {
                            type: 'line',
                            data: {
                                labels: labels,
                                datasets: datasets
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
                                        mode: 'index'
                                    }
                                },
                                scales: {
                                    x: {
                                        grid: {
                                            display: true,
                                            drawBorder: false,
                                            drawOnChartArea: true,
                                            drawTicks: true,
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