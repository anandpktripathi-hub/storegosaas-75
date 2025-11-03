@props(['languages', 'currantLang', 'LangName'])

<div x-data="{ open: false, selected: '{{ $LangName }}' }" class="relative">
    <button 
        @click="open = !open" 
        class="flex items-center gap-1 rounded-md px-2 py-1 text-sm hover:bg-accent hover:text-accent-foreground transition-colors"
    >
        <span x-text="selected"></span>
        <i class="fa-solid fa-chevron-down ml-auto transition-transform opacity-50" :class="{ 'rotate-180': open }"></i>
    </button>
    
    <div 
        x-show="open" 
        @click.away="open = false"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95"
        x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute {{ isset($settings['SITE_RTL']) && $settings['SITE_RTL'] == 'on' ? 'left-0' : 'right-0' }} z-10 mt-1 w-40 max-h-60 overflow-y-auto rounded-md border bg-popover p-1 shadow-md"
        style="scrollbar-width: thin; scrollbar-color: #d1d5db transparent;"
        x-cloak
    >

        @foreach ($languages as $code => $lang)
            <a href="{{ route('change.language', $code) }}"
                @click="selected = '{{ ucfirst($lang) }}'; open = false"
                class="flex w-full items-center justify-between rounded-sm px-2 py-1.5 text-sm capitalize hover:bg-accent hover:text-accent-foreground transition-colors {{ $currantLang == $code ? 'text-primary' : '' }}">
                {{ ucfirst($lang) }}
                <template x-if="selected === '{{ ucfirst($lang) }}'">
                    <i class="fa-solid fa-check text-primary"></i>
                </template>
            </a>
        @endforeach

        @if (Auth::user()->type == 'super admin')
            @can('Create Language')
                <x-dialog>
                    <x-dialog.trigger>
                        <div class="dropdown-item border-t mt-1 rounded-sm px-2 py-1.5 text-sm text-primary hover:bg-accent hover:text-accent-foreground transition-colors cursor-pointer">
                            {{ __('Create Language') }}
                        </div>
                    </x-dialog.trigger>
                    @component('lang.create', [])
                    @endcomponent
                </x-dialog>
            @endcan

            @can('Manage Language')
                <a href="{{ route('manage.language', [$currantLang]) }}"
                    class="dropdown-item rounded-sm px-2 py-1.5 text-sm text-primary hover:bg-accent hover:text-accent-foreground transition-colors flex justify-between w-full">
                    {{ __('Manage Languages') }}
                </a>
            @endcan
        @endif
    </div>
</div>