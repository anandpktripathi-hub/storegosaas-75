<div class="bg-card border rounded-lg p-6 shadow-sm">
    @php
        $modules  = \App\Models\Webhook::modules();
        $webhook_methods  = \App\Models\Webhook::methods();
        $webhooks = \App\Models\Webhook::where('store_id', $store)->get();
    @endphp
    <div class="flex justify-between">
        <h2 class="text-2xl font-semibold mb-6">{{ __('Webhook Settings') }}</h2>
        <div>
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
                @component('webhook.create', ['modules' => $modules, 'webhook_methods' => $webhook_methods])
                @endcomponent
            </x-dialog>
        </div>
    </div>
    <div class="space-y-6">
        <div class="border rounded-md overflow-auto shadow-sm">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-muted/50">
                        <th class="px-4 py-3 text-left font-medium">#</th>
                        <th class="px-4 py-3 text-left font-medium">{{ __('Module') }}</th>
                        <th class="px-4 py-3 text-left font-medium">{{ __('Method')}}</th>
                        <th class="px-4 py-3 text-left font-medium">{{ __('Url') }}</th>
                        <th class="px-4 py-3 text-left font-medium">{{ __('Action') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($webhooks as $key => $webhook)
                        <tr>
                            <td class="px-4 py-3"> {{( ++ $key)}} </td>
                            <td class="px-4 py-3">{{ $webhook->module }}</td>
                            <td class="px-4 py-3">{{ $webhook->method }}</td>
                            <td class="px-4 py-3">{{ $webhook->url }}</td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    <x-dialog>
                                        <x-dialog.trigger>
                                            <x-tooltip.index>
                                                <x-tooltip.trigger>
                                                    <x-button.index size="sm">
                                                        <x-icons name="pencil" class="w-4 h-4" />
                                                    </x-button.index>
                                                </x-tooltip.trigger>
                                                <x-tooltip.content>
                                                    {{ __('Edit') }}
                                                </x-tooltip.content>
                                            </x-tooltip.index>
                                        </x-dialog.trigger>
                                        @component('webhook.edit', ['modules' => $modules, 'webhook_methods' => $webhook_methods, 'webhook' => $webhook])
                                        @endcomponent
                                    </x-dialog>

                                    <x-dialog>
                                        <x-dialog.trigger>
                                            <x-tooltip.index>
                                                <x-tooltip.trigger>
                                                    <x-button.index type="button" variant="destructive" size="sm">
                                                        <x-icons name="trash" class="w-4 h-4" />
                                                    </x-button.index>
                                                </x-tooltip.trigger>
                                                <x-tooltip.content>{{ __('Delete') }}</x-tooltip.content>
                                            </x-tooltip.index>
                                        </x-dialog.trigger>
                                        <x-dialog.content>
                                            <x-dialog.header>
                                                <x-dialog.title>{{ __('Confirm Deletion') }}</x-dialog.title>
                                            </x-dialog.header>
                                            <div class="py-4">
                                                {{ __('Are you sure you want to delete this webhook? This action cannot be undone.') }}
                                            </div>
                                            <x-dialog.footer>
                                                <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
                                                <form method="POST" action="{{ route('webhook.destroy', $webhook->id) }}" id="delete-form-{{ $webhook->id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <x-button.index type="submit" variant="destructive">{{ __('Yes, Delete') }}</x-button.index>
                                                </form>
                                            </x-dialog.footer>
                                        </x-dialog.content>
                                    </x-dialog>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-4 text-center text-muted-foreground">
                                {{ __('No records found') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
