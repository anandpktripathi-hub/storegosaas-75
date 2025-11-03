@php
    $user = \Auth::user()->currentuser();
    $stores = $user->stores->filter(function($store) {
        return $store->is_store_enabled == 1 && $store->is_active == 1;
    });
    $currentStore = Auth::user()->current_store;
    $activeStore = $stores->firstWhere('id', $currentStore) ?? $stores->first();
@endphp

<div 
    x-data="{ 
        activeWorkspace: {{ $currentStore ?? ($activeStore ? $activeStore->id : 0) }},
        workspaceName: '{{ $activeStore ? $activeStore->name : 'No Active Store' }}',
        open: false
    }" 
    class="relative px-1 py-1"
>
    <button 
        @click="open = !open" 
        class="flex w-full items-center justify-between rounded-md px-1 py-1.5 text-sm font-medium hover:bg-accent hover:text-accent-foreground transition-colors h-9"
        :class="{ 'bg-accent text-accent-foreground': open }"
    >
        <div class="flex items-center gap-2">
            <div class="flex h-4 w-4 shrink-0 items-center justify-center">
                <x-icons name="building-store"></x-icons>
            </div>
            <span class="truncate" x-text="workspaceName"></span>
        </div>
        <i class="fa-solid fa-chevron-down {{ isset($settings['SITE_RTL']) && $settings['SITE_RTL'] == 'on' ? 'mr-auto' : 'ml-auto' }} transition-transform" :class="{ 'rotate-180': open }"></i>
    </button>
    
    <div 
        x-cloak 
        x-show="open" 
        @click.away="open = false"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95"
        x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute left-0 z-[9999] mt-1 w-full rounded-md border bg-popover p-1 shadow-md"
    >
        @foreach($stores as $store)
        <a 
            href="{{ Auth::user()->current_store == $store->id ? '#' : route('change_store', $store->id) }}"
            @click.stop="activeWorkspace = {{ $store->id }}; workspaceName = '{{ $store->name }}'; open = false" 
            class="flex w-full items-center justify-between rounded-sm px-2 py-1.5 text-sm hover:bg-accent hover:text-accent-foreground transition-colors"
        >
            <div class="flex items-center gap-2">
                <div class="flex h-4 w-4 shrink-0 items-center justify-center">
                    <x-icons name="building-store"></x-icons>
                </div>
                <span class="truncate text-left">{{ $store->name }}</span>
            </div>
            @if(Auth::user()->current_store == $store->id)
                <i class="fa-solid fa-check"></i>
            @endif
        </a>
        @endforeach

        @if (Auth::user()->type !== 'super admin')
            @can('Create Store')
                @php
                    $templateName = \App\Models\Template::where('module', 'store')->get();
                    $currantLang = \Auth::user()->lang;
                @endphp
                <x-dialog>
                    <x-dialog.trigger>
                        <div class="flex w-full items-center gap-2 rounded-sm px-2 py-1.5 text-sm hover:bg-accent hover:text-accent-foreground transition-colors cursor-pointer">
                            <div class="flex h-4 w-4 shrink-0 items-center justify-center">
                                <i class="fa-solid fa-plus"></i>
                            </div>
                            <div class="font-medium text-muted-foreground text-left">
                                {{ __('Create New Store') }}
                            </div>
                        </div>
                    </x-dialog.trigger>
        
                    @component('admin_store.create', [
                        'plan' => $plan,
                        'templateName' => $templateName,
                        'currantLang' => $currantLang,
                        'store_settings' => $activeStore,
                    ])
                    @endcomponent
                </x-dialog>
            @endcan
        @endif
        
        @if($stores->isEmpty())
            <div class="px-2 py-1.5 text-sm text-muted-foreground">
                {{ __('No active stores available') }}
            </div>
        @endif
    </div>
</div>