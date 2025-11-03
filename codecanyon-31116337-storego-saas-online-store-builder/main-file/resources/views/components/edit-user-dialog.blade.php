@props(['row'])

<x-dialog.content>
    <x-dialog.header>
        <x-dialog.title>Edit User</x-dialog.title>
        <x-dialog.description>
            Make changes to user information here. Click save when you're done.
        </x-dialog.description>
    </x-dialog.header>
    <div class="grid gap-4 py-4">
        <div class="grid grid-cols-4 items-center gap-4">
            <label for="name" class="text-right text-sm font-medium">Name</label>
            <input id="name" class="col-span-3 rounded-md border px-3 py-2" value="{{ $row['name'] ?? '' }}" />
        </div>
        <div class="grid grid-cols-4 items-center gap-4">
            <label for="email" class="text-right text-sm font-medium">Email</label>
            <input id="email" class="col-span-3 rounded-md border px-3 py-2" value="{{ $row['email'] ?? '' }}" />
        </div>
        <div class="grid grid-cols-4 items-center gap-4">
            <label for="role" class="text-right text-sm font-medium">Role</label>
            <select id="role" class="col-span-3 rounded-md border px-3 py-2">
                <option value="User" {{ isset($row['role']) && $row['role'] == 'User' ? 'selected' : '' }}>User</option>
                <option value="Admin" {{ isset($row['role']) && $row['role'] == 'Admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>
    </div>
    <x-dialog.footer>
        <x-button.index @click="open = false" variant="outline">Cancel</x-button.index>
        <x-button.index>Save changes</x-button.index>
    </x-dialog.footer>
</x-dialog.content>