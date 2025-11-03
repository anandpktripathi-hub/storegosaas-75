@props([
    'data' => [],
    'title' => 'Bar Chart - Mixed',
    'description' => 'Mixed bar and line chart',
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
                        const labels = this.chartData.map(item => item.name);
                        
                        this.chart = new Chart(ctx, {
                            type: 'bar',
                            data: {
                                labels: labels,
                                datasets: [
                                    {
                                        label: 'Revenue',
                                        data: this.chartData.map(item => item.revenue),
                                        backgroundColor: 'rgb(59, 130, 246)',
                                        borderRadius: 4,
                                        order: 2
                                    },
                                    {
                                        label: 'Profit',
                                        data: this.chartData.map(item => item.profit),
                                        type: 'line',
                                        borderColor: 'rgb(16, 185, 129)',
                                        backgroundColor: 'rgb(16, 185, 129)',
                                        borderWidth: 2,
                                        pointBackgroundColor: 'rgb(16, 185, 129)',
                                        pointBorderColor: '#fff',
                                        pointBorderWidth: 1,
                                        pointRadius: 4,
                                        fill: false,
                                        tension: 0.4,
                                        order: 1
                                    }
                                ]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        position: 'top'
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
                                        beginAtZero: true,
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