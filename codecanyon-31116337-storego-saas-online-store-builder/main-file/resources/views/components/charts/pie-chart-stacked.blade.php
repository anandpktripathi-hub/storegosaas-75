@props([
    'data' => [],
    'title' => 'Pie Chart - Stacked',
    'description' => 'Stacked donut chart',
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
                        
                        // Define colors
                        const innerColors = [
                            'rgb(59, 130, 246)',  // Blue
                            'rgb(16, 185, 129)',  // Green
                            'rgb(239, 68, 68)',   // Red
                            'rgb(234, 179, 8)',   // Yellow
                            'rgb(139, 92, 246)',  // Purple
                        ];
                        
                        const outerColors = [
                            'rgb(96, 165, 250)',  // Light Blue
                            'rgb(52, 211, 153)',  // Light Green
                            'rgb(248, 113, 113)', // Light Red
                            'rgb(250, 204, 21)',  // Light Yellow
                            'rgb(167, 139, 250)', // Light Purple
                        ];
                        
                        this.chart = new Chart(ctx, {
                            type: 'doughnut',
                            data: {
                                labels: labels,
                                datasets: [
                                    {
                                        // Inner ring
                                        data: innerValues,
                                        backgroundColor: innerColors,
                                        borderWidth: 1,
                                        borderColor: '#fff',
                                        weight: 1
                                    },
                                    {
                                        // Outer ring
                                        data: outerValues,
                                        backgroundColor: outerColors,
                                        borderWidth: 1,
                                        borderColor: '#fff',
                                        weight: 0.5
                                    }
                                ]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                cutout: '60%',
                                plugins: {
                                    legend: {
                                        position: 'bottom',
                                        labels: {
                                            padding: 20,
                                            generateLabels: function(chart) {
                                                // Get default labels
                                                const original = Chart.overrides.pie.plugins.legend.labels.generateLabels;
                                                const labels = original.call(this, chart);
                                                
                                                // Show only labels for the first dataset
                                                return labels.filter(label => label.datasetIndex === 0);
                                            }
                                        }
                                    },
                                    tooltip: {
                                        callbacks: {
                                            label: function(context) {
                                                const label = context.chart.data.labels[context.dataIndex];
                                                const value = context.raw;
                                                const datasetIndex = context.datasetIndex;
                                                const datasetLabel = datasetIndex === 0 ? 'Inner' : 'Outer';
                                                return `${label} (${datasetLabel}): ${value}`;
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