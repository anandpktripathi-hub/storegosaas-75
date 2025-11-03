@props([
    'data' => [],
    'title' => 'Radial Chart - Text',
    'description' => 'Radial chart with center text',
    'className' => '',
    'centerText' => '85%',
    'centerSubText' => 'Overall',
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
                            type: 'radar',
                            data: {
                                labels: labels,
                                datasets: [{
                                    label: 'Value',
                                    data: values,
                                    backgroundColor: 'rgba(59, 130, 246, 0.2)',
                                    borderColor: 'rgb(59, 130, 246)',
                                    borderWidth: 2,
                                    pointBackgroundColor: 'rgb(59, 130, 246)',
                                    pointBorderColor: '#fff',
                                    pointHoverBackgroundColor: '#fff',
                                    pointHoverBorderColor: 'rgb(59, 130, 246)',
                                    pointRadius: 4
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
                                            color: 'rgba(203, 213, 225, 0.3)'
                                        },
                                        angleLines: {
                                            color: 'rgba(203, 213, 225, 0.3)'
                                        },
                                        pointLabels: {
                                            display: true,
                                            font: {
                                                size: 10
                                            },
                                            color: '#6b7280'
                                        }
                                    }
                                },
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