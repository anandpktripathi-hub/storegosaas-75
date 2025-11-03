<div class="flex items-center justify-start gap-2">
    <x-tooltip.index>
        <x-tooltip.trigger>
            <a href="{{ route('manage.email', [$EmailTemplate->id]) }}">
                <x-button.index variant="outline" size="sm">
                    <x-icons name="eye" class="w-4 h-4" />
                </x-button.index>
            </a>
        </x-tooltip.trigger>
        <x-tooltip.content>
            {{ __('View') }}
        </x-tooltip.content>
    </x-tooltip.index>
</div> 