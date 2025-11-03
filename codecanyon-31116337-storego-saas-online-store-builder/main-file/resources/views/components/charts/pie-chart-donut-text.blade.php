@props([
    'data' => [],
    'title' => 'Pie Chart - Donut with Text',
    'description' => 'Donut chart with center text',
    'className' => '',
    'centerText' => '70%',
    'centerSubText' => 'Completion',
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
                    centerText: @js($centerText),
                    centerSubText: @js($centerSubText),
                    
                    init() {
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
                        
                        // Plugin for center text
                        const centerTextPlugin = {
                            id: 'centerText',
                            afterDraw: (chart) => {
                                const width = chart.width;
                                const height = chart.height;
                                const ctx = chart.ctx;
                                
                                ctx.restore();
                                
                                // Main text
                                const fontSize = (height / 150).toFixed(2);
                                ctx.font = fontSize + 'em sans-serif';
                                ctx.textBaseline = 'middle';
                                ctx.textAlign = 'center';
                                
                                const text = this.centerText;
                                const textX = width / 2;
                                const textY = height / 2 - fontSize * 5;
                                
                                ctx.fillText(text, textX, textY);
                                
                                // Sub text
                                const subFontSize = (height / 250).toFixed(2);
                                ctx.font = subFontSize + 'em sans-serif';
                                ctx.fillStyle = '#6b7280';
                                
                                const subText = this.centerSubText;
                                const subTextX = width / 2;
                                const subTextY = height / 2 + fontSize * 5;
                                
                                ctx.fillText(subText, subTextX, subTextY);
                                
                                ctx.save();
                            }
                        };
                        
                        this.chart = new Chart(ctx, {
                            type: 'doughnut',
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
                                cutout: '75%',
                                plugins: {
                                    legend: {
                                        display: false
                                    }
                                }
                            },
                            plugins: [centerTextPlugin]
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