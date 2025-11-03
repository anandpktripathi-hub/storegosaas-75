@props(['user', 'profile'])

<div x-data="{ open: false }" class="relative">
    <button 
        @click="open = !open" 
        class="flex items-center gap-2 rounded-md px-2 py-1 text-sm hover:bg-accent hover:text-accent-foreground transition-colors"
        :class="{ 'bg-accent text-accent-foreground': open }"
    >
        <div class="h-8 w-8 rounded-lg bg-muted overflow-hidden">
            <x-avatar class="h-full w-full object-cover">
                @if($user->avatar)
                    <x-avatar.image src="{{ $profile .'/'. $user->avatar }}" alt="{{ $user->name }}" />
                @else
                    <x-avatar.fallback>{{ substr($user->name, 0, 2) }}</x-avatar.fallback>
                @endif
            </x-avatar>
        </div>
        <div class="hidden md:flex flex-col text-left">
            <span class="font-medium leading-none">{{ $user->name }}</span>
            <span class="text-xs text-muted-foreground">{{ $user->email }}</span>
        </div>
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
        class="absolute {{ isset($settings['SITE_RTL']) && $settings['SITE_RTL'] == 'on' ? 'left-0' : 'right-0' }} z-10 mt-1 w-56 rounded-lg border bg-popover p-1 shadow-md"
        x-cloak
    >
        <div class="p-0 font-normal">
            <div class="flex items-center gap-2 px-2 py-1.5 text-left text-sm">
                <div class="h-8 w-8 rounded-lg bg-muted overflow-hidden">
                    <x-avatar class="h-full w-full object-cover">
                        @if($user->avatar)
                            <x-avatar.image src="{{ $profile .'/'. $user->avatar }}" alt="{{ $user->name }}" />
                        @else
                            <x-avatar.fallback>{{ substr($user->name, 0, 2) }}</x-avatar.fallback>
                        @endif
                    </x-avatar>
                </div>
                <div class="grid flex-1 text-left text-sm leading-tight">
                    <span class="truncate font-semibold">{{ $user->name }}</span>
                    <span class="truncate text-xs text-muted-foreground">{{ $user->email }}</span>
                </div>
            </div>
        </div>
        
        <div class="my-1 h-px bg-muted"></div>
        
        <div>
            <a href="{{ route('profile') }}">
                <button class="flex w-full items-center gap-2 rounded-sm px-2 py-1.5 text-sm hover:bg-accent hover:text-accent-foreground transition-colors">
                    <x-icons name="user" class="w-4 h-4" />
                    <span>{{ __('My Profile') }}</span>
                </button>
            </a>
        </div>
        
        <div class="my-1 h-px bg-muted"></div>
        
        <form id="frm-logout" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
        <button class="flex w-full items-center gap-2 rounded-sm px-2 py-1.5 text-sm hover:bg-accent hover:text-accent-foreground transition-colors" onclick="event.preventDefault(); document.getElementById('frm-logout').submit();">
            <x-icons name="log-out" class="w-4 h-4" />
            <span>{{ __('Logout') }}</span>
        </button>
    </div>
</div>