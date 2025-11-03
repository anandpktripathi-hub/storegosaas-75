@props([
    'data' => [],
    'title' => 'Area Chart - Icons',
    'description' => 'Area chart with custom icons',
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
            <div class="flex items-center justify-end space-x-4 mb-4">
                <div class="flex items-center space-x-1">
                    <span class="h-3 w-3 rounded-full bg-blue-500"></span>
                    <span class="text-sm text-muted-foreground">Revenue</span>
                </div>
                <div class="flex items-center space-x-1">
                    <span class="h-3 w-3 rounded-full bg-green-500"></span>
                    <span class="text-sm text-muted-foreground">Profit</span>
                </div>
            </div>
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
                        
                        // Create gradients
                        const revenueGradient = ctx.createLinearGradient(0, 0, 0, 300);
                        revenueGradient.addColorStop(0, 'rgba(59, 130, 246, 0.5)');
                        revenueGradient.addColorStop(1, 'rgba(59, 130, 246, 0.0)');
                        
                        const profitGradient = ctx.createLinearGradient(0, 0, 0, 300);
                        profitGradient.addColorStop(0, 'rgba(16, 185, 129, 0.5)');
                        profitGradient.addColorStop(1, 'rgba(16, 185, 129, 0.0)');
                        
                        this.chart = new Chart(ctx, {
                            type: 'line',
                            data: {
                                labels: labels,
                                datasets: [
                                    {
                                        label: 'Revenue',
                                        data: this.chartData.map(item => item.revenue),
                                        borderColor: 'rgb(59, 130, 246)',
                                        backgroundColor: revenueGradient,
                                        fill: true,
                                        tension: 0.4,
                                        pointBackgroundColor: 'rgb(59, 130, 246)',
                                        pointBorderColor: '#fff',
                                        pointBorderWidth: 2
                                    },
                                    {
                                        label: 'Profit',
                                        data: this.chartData.map(item => item.profit),
                                        borderColor: 'rgb(16, 185, 129)',
                                        backgroundColor: profitGradient,
                                        fill: true,
                                        tension: 0.4,
                                        pointBackgroundColor: 'rgb(16, 185, 129)',
                                        pointBorderColor: '#fff',
                                        pointBorderWidth: 2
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
                                            label: function(context) {
                                                let label = context.dataset.label || '';
                                                if (label) {
                                                    label += ': ';
                                                }
                                                if (context.parsed.y !== null) {
                                                    label += new Intl.NumberFormat('en-US', { 
                                                        style: 'currency', 
                                                        currency: 'USD',
                                                        minimumFractionDigits: 0,
                                                        maximumFractionDigits: 0
                                                    }).format(context.parsed.y);
                                                }
                                                return label;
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
                                        grid: {
                                            display: true,
                                            drawBorder: false
                                        },
                                        ticks: {
                                            callback: function(value) {
                                                return '$' + value.toLocaleString();
                                            }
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