@props([
    'data' => [],
    'title' => 'Line Chart - Multiple',
    'description' => 'Multiple line chart series',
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
                        
                        // Get all keys except 'date' to use as datasets
                        const keys = Object.keys(this.chartData[0]).filter(key => key !== 'date');
                        
                        // Define colors for each dataset
                        const colors = [
                            'rgb(59, 130, 246)', // Blue
                            'rgb(16, 185, 129)', // Green
                            'rgb(239, 68, 68)'   // Red
                        ];
                        
                        // Create datasets
                        const datasets = keys.map((key, index) => {
                            return {
                                label: key.charAt(0).toUpperCase() + key.slice(1),
                                data: this.chartData.map(item => item[key]),
                                borderColor: colors[index % colors.length],
                                backgroundColor: colors[index % colors.length],
                                tension: 0.4,
                                pointRadius: 4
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
                                plugins: {
                                    legend: {
                                        position: 'top'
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