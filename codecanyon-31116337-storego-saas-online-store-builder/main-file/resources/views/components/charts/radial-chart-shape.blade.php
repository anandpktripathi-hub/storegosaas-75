@props([
    'data' => [],
    'title' => 'Radial Chart - Shape',
    'description' => 'Radial chart with custom shape',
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
                        
                        // Extract labels and values
                        const labels = this.chartData.map(item => item.name);
                        const values = this.chartData.map(item => item.value);
                        
                        this.chart = new Chart(ctx, {
                            type: 'radar',
                            data: {
                                labels: labels,
                                datasets: [{
                                    label: 'Value',
                                    data: values,
                                    backgroundColor: 'rgba(139, 92, 246, 0.3)',
                                    borderColor: 'rgb(139, 92, 246)',
                                    borderWidth: 2,
                                    pointBackgroundColor: 'rgb(139, 92, 246)',
                                    pointBorderColor: '#fff',
                                    pointHoverBackgroundColor: '#fff',
                                    pointHoverBorderColor: 'rgb(139, 92, 246)',
                                    pointRadius: 4,
                                    borderJoinStyle: 'round',
                                    lineTension: 0.3
                                }]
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
                                            circular: true,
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
                                elements: {
                                    line: {
                                        tension: 0.3 // Smoother curves
                                    }
                                },
                                plugins: {
                                    legend: {
                                        display: false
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