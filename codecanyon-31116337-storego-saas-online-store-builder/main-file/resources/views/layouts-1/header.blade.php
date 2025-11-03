<!-- Header -->
@php
    $config = [
        'header' => [
            'language-switch' => true,  // Show language switcher in header
            'user-profile' => true,     // Show user profile in header
        ]
    ];

    // Sample data - in a real app, this would come from your backend
    $data = [
        'user' => [
            'name' => 'shadcn',
            'email' => 'm@example.com',
            'avatar' => '/avatars/shadcn.jpg',
        ]
    ];

    $user = \Auth::user();
    $currantLang = $user->currentLanguages();
    $languages = \App\Models\Utility::languages();
    $checktableExist = Utility::checktableExist();
    if ($checktableExist) {
        $LangName = \App\Models\Languages::where('code', $currantLang)->value('fullName') ?? 'English';
    } else {
        $LangName = 'English';
    }
    $profile = \App\Models\Utility::get_file('uploads/profile');
@endphp
<header class="fixed top-0 z-30 flex h-16 shrink-0 items-center gap-2 border-b bg-background px-4 transition-all duration-300 ease-in-out w-full
    {{ isset($settings['SITE_RTL']) && $settings['SITE_RTL'] == 'on' ? 'right-0 md:right-[280px] md:w-[calc(100%-280px)]' : 'left-0 md:left-[280px] md:w-[calc(100%-280px)]' }}"
    :class="{
        '{{ isset($settings['SITE_RTL']) && $settings['SITE_RTL'] == 'on' ? 'md:right-[80px] md:w-[calc(100%-80px)]' : 'md:left-[80px] md:w-[calc(100%-80px)]' }}': collapsed,
        '{{ isset($settings['SITE_RTL']) && $settings['SITE_RTL'] == 'on' ? 'md:right-[280px] md:w-[calc(100%-280px)]' : 'md:left-[280px] md:w-[calc(100%-280px)]' }}': !collapsed
    }">
    <!-- Mobile sidebar toggle -->
    <button
        type="button"
        class="md:hidden flex h-9 w-9 items-center justify-center rounded-md border hover:bg-muted transition-colors"
        onclick="toggleMobileSidebar(true)"
    >
        <svg 
            xmlns="http://www.w3.org/2000/svg" 
            width="24" 
            height="24" 
            viewBox="0 0 24 24" 
            fill="none" 
            stroke="currentColor" 
            stroke-width="2" 
            stroke-linecap="round" 
            stroke-linejoin="round" 
            class="h-5 w-5"
        >
            <line x1="4" x2="20" y1="12" y2="12" />
            <line x1="4" x2="20" y1="6" y2="6" />
            <line x1="4" x2="20" y1="18" y2="18" />
        </svg>
        <span class="sr-only">Toggle Mobile Sidebar</span>
    </button>
    
    <!-- Desktop sidebar toggle -->
    <button
        type="button"
        class="hidden md:flex h-9 w-9 items-center justify-center rounded-md border hover:bg-muted transition-colors"
        @click="collapsed = !collapsed; $dispatch('close-all-submenus')"
    >
        <svg 
            xmlns="http://www.w3.org/2000/svg" 
            width="24" 
            height="24" 
            viewBox="0 0 24 24" 
            fill="none" 
            stroke="currentColor" 
            stroke-width="2" 
            stroke-linecap="round" 
            stroke-linejoin="round" 
            class="h-5 w-5 rotate-180"
            :class="{ 'rotate-180': !collapsed }"
        >
            <rect width="18" height="18" x="3" y="3" rx="2" />
            <path d="M9 3v18" />
        </svg>
        <span class="sr-only">Toggle Sidebar</span>
    </button>
    <div class="h-4 w-px bg-muted mx-2"></div>

    <x-breadcrumb.index>
        <x-breadcrumb.list>
            @foreach($breadcrumbs as $index => $breadcrumb)
                @if($index > 0)
                    <x-breadcrumb.separator class="hidden md:block" />
                @endif
                
                <x-breadcrumb.item class="{{ $index === 0 ? 'hidden md:block' : '' }}">
                    @if($breadcrumb['active'] || !isset($breadcrumb['url']))
                        <x-breadcrumb.page>{{ $breadcrumb['title'] }}</x-breadcrumb.page>
                    @else
                        <x-breadcrumb.link href="{{ $breadcrumb['url'] }}">
                            {{ $breadcrumb['title'] }}
                        </x-breadcrumb.link>
                    @endif
                </x-breadcrumb.item>
            @endforeach
        </x-breadcrumb.list>
    </x-breadcrumb.index>



    <div class="{{ isset($settings['SITE_RTL']) && $settings['SITE_RTL'] == 'on' ? 'mr-auto' : 'ml-auto' }} flex items-center gap-4">
        @impersonating($guard = null)
            <a href="{{ route('exit.owner') }}" class="exit-owner-btn">
                <x-button.index type="button" variant="destructive">
                    <x-icons name="ban" class="w-4 h-4" />
                    <span class="hidden md:inline">{{ __('Exit Owner Login') }}</span>
                </x-button.index>
            </a>
        @endImpersonating
        
        @if($config['header']['language-switch'])
            @include('layouts-1.sidebar.language-selector', ['languages' => $languages, 'currantLang' => $currantLang, 'LangName' => $LangName])

        @endif
        @if($config['header']['user-profile'])
            @include('layouts-1.sidebar.nav-user', ['user' => $user, 'profile' => $profile])
        @endif
    </div>
    </header>
    
