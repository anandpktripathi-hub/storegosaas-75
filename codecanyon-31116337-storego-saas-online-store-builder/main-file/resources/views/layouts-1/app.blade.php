<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
    
    <script>
        // Define ChartDataLabels globally for the components that need it
        window.ChartDataLabels = ChartDataLabels;
    </script>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-background">
        <nav class="bg-white border-b border-gray-200 px-4 py-2.5">
            <div class="flex flex-wrap justify-between items-center">
                <div class="flex items-center">
                    <a href="/" class="flex items-center">
                        <span class="self-center text-xl font-semibold whitespace-nowrap">Shadcn Laravel</span>
                    </a>
                </div>
                <div class="flex items-center">
                    <div class="hidden md:flex items-center space-x-4">
                        <a href="{{ route('demos.area-charts') }}" class="text-gray-500 hover:text-gray-900">Area Charts</a>
                        <a href="{{ route('demos.bar-charts') }}" class="text-gray-500 hover:text-gray-900">Bar Charts</a>
                        <a href="{{ route('demos.line-charts') }}" class="text-gray-500 hover:text-gray-900">Line Charts</a>
                        <a href="{{ route('demos.pie-charts') }}" class="text-gray-500 hover:text-gray-900">Pie Charts</a>
                        <a href="{{ route('demos.radial-charts') }}" class="text-gray-500 hover:text-gray-900">Radial Charts</a>
                    </div>
                </div>
            </div>
        </nav>
        
        {{ $slot }}
    </div>
    
    @stack('scripts')
</body>
</html>