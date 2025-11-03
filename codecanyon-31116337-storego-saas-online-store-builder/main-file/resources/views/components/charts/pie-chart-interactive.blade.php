@props([
    'data' => [],
    'title' => 'Pie Chart - Interactive',
    'description' => 'Interactive pie chart',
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
                    selectedIndex: null,
                    
                    init() {
                        this.initChart();
                    },
                    
                    initChart() {
                        const ctx = this.$refs.chart.getContext('2d');
                        const self = this;
                        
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
                                        position: 'bottom',
                                        labels: {
                                            padding: 20,
                                            usePointStyle: true,
                                            pointStyle: 'circle'
                                        },
                                        onClick: function(e, legendItem, legend) {
                                            const index = legendItem.index;
                                            self.toggleSegment(index);
                                        }
                                    }
                                },
                                onClick: function(event, elements) {
                                    if (elements.length > 0) {
                                        const index = elements[0].index;
                                        self.toggleSegment(index);
                                    }
                                },
                                onHover: function(event, elements) {
                                    event.native.target.style.cursor = elements.length > 0 ? 'pointer' : 'default';
                                }
                            }
                        });
                    },
                    
                    toggleSegment(index) {
                        // Get current dataset
                        const dataset = this.chart.data.datasets[0];
                        
                        // Store original data if not already stored
                        if (!dataset._originalData) {
                            dataset._originalData = [...dataset.data];
                        }
                        
                        // If this segment is already selected, restore all data
                        if (this.selectedIndex === index) {
                            dataset.data = dataset._originalData;
                            this.selectedIndex = null;
                        } else {
                            // Create a new array with zeros except for the selected segment
                            const newData = Array(dataset.data.length).fill(0);
                            newData[index] = dataset._originalData[index];
                            dataset.data = newData;
                            this.selectedIndex = index;
                        }
                        
                        this.chart.update();
                    }
                }"
                class="aspect-auto h-[250px] w-full"
            >
                <canvas x-ref="chart"></canvas>
            </div>
        </div>
    </div>
</div>