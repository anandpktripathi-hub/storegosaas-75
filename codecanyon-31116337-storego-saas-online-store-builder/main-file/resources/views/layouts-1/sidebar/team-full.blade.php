@props(['teams' => []])

<div 
    x-data="{ 
        activeTeam: {{ $teams[0]['id'] ?? 1 }},
        teamName: '{{ $teams[0]['name'] ?? 'Acme Inc' }}',
        teamPlan: '{{ $teams[0]['plan'] ?? 'Enterprise' }}',
        open: false
    }" 
    class="relative"
>
    <button 
        @click="open = !open" 
        class="flex w-full items-center justify-between rounded-md border px-3 py-2 text-sm hover:bg-accent hover:text-accent-foreground transition-colors"
        :class="{ 'bg-accent text-accent-foreground': open }"
    >
        <div class="flex items-center gap-2">
            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-primary text-primary-foreground">
                <i class="fa-solid fa-table-columns"></i>
            </div>
            <div class="flex flex-col text-left">
                <span class="font-semibold leading-none text-left" x-text="teamName">Acme Inc</span>
                <span class="text-xs text-muted-foreground truncate text-left" x-text="teamPlan">Enterprise</span>
            </div>
        </div>
        <i class="fa-solid fa-chevron-down opacity-50 ml-2"></i>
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
        class="absolute left-0 z-10 mt-1 w-full rounded-md border bg-popover p-1 shadow-md"
    >
        <div class="px-2 py-1.5 text-xs text-muted-foreground">
            Teams
        </div>
        
        @foreach($teams as $team)
        <button 
            @click="activeTeam = {{ $team['id'] ?? 1 }}; teamName = '{{ $team['name'] }}'; teamPlan = '{{ $team['plan'] }}'; open = false" 
            class="flex w-full items-center justify-between rounded-sm px-2 py-1.5 text-sm hover:bg-accent hover:text-accent-foreground transition-colors"
        >
            <div class="flex items-center gap-2">
                <div class="flex size-6 items-center justify-center rounded-sm border">
                    <i class="fa-solid fa-table-columns"></i>
                </div>
                <div class="flex flex-col">
                    <span class="truncate text-left">{{ $team['name'] }}</span>
                    <span class="text-xs text-muted-foreground truncate text-left">{{ $team['plan'] }}</span>
                </div>
            </div>
            <template x-if="activeTeam === {{ $team['id'] ?? 1 }}">
                <i class="fa-solid fa-check"></i>
            </template>
        </button>
        @endforeach
        
        <div class="my-1 h-px bg-muted"></div>
        
        <button 
            class="flex w-full items-center gap-2 rounded-sm px-2 py-1.5 text-sm hover:bg-accent hover:text-accent-foreground transition-colors"
        >
            <div class="flex size-6 items-center justify-center rounded-md border bg-background">
                <i class="fa-solid fa-plus"></i>
            </div>
            <div class="font-medium text-muted-foreground text-left">Add team</div>
        </button>
    </div>
</div>