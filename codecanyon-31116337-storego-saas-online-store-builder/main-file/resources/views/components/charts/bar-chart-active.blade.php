@props([
    'data' => [],
    'title' => 'Bar Chart - Active',
    'description' => 'Bar chart with active state',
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
                    activeIndex: null,
                    
                    init() {
                        this.initChart();
                    },
                    
                    initChart() {
                        const ctx = this.$refs.chart.getContext('2d');
                        const self = this;
                        
                        // Extract labels for x-axis
                        const labels = this.chartData.map(item => item.name);
                        
                        this.chart = new Chart(ctx, {
                            type: 'bar',
                            data: {
                                labels: labels,
                                datasets: [
                                    {
                                        label: 'Value',
                                        data: this.chartData.map(item => item.value),
                                        backgroundColor: function(context) {
                                            return context.dataIndex === self.activeIndex ? 
                                                'rgb(59, 130, 246)' : 'rgba(59, 130, 246, 0.5)';
                                        },
                                        borderRadius: 4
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
                                        enabled: true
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
                                },
                                onClick: function(event, elements) {
                                    if (elements.length > 0) {
                                        const index = elements[0].index;
                                        self.activeIndex = self.activeIndex === index ? null : index;
                                        self.chart.update();
                                    }
                                },
                                onHover: function(event, elements) {
                                    event.native.target.style.cursor = elements.length > 0 ? 'pointer' : 'default';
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