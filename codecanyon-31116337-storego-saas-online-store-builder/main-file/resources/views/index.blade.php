<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shadcn Laravel Components</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen bg-background font-sans antialiased">
    <div class="container mx-auto py-10">
        <h1 class="text-4xl font-bold mb-8">Shadcn Laravel Components</h1>
        
        <div class="grid gap-8">
            <!-- Alert Demo -->
            <section class="border rounded-lg p-6">
                <h2 class="text-2xl font-semibold mb-4">Alert</h2>
                <div class="prose max-w-none">
                    @include('demos.tooltip')
                </div>
            </section>

          
        </div>
    </div>
</body>
</html>