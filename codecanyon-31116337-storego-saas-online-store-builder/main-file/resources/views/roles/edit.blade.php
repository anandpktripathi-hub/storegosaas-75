@props(['permissions', 'role'])

<x-dialog.content size="lg" class="overflow-y-auto h-[900px] script-run">
    <x-dialog.header>
        <x-dialog.title>{{ __('Edit Role') }}</x-dialog.title>
    </x-dialog.header>

    <x-form.index action="{{ route('roles.update', $role->id) }}" method="PUT" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 py-4">
            <div class="grid grid-cols-1 items-center">
                <x-label for="name" class="block text-sm font-medium mb-1.5">{{ __('Name') }} <x-required></x-required></x-label>
                <x-input.input type="text" name="name" id="name" value="{{ $role->name }}" placeholder="{{ __('Enter Role Name') }}" class="w-full" required />
            </div>

            <div class="grid grid-cols-1 items-center">
                @if (!empty($permissions))
                    <h6 class="mb-4 text-sm font-medium">{{ __('Assign Permission to Roles') }}</h6>
                    <div class="border rounded-lg overflow-hidden">
                        <table class="w-full">
                            @php
                                $modules = [
                                    'Dashboard', 'Store Analytics', 'Orders', 'Role', 'User', 'Pos', 'Products', 'Store',
                                    'Variants', 'Product category', 'Product Tax', 'Ratting', 'Product Coupan', 'Subscriber',
                                    'Shipping', 'Custom Page', 'Blog', 'Customers', 'Plans', 'Settings', 'Themes',
                                    'Reset Password', 'Change Store', 'Testimonial',
                                ];
                                if (Auth::user()->type == 'super admin') {
                                    $modules[] = 'Language';
                                }
                                $rolePermissionIds = $role->permissions->pluck('id')->toArray();
                            @endphp
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left">
                                        @php
                                            // Get all available permission IDs
                                            $allAvailablePermissionIds = [];
                                            foreach ($modules as $mod) {
                                                foreach(['Manage', 'Create', 'Edit', 'Delete', 'Show', 'Upgrade'] as $act) {
                                                    if (in_array($act . ' ' . $mod, (array) $permissions)) {
                                                        if ($k = array_search($act . ' ' . $mod, $permissions)) {
                                                            $allAvailablePermissionIds[] = $k;
                                                        }
                                                    }
                                                }
                                                if (in_array($mod, (array) $permissions)) {
                                                    if ($k = array_search($mod, $permissions)) {
                                                        $allAvailablePermissionIds[] = $k;
                                                    }
                                                }
                                            }
                                            $allPermissionsAssigned = !empty($allAvailablePermissionIds) && count(array_intersect($allAvailablePermissionIds, $rolePermissionIds)) === count($allAvailablePermissionIds);
                                        @endphp
                                        <x-checkbox id="checkall" name="checkall" :checked="$allPermissionsAssigned" />
                                    </th>
                                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-900">{{ __('Module') }}</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-900">{{ __('Permissions') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                            @foreach ($modules as $module)
                                @php
                                    // Get all permission IDs for this module
                                    $modulePermissionIds = [];
                                    foreach(['Manage', 'Create', 'Edit', 'Delete', 'Show', 'Upgrade'] as $action) {
                                        if (in_array($action . ' ' . $module, (array) $permissions)) {
                                            if ($key = array_search($action . ' ' . $module, $permissions)) {
                                                $modulePermissionIds[] = $key;
                                            }
                                        }
                                    }
                                    if (in_array($module, (array) $permissions)) {
                                        if ($key = array_search($module, $permissions)) {
                                            $modulePermissionIds[] = $key;
                                        }
                                    }
                                    // Check if all module permissions are assigned to role
                                    $allModulePermissionsAssigned = !empty($modulePermissionIds) && count(array_intersect($modulePermissionIds, $rolePermissionIds)) === count($modulePermissionIds);
                                @endphp
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3">
                                        <x-checkbox class="ischeck" data-id="{{ str_replace(' ', '', $module) }}" :checked="$allModulePermissionsAssigned" />
                                    </td>
                                    <td class="px-4 py-3">
                                        <x-label class="text-sm font-medium text-gray-900 cursor-pointer">{{ ucfirst($module) }}</x-label>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                            @foreach(['Manage', 'Create', 'Edit', 'Delete', 'Show', 'Upgrade'] as $action)
                                                @if (in_array($action . ' ' . $module, (array) $permissions))
                                                    @if ($key = array_search($action . ' ' . $module, $permissions))
                                                        <div class="flex items-center space-x-2">
                                                            <x-checkbox id="permission{{ $key }}" name="permissions[]" value="{{ $key }}" class="isscheck isscheck_{{ str_replace(' ', '', $module) }}" :checked="in_array($key, $rolePermissionIds)" />
                                                            <x-label for="permission{{ $key }}" class="text-sm font-medium">{{ $action }}</x-label>
                                                        </div>
                                                    @endif
                                                @endif
                                            @endforeach
                                            @if (in_array($module, (array) $permissions))
                                                @if ($key = array_search($module, $permissions))
                                                    <div class="flex items-center space-x-2">
                                                        <x-checkbox id="permission{{ $key }}" name="permissions[]" value="{{ $key }}" class="isscheck isscheck_{{ str_replace(' ', '', $module) }}" :checked="in_array($key, $rolePermissionIds)" />
                                                        <x-label for="permission{{ $key }}" class="text-sm font-medium">Reset Password</x-label>
                                                    </div>
                                                @endif
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
        
        <x-dialog.footer>
            <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
            <x-button.index type="submit">{{ __('Update') }}</x-button.index>
        </x-dialog.footer>
    </x-form.index>
</x-dialog.content>

