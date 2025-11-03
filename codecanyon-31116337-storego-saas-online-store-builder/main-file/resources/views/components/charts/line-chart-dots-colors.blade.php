@props([
    'data' => [],
    'title' => 'Line Chart - Dots Colors',
    'description' => 'Line chart with colored dots based on status',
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
                        
                        // Extract labels for x-axis
                        const labels = this.chartData.map(item => item.date);
                        
                        // Status color mapping
                        const statusColors = {
                            'success': 'rgb(16, 185, 129)',
                            'warning': 'rgb(234, 179, 8)',
                            'error': 'rgb(239, 68, 68)'
                        };
                        
                        this.chart = new Chart(ctx, {
                            type: 'line',
                            data: {
                                labels: labels,
                                datasets: [
                                    {
                                        label: 'Value',
                                        data: this.chartData.map(item => item.value),
                                        borderColor: 'rgb(59, 130, 246)',
                                        backgroundColor: 'rgb(59, 130, 246)',
                                        tension: 0.4,
                                        pointRadius: 6,
                                        pointBackgroundColor: (context) => {
                                            const index = context.dataIndex;
                                            const status = this.chartData[index].status;
                                            return statusColors[status] || 'rgb(59, 130, 246)';
                                        },
                                        pointBorderColor: '#fff',
                                        pointBorderWidth: 2,
                                        pointHoverRadius: 8
                                    }
                                ]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        display: false
                                    },
                                    tooltip: {
                                        callbacks: {
                                            afterLabel: function(context) {
                                                const index = context.dataIndex;
                                                const status = context.chart.data.datasets[0].data[index].status;
                                                return 'Status: ' + status;
                                            }
                                        }
                                    }
                                },
                                scales: {
                                    x: {
                                        grid: {
                                            display: false
                                        }
                                    },
                                    y: {
                                        beginAtZero: true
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