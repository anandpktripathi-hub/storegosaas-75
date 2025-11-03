@extends('layouts-1.admin')

@php
    $pageTitle = __('Roles');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Roles'), 'active' => true]
    ];
@endphp

@section('page-buttons')
    @can('Create Role')
        <x-dialog>
            <x-dialog.trigger>
                <x-tooltip.index>
                    <x-tooltip.trigger>
                        <x-button.index class="flex-1">
                            <x-icons name="plus" class="" width="14" height="14" />
                        </x-button.index>
                    </x-tooltip.trigger>
                    <x-tooltip.content>
                        {{ __('Create') }}
                    </x-tooltip.content>
                </x-tooltip.index>
            </x-dialog.trigger>
            @component('roles.create', ['permissions' => $permissions])
            @endcomponent
        </x-dialog>
    @endcan
@endsection

@section('content')
    <x-table :data="$roles" :columns="$columns" :pagination="$roles" />
@endsection

@push('script-page')
<script>
    $(document).ready(function () {
        // Check all functionality
        $(document).on('input', '.script-run #checkall', function (e) {
            const container = $(this).closest('.script-run');
            const isChecked = e.detail;
            container.find('.ischeck, .isscheck').each(function() {
                $(this)[0].dispatchEvent(new CustomEvent('external-toggle', { detail: isChecked }));
            });
        });

        // Module check functionality
        $(document).on('input', '.script-run .ischeck', function (e) {
            const container = $(this).closest('.script-run');
            const module = $(this).data('id');
            const isChecked = e.detail;
            container.find('.isscheck_' + module).each(function() {
                $(this)[0].dispatchEvent(new CustomEvent('external-toggle', { detail: isChecked }));
            });
            
            // Update global checkall after module change
            setTimeout(() => {
                const allPermissions = container.find('.isscheck');
                let checkedPermissions = 0;
                allPermissions.each(function() {
                    if ($(this).attr('data-state') === 'checked') checkedPermissions++;
                });
                const allPermissionsChecked = checkedPermissions === allPermissions.length && allPermissions.length > 0;
                const globalCheckbox = container.find('#checkall')[0];
                if (globalCheckbox) {
                    globalCheckbox.dispatchEvent(new CustomEvent('external-toggle', { detail: allPermissionsChecked }));
                }
            }, 10);
        });

        // Individual permission check
        $(document).on('input', '.script-run .isscheck', function () {
            const container = $(this).closest('.script-run');
            setTimeout(() => {
                const classes = $(this).attr('class').split(' ');
                const moduleClass = classes.find(c => c.startsWith('isscheck_'));
                if (moduleClass) {
                    const module = moduleClass.replace('isscheck_', '');
                    const modulePermissions = container.find('.' + moduleClass);
                    let checkedCount = 0;
                    modulePermissions.each(function() {
                        if ($(this).attr('data-state') === 'checked') checkedCount++;
                    });
                    const allChecked = checkedCount === modulePermissions.length;
                    const moduleCheckbox = container.find('.ischeck[data-id="' + module + '"]')[0];
                    if (moduleCheckbox) {
                        moduleCheckbox.dispatchEvent(new CustomEvent('external-toggle', { detail: allChecked }));
                    }
                }

                // Update global checkall based on all permissions
                const allPermissions = container.find('.isscheck');
                let checkedPermissions = 0;
                allPermissions.each(function() {
                    if ($(this).attr('data-state') === 'checked') checkedPermissions++;
                });
                const allPermissionsChecked = checkedPermissions === allPermissions.length && allPermissions.length > 0;
                const globalCheckbox = container.find('#checkall')[0];
                if (globalCheckbox) {
                    globalCheckbox.dispatchEvent(new CustomEvent('external-toggle', { detail: allPermissionsChecked }));
                }
            }, 10);
        });
        
        // Initialize checkboxes for edit modals
        $(document).on('shown.bs.modal', '.modal', function() {
            const container = $(this).find('.script-run');
            if (container.length) {
                setTimeout(() => {
                    // Update module checkboxes based on their permissions
                    container.find('.ischeck').each(function() {
                        const module = $(this).data('id');
                        const modulePermissions = container.find('.isscheck_' + module);
                        let checkedCount = 0;
                        modulePermissions.each(function() {
                            if ($(this).attr('data-state') === 'checked') checkedCount++;
                        });
                        const allChecked = checkedCount === modulePermissions.length && modulePermissions.length > 0;
                        if (allChecked) {
                            $(this)[0].dispatchEvent(new CustomEvent('external-toggle', { detail: true }));
                        }
                    });
                    
                    // Update global checkall
                    const allPermissions = container.find('.isscheck');
                    let checkedPermissions = 0;
                    allPermissions.each(function() {
                        if ($(this).attr('data-state') === 'checked') checkedPermissions++;
                    });
                    const allPermissionsChecked = checkedPermissions === allPermissions.length && allPermissions.length > 0;
                    const globalCheckbox = container.find('#checkall')[0];
                    if (globalCheckbox && allPermissionsChecked) {
                        globalCheckbox.dispatchEvent(new CustomEvent('external-toggle', { detail: true }));
                    }
                }, 100);
            }
        });
    });
</script>
@endpush
