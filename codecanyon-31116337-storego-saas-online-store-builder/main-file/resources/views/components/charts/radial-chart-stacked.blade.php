@props([
    'data' => [],
    'title' => 'Radial Chart - Stacked',
    'description' => 'Stacked radial chart',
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
                        
                        // Extract labels
                        const labels = this.chartData.map(item => item.name);
                        
                        // Extract inner and outer values
                        const innerValues = this.chartData.map(item => item.inner);
                        const outerValues = this.chartData.map(item => item.outer);
                        
                        this.chart = new Chart(ctx, {
                            type: 'radar',
                            data: {
                                labels: labels,
                                datasets: [
                                    {
                                        label: 'Inner',
                                        data: innerValues,
                                        backgroundColor: 'rgba(59, 130, 246, 0.3)',
                                        borderColor: 'rgb(59, 130, 246)',
                                        borderWidth: 2,
                                        pointBackgroundColor: 'rgb(59, 130, 246)',
                                        pointBorderColor: '#fff',
                                        pointHoverBackgroundColor: '#fff',
                                        pointHoverBorderColor: 'rgb(59, 130, 246)',
                                        pointRadius: 4
                                    },
                                    {
                                        label: 'Outer',
                                        data: outerValues,
                                        backgroundColor: 'rgba(16, 185, 129, 0.3)',
                                        borderColor: 'rgb(16, 185, 129)',
                                        borderWidth: 2,
                                        pointBackgroundColor: 'rgb(16, 185, 129)',
                                        pointBorderColor: '#fff',
                                        pointHoverBackgroundColor: '#fff',
                                        pointHoverBorderColor: 'rgb(16, 185, 129)',
                                        pointRadius: 4
                                    }
                                ]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                scales: {
                                    r: {
                                        beginAtZero: true,
                                        max: 100,
                                        ticks: {
                                            display: false
                                        },
                                        grid: {
                                            color: 'rgba(203, 213, 225, 0.3)'
                                        },
                                        angleLines: {
                                            color: 'rgba(203, 213, 225, 0.3)'
                                        },
                                        pointLabels: {
                                            font: {
                                                size: 12
                                            },
                                            color: '#374151'
                                        }
                                    }
                                },
                                plugins: {
                                    legend: {
                                        position: 'bottom',
                                        labels: {
                                            usePointStyle: true,
                                            pointStyle: 'circle',
                                            padding: 20
                                        }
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