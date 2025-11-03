<div class="flex items-center justify-start gap-2">
    @if($custom_domain_request->status == 0)
        <x-tooltip.index>
            <x-tooltip.trigger>
                <a href="{{ route('custom_domain_request.request', [$custom_domain_request->id, 1]) }}">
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
                <a href="{{ route('custom_domain_request.request', [$custom_domain_request->id, 0]) }}">
                    <x-button.index type="button" variant="destructive" size="sm" class="flex-1">
                        <x-icons name="x" width="14" height="14" />
                    </x-button.index>
                </a>
            </x-tooltip.trigger>
            <x-tooltip.content>
                {{ __('Reject') }}
            </x-tooltip.content>
        </x-tooltip.index>
    @endif

    <x-dialog>
        <x-dialog.trigger>
            <x-tooltip.index>
                <x-tooltip.trigger>
                    <x-button.index type="button" variant="destructive" size="sm" class="flex-1">
                        <x-icons name="delete" class="" width="14" height="14" />
                    </x-button.index>
                </x-tooltip.trigger>
                <x-tooltip.content>
                    {{ __('Delete') }}
                </x-tooltip.content>
            </x-tooltip.index>
        </x-dialog.trigger>
        <x-dialog.content>
            <x-dialog.header>
                <x-dialog.title>{{ __('Confirm Deletion') }}</x-dialog.title>
            </x-dialog.header>
            <div class="py-4">
                {{ __('Are you sure you want to delete this domain request? This action cannot be undone.') }}
            </div>
            <x-dialog.footer>
                <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
                <form method="POST" action="{{ route('custom_domain_request.destroy', $custom_domain_request->id) }}" id="{{ 'delete-form-' . $custom_domain_request->id }}">
                    @csrf
                    @method('DELETE')
                    <x-button.index type="submit" variant="destructive">{{ __('Yes, Delete') }}</x-button.index>
                </form>
            </x-dialog.footer>
        </x-dialog.content>
    </x-dialog>

</div>
