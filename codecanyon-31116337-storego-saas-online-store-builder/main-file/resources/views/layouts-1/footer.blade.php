@php
    $config = [
        'footer' => [
            'show' => true,             // Show footer
        ]
    ];
    $footer_text = App\Models\Utility::getValByName('footer_text');
@endphp

<!-- Non-sticky Footer -->
@if($config['footer']['show'])
<div class="bg-background">
    <div class="mx-auto flex h-14 items-center justify-between px-6">
        <p class="text-sm text-muted-foreground">
            &copy; {{ date('Y') }}  {{ ($footer_text) ? $footer_text :config('app.name', 'Storego') }}
        </p>
        {{-- <div class="flex items-center gap-4">
            <a href="#" class="text-sm text-muted-foreground hover:text-foreground transition-colors">Terms</a>
            <a href="#" class="text-sm text-muted-foreground hover:text-foreground transition-colors">Privacy</a>
            <a href="#" class="text-sm text-muted-foreground hover:text-foreground transition-colors">Contact</a>
        </div> --}}
    </div>
</div>
@endif