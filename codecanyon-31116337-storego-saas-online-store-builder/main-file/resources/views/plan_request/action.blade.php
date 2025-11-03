<div class="flex items-center justify-start gap-2">
    <x-tooltip.index>
        <x-tooltip.trigger>
            <a href="{{ route('response.request', [$plan_request->id, 1]) }}">
                <x-button.index type="button" size="sm" class="flex-1">
                    <x-icons name="check" width="14" height="14" />
                </x-button.index>
            </a>
        </x-tooltip.trigger>
        <x-tooltip.content>
            {{ __('Approve') }}
        </x-tooltip.content>
    </x-tooltip.index>
    
    <x-tooltip.index>
        <x-tooltip.trigger>
            <a href="{{ route('response.request', [$plan_request->id, 0]) }}">
                <x-button.index type="button" variant="destructive" size="sm" class="flex-1">
                    <x-icons name="x" width="14" height="14" />
                </x-button.index>
            </a>
        </x-tooltip.trigger>
        <x-tooltip.content>
            {{ __('Reject') }}
        </x-tooltip.content>
    </x-tooltip.index>
</div>
