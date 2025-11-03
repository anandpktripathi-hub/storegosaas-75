<x-dialog>
    <x-dialog.trigger>
        <x-tooltip.index>
            <x-tooltip.trigger>
                <x-switch name="store_display" id="store_display" :checked="isset($user) && $user->store_display == '1' ? true : false" />
            </x-tooltip.trigger>
            <x-tooltip.content>{{ $user->store_display == 1 ? __('Store Disable') : __('Store Enable') }}</x-tooltip.content>
        </x-tooltip.index>
    </x-dialog.trigger>
    <x-dialog.content>
        <x-dialog.header>
            <x-dialog.title>{{ $user->store_display == 1 ? __('Store Disable') : __('Store Enable') }}</x-dialog.title>
        </x-dialog.header>
        <div class="py-4">
            {{ __('Are you sure you want to ') .($user->store_display == 1 ? __('disable') : __('enable')). __(' this store? This action cannot be undone.') }}
        </div>
        <x-dialog.footer>
            <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
            <form method="POST" action="{{ route('store-resource.display', $user->id) }}" id="disable-form-{{ $user->id }}">
                @csrf
                @method('put')
                <x-button.index type="submit" variant="destructive">{{ __('Yes, ') . ($user->store_display == 1 ? __('Disable') : __('Enable')) }}</x-button.index>
            </form>
        </x-dialog.footer>
    </x-dialog.content>
</x-dialog>