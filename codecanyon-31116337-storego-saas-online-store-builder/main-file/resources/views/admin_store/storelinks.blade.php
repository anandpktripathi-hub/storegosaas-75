@props(['user', 'stores', 'storesNames'])
<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Store Links') }}</x-dialog.title>
    </x-dialog.header>

    <div class="border rounded-md overflow-auto shadow-sm mt-4">
        <table class="w-full text-sm" id="store_link">
            <thead>
                <tr class="bg-muted/50">
                    <th class="px-4 py-3 text-left font-medium">{{ __('Store Name') }}</th>
                    <th class="px-4 py-3 text-left font-medium" width="150px">{{ __('Store Link')}}</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($storesNames as $key => $storesName)
                    <tr>
                        <td class="px-4 py-3">{{ $storesName }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-start gap-2">
                                @foreach ($stores as $store)
                                    @if ($store->name == $storesName)
                                        <input type="text" value="{{ $store['store_url'] }}" id="myInput_{{ $store['slug'] }}" class="form-control sr-only theme-link" readonly="">
                                        <x-tooltip.index>
                                            <x-tooltip.trigger>
                                                <a href="javascript:void(0);" class="cp_store_link"  onclick="myStoreFunction('myInput_{{ $store['slug'] }}')">
                                                    <x-button.index type="button" variant="outline" size="sm">
                                                        <x-icons name="copy" class="w-3.5 h-3.5" />
                                                        {{ __('Store Link') }}
                                                    </x-button.index>
                                                </a>
                                            </x-tooltip.trigger>
                                            <x-tooltip.content>
                                                {{ __('Click to copy store link') }}
                                            </x-tooltip.content>
                                        </x-tooltip.index>
                                        {{-- <button class="btn btn-outline-primary gap-2 d-flex align-iteams-center cp_store_link" type="button" onclick="myStoreFunction('myInput_{{ $store['slug'] }}')" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Click to copy Store link') }}">
                                            <i class="far fa-copy"></i>
                                            {{ __('Store Link') }}
                                        </button> --}}
                                    @endif
                                @endforeach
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
</x-dialog.content>