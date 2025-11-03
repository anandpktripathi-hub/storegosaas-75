<div class="flex items-center justify-end gap-2">
    <x-dialog>
        <x-dialog.trigger>
            <x-tooltip.index>
                <x-tooltip.trigger>
                    <x-button.index variant="ghost" size="icon" class="h-8 w-8 p-0">
                        <x-icons name="edit" class="h-4 w-4" />
                        <span class="sr-only">Edit</span>
                    </x-button.index>
                </x-tooltip.trigger>
                <x-tooltip.content>
                    Edit
                </x-tooltip.content>
            </x-tooltip.index>
        </x-dialog.trigger>
        <x-edit-user-dialog :row="$row ?? []" />
    </x-dialog>
    
    <x-dialog>
        <x-dialog.trigger>
            <x-tooltip.index>
                <x-tooltip.trigger>
                    <x-button.index variant="ghost" size="icon" class="h-8 w-8 p-0 text-red-500 hover:text-red-600 hover:bg-red-50">
                        <x-icons name="trash" class="h-4 w-4" />
                        <span class="sr-only">Delete</span>
                    </x-button.index>
                </x-tooltip.trigger>
                <x-tooltip.content>
                    Delete
                </x-tooltip.content>
            </x-tooltip.index>
        </x-dialog.trigger>
        <x-dialog.content>
            <x-dialog.header>
                <x-dialog.title>Confirm Deletion</x-dialog.title>
            </x-dialog.header>
            <div class="py-4">
                Are you sure you want to delete this item? This action cannot be undone.
            </div>
            <x-dialog.footer>
                <x-button.index @click="open = false" variant="outline">Cancel</x-button.index>
                <form method="POST" action="{{ $deleteRoute ?? '#' }}">
                    @csrf
                    @method('DELETE')
                    <x-button.index type="submit" variant="destructive">Yes, Delete</x-button.index>
                </form>
            </x-dialog.footer>
        </x-dialog.content>
    </x-dialog>
</div>