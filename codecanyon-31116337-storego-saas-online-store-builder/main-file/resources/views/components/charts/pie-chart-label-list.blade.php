@props([
    'data' => [],
    'title' => 'Pie Chart - Label List',
    'description' => 'Pie chart with label list',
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
                    total: 0,
                    
                    init() {
                        this.total = this.chartData.reduce((sum, item) => sum + item.value, 0);
                        this.initChart();
                    },
                    
                    initChart() {
                        const ctx = this.$refs.chart.getContext('2d');
                        
                        // Extract labels and values
                        const labels = this.chartData.map(item => item.name);
                        const values = this.chartData.map(item => item.value);
                        
                        // Define colors
                        const colors = [
                            'rgb(59, 130, 246)',  // Blue
                            'rgb(16, 185, 129)',  // Green
                            'rgb(239, 68, 68)',   // Red
                            'rgb(234, 179, 8)',   // Yellow
                            'rgb(139, 92, 246)',  // Purple
                            'rgb(236, 72, 153)',  // Pink
                        ];
                        
                        this.chart = new Chart(ctx, {
                            type: 'pie',
                            data: {
                                labels: labels,
                                datasets: [{
                                    data: values,
                                    backgroundColor: colors,
                                    borderWidth: 1,
                                    borderColor: '#fff'
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        display: false
                                    }
                                }
                            }
                        });
                    },
                    
                    getPercentage(value) {
                        return Math.round((value / this.total) * 100) + '%';
                    },
                    
                    getColor(index) {
                        const colors = [
                            'bg-blue-500',
                            'bg-green-500',
                            'bg-red-500',
                            'bg-yellow-500',
                            'bg-purple-500',
                            'bg-pink-500'
                        ];
                        return colors[index % colors.length];
                    }
                }"
                class="flex flex-col md:flex-row"
            >
                <div class="w-full md:w-1/2">
                    <canvas x-ref="chart" class="h-[250px] w-full"></canvas>
                </div>
                <div class="w-full md:w-1/2 flex items-center">
                    <div class="w-full">
                        <ul class="space-y-2">
                            <template x-for="(item, index) in chartData" :key="index">
                                <li class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <span :class="getColor(index)" class="inline-block w-3 h-3 rounded-full mr-2"></span>
                                        <span x-text="item.name"></span>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span x-text="item.value" class="font-medium"></span>
                                        <span x-text="getPercentage(item.value)" class="text-sm text-muted-foreground"></span>
                                    </div>
                                </li>
                            </template>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>