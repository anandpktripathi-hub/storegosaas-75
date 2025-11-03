@php
    $company_logo = \App\Models\Utility::GetLogo();
    $plan = \Auth::user()->currentPlan;
    $logo = \App\Models\Utility::get_file('uploads/logo');

    $config = [
        'sidebar' => [
            'team-switch' => false,      // Show team switcher in sidebar
            'team-variant' => 'full',   // Options: 'logo-only', 'logo-text', 'full'
            'search' => false,           // Show search in sidebar
            'business-switch' => false,  // Show business switcher in sidebar
            'workspace-switch' => true  // Show workspace switcher in sidebar
        ]
    ];

    $shopItems = [
        [
            'title' => __('Products'),
            'route' => 'product.index',
            'permission' => 'Manage Products',
        ],
        [
            'title' => __('Product Category'),
            'route' => 'product_categorie.index',
            'permission' => 'Manage Product category',
        ],
        [
            'title' => __('Product Tax'),
            'route' => 'product_tax.index',
            'permission' => 'Manage Product Tax',
        ],
        [
            'title' => __('Product Coupon'),
            'route' => 'product-coupon.index',
            'permission' => 'Manage Product Coupan',
        ],
        [
            'title' => __('Subscriber'),
            'route' => 'subscriptions.index',
            'permission' => 'Manage Subscriber',
        ],
        [
            'title' => __('Testimonials'),
            'route' => 'testimonial.index',
            'permission' => 'Manage Testimonial',
        ],
    ];
    if (isset($plan->shipping_method) && $plan->shipping_method === 'on') {
        $shopItems[] = [
            'title' => __('Shipping'),
            'route' => 'shipping.index',
            'permission' => 'Manage Shipping',
        ];
    }
    if (isset($plan->additional_page) && $plan->additional_page === 'on') {
        $shopItems[] = [
            'title' => __('Custom Page'),
            'route' => 'custom-page.index',
            'permission' => 'Manage Custom Page',
        ];
    }
    if (isset($plan->blog) && $plan->blog === 'on') {
        $shopItems[] = [
            'title' => __('Blogs'),
            'route' => 'blog.index',
            'permission' => 'Manage Blog',
        ];
    }

    $data = [
        'teams' => [
            [
                'id' => 1,
                'name' => 'Acme Inc',
                'logo' => 'gallery-vertical-end',
                'plan' => 'Enterprise',
            ],
            [
                'id' => 2,
                'name' => 'Acme Corp.',
                'logo' => 'audio-waveform',
                'plan' => 'Startup',
            ],
            [
                'id' => 3,
                'name' => 'Evil Corp.',
                'logo' => 'command',
                'plan' => 'Free',
            ],
        ],
        'businesses' => [
            [
                'id' => 1,
                'name' => 'Main Business',
                'logo' => 'briefcase',
            ],
            [
                'id' => 2,
                'name' => 'Secondary Business',
                'logo' => 'building',
            ],
            [
                'id' => 3,
                'name' => 'Side Project',
                'logo' => 'rocket',
            ],
        ],
        'workspaces' => [
            [
                'id' => 1,
                'name' => 'Development',
                'url' => '/dev',
            ],
            [
                'id' => 2,
                'name' => 'Production',
                'url' => '/prod',
            ],
            [
                'id' => 3,
                'name' => 'Testing',
                'url' => '/test',
            ],
        ],
        // Define navigation menu with title, route, icon, permission, and user type
        'navMain' => [
            [
                'title' => __('Dashboard'),
                'route' => 'dashboard',
                'icon' => 'home',
                'permission' => 'Manage Dashboard',
                'userType' => ['super admin']
            ],
            [
                'title' => __('Stores'),
                'route' => 'store-resource.index',
                'icon' => 'user',
                'permission' => 'Manage Store',
                'userType' => ['super admin']
            ],
            [
                'title' => __('Coupons'),
                'route' => 'coupons.index',
                'icon' => 'tag',
                'permission' => 'Manage Coupans',
                'userType' => ['super admin']
            ],
            [
                'title' => __('Dashboard'),
                'route' => '',
                'icon' => 'home',
                'permission' => 'Manage Dashboard',
                'userType' => [],
                'items' => [
                    [
                        'title' => __('Dashboard'),
                        'route' => 'dashboard',
                        'permission' => 'Manage Dashboard'
                    ],
                    [
                        'title' => __('Store Analytics'),
                        'route' => 'storeanalytic',
                        'permission' => 'Manage Store Analytics',
                    ],
                    [
                        'title' => __('Orders'),
                        'route' => 'orders.index',
                        'permission' => 'Manage Orders'
                    ],
                ]
            ],
            [
                'title' => __('Themes'),
                'route' => 'themes.theme',
                'icon' => 'themes',
                'permission' => 'Manage Themes',
                'userType' => []
            ],
            [
                'title' => __('Staff'),
                'route' => '',
                'icon' => 'users',
                'permission' => 'Manage User',
                'userType' => [],
                'items' => [
                    [
                        'title' => __('Roles'),
                        'route' => 'roles.index',
                        'permission' => 'Manage Role'
                    ],
                    [
                        'title' => __('Users'),
                        'route' => 'users.index',
                        'permission' => 'Manage User',
                    ],
                ]
            ],
            [
                'title' => __('Pos'),
                'route' => 'pos.index',
                'icon' => 'pos',
                'permission' => 'Manage Pos',
                'userType' => []
            ],
            [
                'title' => __('Shop'),
                'route' => '',
                'icon' => 'shop',
                'permission' => 'Manage Products',
                'userType' => [],
                'items' => $shopItems
            ],
            [
                'title' => __('Customers'),
                'route' => 'customer.index',
                'icon' => 'user',
                'permission' => 'Manage Customers',
                'userType' => []
            ],
            [
                'title' => __('Plans'),
                'route' => 'plans.index',
                'icon' => 'trophy',
                'permission' => 'Manage Plans',
                'userType' => []
            ],
            [
                'title' => __('Referral Program'),
                'route' => 'referral-program.company',
                'icon' => 'referral-program',
                'permission' => '',
                'userType' => ['Owner']
            ],
            [
                'title' => __('Store Settings'),
                'route' => 'settings',
                'icon' => 'settings',
                'permission' => 'Manage Settings',
                'userType' => [],
            ],
            [
                'title' => __('Plans'),
                'route' => 'plans.index',
                'icon' => 'trophy',
                'permission' => 'Manage Plans',
                'userType' => ['super admin']
            ],
            [
                'title' => __('Plan Requests'),
                'route' => 'plan_request.index',
                'icon' => 'plan-requests',
                'permission' => 'Manage Plan Request',
                'userType' => ['super admin']
            ],
            [
                'title' => __('Referral Program'),
                'route' => 'referral-program.index',
                'icon' => 'referral-program',
                'permission' => '',
                'userType' => ['super admin']
            ],
            [
                'title' => __('Domain Requests'),
                'route' => 'custom_domain_request.index',
                'icon' => 'domain-requests',
                'permission' => '',
                'userType' => ['super admin']
            ],
            [
                'title' => __('Email Templates'),
                'route' => 'email_templates.index',
                'icon' => 'mail',
                'permission' => 'Manage Email Template',
                'userType' => ['super admin']
            ],
            [
                'title' => __('Landing Page'),
                'route' => 'landingpage.index',
                'icon' => 'landing-page',
                'permission' => '',
                'userType' => ['super admin']
            ],
            [
                'title' => __('Settings'),
                'route' => 'settings',
                'icon' => 'settings',
                'permission' => 'Manage Settings',
                'userType' => ['super admin'],
            ],
        ],
    ];
@endphp
    <!-- Sidebar -->
    <div 
        class="flex flex-col transition-all duration-300 ease-in-out bg-[#fafafa] dark:bg-background shadow-sm fixed top-0 bottom-0 h-full z-40 w-[280px]
        {{ isset($settings['SITE_RTL']) && $settings['SITE_RTL'] == 'on' ? 'border-l md:right-0 -right-[280px]' : 'border-r md:left-0 -left-[280px]' }}"
        :class="{ 
            'w-[80px]': collapsed, 
            'w-[280px]': !collapsed
        }"
        x-init="$el.style.{{ isset($settings['SITE_RTL']) && $settings['SITE_RTL'] == 'on' ? 'left' : 'right' }} = 'auto'"
        x-data="{ activeSubmenu: null }"
        @click.away="activeSubmenu = null;"
        @close-all-submenus.window="activeSubmenu = null"
        @dialog-change.window="$event.detail.open ? $el.style.zIndex = '50' : $el.style.zIndex = '999'"
        role="navigation"
        aria-label="Main Navigation"
    >
        @include('layouts-1.sidebar.sidebar-context', ['config' => $config])
        
        <!-- Logo Section -->
        <div class="flex items-center justify-between py-4 border-b border-border/40 logo-section px-3">
            <div x-show="!collapsed" class="flex-1">
                <a href="{{ route('dashboard') }}" class="flex items-center justify-center">
                    <img src="{{ $logo . '/' . (isset($company_logo) && !empty($company_logo) ? $company_logo : 'logo-dark.png') . '?timestamp='. time() }}"
                        alt="{{ config('app.name', 'Storego') }}" class="h-12 object-contain brand-logo" />
                </a>
            </div>
            <div x-show="collapsed" x-cloak class="flex items-center justify-center flex-1">
                <a href="{{ route('dashboard') }}" class="flex items-center justify-center">
                    @if (\Auth::user()->type == 'super admin')
                        <img src="{{ $logo . '/favicon.png' . '?timestamp='. time() }}" alt="{{ config('app.name', 'Storego') }}" class="h-8 w-8 object-contain brand-logo" />
                    @else
                        <img src="{{ $logo . '/' . (isset($favicon) && !empty($favicon) ? $favicon : 'favicon.png') . '?timestamp='. time() }}" alt="{{ config('app.name', 'Storego') }}" class="h-8 w-8 object-contain brand-logo" />
                    @endif
                </a>
            </div>
            
            <!-- Mobile Close Button -->
            <button 
                type="button" 
                class="md:hidden flex h-8 w-8 items-center justify-center rounded-md hover:bg-muted transition-colors"
                onclick="toggleMobileSidebar(false)"
            >
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">
                    <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                </svg>
                <span class="sr-only">Close Sidebar</span>
            </button>
        </div>

        @if(Auth::user()->type == 'Owner')
        <!-- Sidebar Header -->
        <div class="flex flex-col gap-3 p-3 border-b border-border/40">
            <!-- Team Switcher / Logo (with variants) -->
            @if($config['sidebar']['team-switch'])
                <div x-show="!collapsed" class="w-full">
                    @if($config['sidebar']['team-variant'] === 'logo-only')
                        @include('layouts-1.sidebar.team-logo-only')
                    @elseif($config['sidebar']['team-variant'] === 'logo-text')
                        @include('layouts-1.sidebar.team-logo-text')
                    @elseif($config['sidebar']['team-variant'] === 'full')
                        @include('layouts-1.sidebar.team-full', ['teams' => $data['teams']])
                    @endif
                </div>
                <div x-show="collapsed" class="flex items-center justify-center">
                    @include('layouts-1.sidebar.team-logo-only')
                </div>
            @endif
            
            <!-- Search Form -->
            @if($config['sidebar']['search'])
                <div x-show="!collapsed" class="w-full">
                    @include('layouts-1.sidebar.search-form')
                </div>
            @endif
            
            <!-- Business Switcher -->
            @if($config['sidebar']['business-switch'])
                <div x-show="!collapsed" class="w-full mt-1">
                    <div class="px-2 py-1 text-xs font-medium text-muted-foreground">
                        Business
                    </div>
                    @include('layouts-1.sidebar.business-switcher', ['businesses' => $data['businesses']])
                </div>
            @endif
            
            @if(Auth::user()->type == 'Owner')
                <!-- Workspace Switcher -->
                @if($config['sidebar']['workspace-switch'])
                    <div x-show="!collapsed" class="w-full mt-1">
                        <div class="px-2 py-1 text-xs font-medium text-muted-foreground">
                            {{ __('Store') }}
                        </div>
                        @include('layouts-1.sidebar.workspace-switcher')
                    </div>
                @endif
            @endif 

        </div>
        @endif
        
        <!-- Sidebar Content -->
        <div class="flex-1 py-2" style="overflow-y: auto; overflow-x: hidden; scrollbar-width: thin;">
            <div class="px-2 py-2">
                <div class="space-y-1.5">
                    @foreach($data['navMain'] as $item)
                        @php
                            $hasPermission = true; // Default to true, replace with actual permission check
                            $hasUserTypeAccess = true; // Default to true, replace with actual user type check
                            
                            // Check permission if specified
                            if (isset($item['permission']) && !empty($item['permission'])) {
                                // Check if menu has subitems
                                if (isset($item['items']) && count($item['items']) > 0) {
                                    // First try standard permission check
                                    $hasPermission = auth()->user()->can($item['permission']);
                                    
                                    // If no permission, check if user has permission for any submenu item
                                    if (!$hasPermission) {
                                        foreach ($item['items'] as $subItem) {
                                            if (isset($subItem['permission']) && auth()->user()->can($subItem['permission'])) {
                                                $hasPermission = true;
                                                break;
                                            }
                                        }
                                    }
                                } else {
                                    // Standard permission check for menus without subitems
                                    $hasPermission = auth()->user()->can($item['permission']);
                                }
                            }
                            
                            if(auth()->user()->type == 'super admin'){
                                // Check user type if specified
                                if (isset($item['userType'])) {
                                    // In a real app, replace this with actual user type check
                                    $hasUserTypeAccess = in_array(auth()->user()->type, $item['userType']);
                                }
                            }else{
                                // Check user type if specified
                                if (isset($item['userType']) && !empty($item['userType'])) {
                                    // In a real app, replace this with actual user type check
                                    $hasUserTypeAccess = in_array(auth()->user()->type, $item['userType']);
                                }
                            }
                            
                            $hasSubItems = isset($item['items']) && count($item['items']) > 0;
                        @endphp
                        
                        @if($hasPermission && $hasUserTypeAccess)
                            <div 
                                x-data="{ open: false, hover: false }" 
                                class="group/collapsible relative" 
                                x-id="['dropdown-menu']"
                                @mouseenter="hover = true"
                                @mouseleave="hover = false"
                                @close-all-submenus.window="open = false">
                                <button 
                                    x-ref="button"
                                    @click="collapsed ? (open = !open, $root.activeSubmenu = open ? $id('dropdown-menu') : null) : (open = !open)"
                                    type="button"
                                    class="group flex w-full items-center rounded-md px-3 py-2 text-sm font-medium transition-all duration-200 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring h-9 relative text-muted-foreground"
                                    :class="{ 
                                        'justify-center': collapsed, 
                                        'justify-start': !collapsed,
                                        'bg-accent/80 text-accent-foreground': hover || open,
                                        'bg-accent/10 text-accent-foreground': window.location.href.includes('{{ $item['route'] }}') && !hover && !open
                                    }"
                                    aria-expanded="open"
                                    aria-controls="$id('dropdown-menu')"
                                >
                                    @if(isset($item['icon']))
                                        <div :class="{'p-0.5': collapsed}">
                                            @include('components.icons', ['name' => $item['icon']])
                                        </div>
                                    @endif
                                    <span x-show="!collapsed" class="{{ isset($settings['SITE_RTL']) && $settings['SITE_RTL'] == 'on' ? 'mr-2.5' : 'ml-2.5' }}">{{ $item['title'] }}</span>
                                    @if($hasSubItems)
                                        <i x-show="!collapsed" 
                                           class="fa-solid {{ isset($settings['SITE_RTL']) && $settings['SITE_RTL'] == 'on' ? 'fa-chevron-left mr-auto' : 'fa-chevron-right ml-auto' }}  transition-transform duration-200 text-xs opacity-70" 
                                           :class="{'{{ isset($settings['SITE_RTL']) && $settings['SITE_RTL'] == 'on' ? '-rotate-90' : 'rotate-90' }}': open}"></i>
                                    @endif
                                    
                                    <!-- Tooltip for collapsed state -->
                                    <div
                                        x-show="collapsed && !open"
                                        x-transition:enter="transition ease-out duration-200"
                                        x-transition:enter-start="opacity-0 {{ isset($settings['SITE_RTL']) && $settings['SITE_RTL'] == 'on' ? 'translate-x-2' : '-translate-x-2' }}"
                                        x-transition:enter-end="opacity-100 translate-x-0"
                                        class="absolute {{ isset($settings['SITE_RTL']) && $settings['SITE_RTL'] == 'on' ? 'right-full mr-1.5' : 'left-full ml-1.5' }} top-1/2 z-50 -translate-y-1/2 rounded-md bg-[#fafafa] dark:bg-popover px-2.5 py-1 text-xs font-medium text-popover-foreground shadow-md"
                                        role="tooltip"
                                    >
                                        {{ $item['title'] }}
                                    </div>
                                </button>
                                
                                @if($hasSubItems)
                                    <!-- Submenu for expanded sidebar -->
                                    <div 
                                        x-show="open && !collapsed" 
                                        x-cloak
                                        x-transition:enter="transition ease-out duration-200"
                                        x-transition:enter-start="opacity-0 -translate-y-1"
                                        x-transition:enter-end="opacity-100 translate-y-0"
                                        :id="$id('dropdown-menu')"
                                    >
                                        <div class="{{ isset($settings['SITE_RTL']) && $settings['SITE_RTL'] == 'on' ? 'mr-7 pr-2 border-r-2' : 'ml-7 pl-2 border-l-2' }} space-y-1 mt-1 border-border/30">
                                            @foreach($item['items'] as $subItem)
                                                @php
                                                    $hasSubPermission = true;
                                                    
                                                    // Check permission if specified
                                                    if (isset($subItem['permission']) && !empty($subItem['permission'])) {
                                                        // In a real app, replace this with actual permission check
                                                        $hasSubPermission = auth()->user()->can($subItem['permission']);
                                                    }
                                                    
                                                    $hasSubSubItems = isset($subItem['subItems']) && count($subItem['subItems']) > 0;
                                                @endphp
                                                
                                                @if($hasSubPermission)
                                                    @if($hasSubSubItems)
                                                        <div x-data="{ subOpen: false }" class="relative">
                                                            <button 
                                                                @click="subOpen = !subOpen"
                                                                class="flex w-full items-center gap-2 rounded-md px-3 py-1.5 text-sm font-medium text-muted-foreground transition-all duration-200 hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
                                                                :class="{'text-foreground': subOpen}"
                                                                aria-expanded="subOpen"
                                                            >
                                                                <span>{{ $subItem['title'] }}</span>
                                                                <i class="fa-solid {{ isset($settings['SITE_RTL']) && $settings['SITE_RTL'] == 'on' ? 'fa-chevron-left' : 'fa-chevron-right' }} ml-auto transition-transform duration-200 text-xs opacity-70" :class="{'{{ isset($settings['SITE_RTL']) && $settings['SITE_RTL'] == 'on' ? '-rotate-90' : 'rotate-90' }}': subOpen}"></i>
                                                            </button>
                                                            <div 
                                                                x-show="subOpen" 
                                                                x-cloak 
                                                                x-transition:enter="transition ease-out duration-200"
                                                                x-transition:enter-start="opacity-0 -translate-y-1"
                                                                x-transition:enter-end="opacity-100 translate-y-0"
                                                                class="{{ isset($settings['SITE_RTL']) && $settings['SITE_RTL'] == 'on' ? 'mr-4 pr-2 border-r' : 'ml-4 pl-2 border-l' }} space-y-1 mt-1 border-border/30"
                                                            >
                                                                @foreach($subItem['subItems'] as $nestedItem)
                                                                    @php
                                                                        $hasNestedPermission = true;
                                                                        
                                                                        // Check permission if specified
                                                                        if (isset($nestedItem['permission']) && !empty($nestedItem['permission'])) {
                                                                            // In a real app, replace this with actual permission check
                                                                            $hasNestedPermission = auth()->user()->can($nestedItem['permission']);
                                                                        }
                                                                    @endphp
                                                                    
                                                                    @if($hasNestedPermission)
                                                                        <a 
                                                                            href="{{ route($nestedItem['route']) }}"
                                                                            @click.stop
                                                                            class="flex w-full items-center gap-2 rounded-md px-3 py-1.5 text-sm font-medium text-muted-foreground transition-all duration-200 hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
                                                                            :class="{'bg-accent/10 text-accent-foreground': window.location.href.includes('{{ $nestedItem['route'] }}')}"
                                                                        >
                                                                            <span>{{ $nestedItem['title'] }}</span>
                                                                        </a>
                                                                    @endif
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    @else
                                                        <a 
                                                            href="{{ route($subItem['route']) }}"
                                                            @click.stop
                                                            class="flex w-full items-center gap-2 rounded-md px-3 py-1.5 text-sm font-medium text-muted-foreground transition-all duration-200 hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
                                                            :class="{'bg-accent/10 text-accent-foreground': window.location.href.includes('{{ $subItem['route'] }}')}"
                                                        >
                                                            <span>{{ $subItem['title'] }}</span>
                                                        </a>
                                                    @endif
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                    
                                    <!-- Submenu for collapsed sidebar -->
                                    <div 
                                        x-show="open && collapsed && $root.activeSubmenu === $id('dropdown-menu')" 
                                        x-cloak 
                                        x-transition:enter="transition ease-out duration-200"
                                        x-transition:enter-start="opacity-0 {{ isset($settings['SITE_RTL']) && $settings['SITE_RTL'] == 'on' ? 'translate-x-2' : '-translate-x-2' }}"
                                        x-transition:enter-end="opacity-100 translate-x-0"
                                        class="fixed {{ isset($settings['SITE_RTL']) && $settings['SITE_RTL'] == 'on' ? 'right-[80px] mr-2' : 'left-[80px] ml-2' }} z-[9999] w-60 rounded-md border bg-[#fafafa] dark:bg-popover p-2 shadow-lg"
                                        :data-id="$id('dropdown-menu')"
                                        :id="$id('dropdown-menu')"
                                        x-init="$watch('open', value => {
                                            if (value && collapsed) {
                                                $nextTick(() => {
                                                    $el.style.top = $refs.button.getBoundingClientRect().top + 'px';
                                                });
                                            }
                                        })"
                                        @click.outside="open = false; $root.activeSubmenu = null;"
                                    >
                                        <div class="py-1 px-1">
                                            <div class="px-2 py-2 text-xs font-semibold text-foreground border-b border-border/40 mb-1">
                                                {{ $item['title'] }}
                                            </div>
                                            <div class="space-y-1.5">
                                                @foreach($item['items'] as $subItem)
                                                    @php
                                                        $hasSubPermission = true;
                                                        
                                                        // Check permission if specified
                                                        if (isset($subItem['permission']) && !empty($subItem['permission'])) {
                                                            // In a real app, replace this with actual permission check
                                                            $hasSubPermission = auth()->user()->can($subItem['permission']);
                                                        }
                                                        
                                                        $hasSubSubItems = isset($subItem['subItems']) && count($subItem['subItems']) > 0;
                                                    @endphp
                                                    
                                                    @if($hasSubPermission)
                                                        @if($hasSubSubItems)
                                                            <div x-data="{ subOpen: false }" class="relative">
                                                                <button 
                                                                    @click="subOpen = !subOpen"
                                                                    class="flex w-full items-center gap-2 rounded-md px-3 py-1.5 text-sm font-medium text-muted-foreground transition-all duration-200 hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
                                                                    :class="{'text-foreground': subOpen}"
                                                                    aria-expanded="subOpen"
                                                                >
                                                                    <span>{{ $subItem['title'] }}</span>
                                                                    <i class="fa-solid {{ isset($settings['SITE_RTL']) && $settings['SITE_RTL'] == 'on' ? 'fa-chevron-left' : 'fa-chevron-right' }} ml-auto transition-transform duration-200 text-xs opacity-70" :class="{'{{ isset($settings['SITE_RTL']) && $settings['SITE_RTL'] == 'on' ? '-rotate-90' : 'rotate-90' }}': subOpen}"></i>
                                                                </button>
                                                                <div 
                                                                    x-show="subOpen" 
                                                                    x-cloak 
                                                                    x-transition:enter="transition ease-out duration-200"
                                                                    x-transition:enter-start="opacity-0 -translate-y-1"
                                                                    x-transition:enter-end="opacity-100 translate-y-0"
                                                                    class="{{ isset($settings['SITE_RTL']) && $settings['SITE_RTL'] == 'on' ? 'pr-3 mr-3 border-r' : 'pl-3 ml-3 border-l' }} space-y-1 mt-1 border-border/30"
                                                                >
                                                                    @foreach($subItem['subItems'] as $nestedItem)
                                                                        @php
                                                                            $hasNestedPermission = true;
                                                                            
                                                                            // Check permission if specified
                                                                            if (isset($nestedItem['permission']) && !empty($nestedItem['permission'])) {
                                                                                // In a real app, replace this with actual permission check
                                                                                $hasNestedPermission = auth()->user()->can($nestedItem['permission']);
                                                                            }
                                                                        @endphp
                                                                        
                                                                        @if($hasNestedPermission)
                                                                            <a 
                                                                                href="{{ route($nestedItem['route']) }}"
                                                                                @click.stop
                                                                                class="flex w-full items-center gap-2 rounded-md px-3 py-1.5 text-sm font-medium text-muted-foreground transition-all duration-200 hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
                                                                                :class="{'bg-accent/10 text-accent-foreground': window.location.href.includes('{{ $nestedItem['route'] }}')}"
                                                                            >
                                                                                <span>{{ $nestedItem['title'] }}</span>
                                                                            </a>
                                                                        @endif
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        @else
                                                            <a 
                                                                href="{{ route($subItem['route']) }}"
                                                                @click.stop
                                                                class="flex w-full items-center gap-2 rounded-md px-3 py-1.5 text-sm font-medium text-muted-foreground transition-all duration-200 hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
                                                                :class="{'bg-accent/10 text-accent-foreground': window.location.href.includes('{{ $subItem['route'] }}')}"
                                                            >
                                                                <span>{{ $subItem['title'] }}</span>
                                                            </a>
                                                        @endif
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <!-- Direct link for items without subitems -->
                                    <a 
                                        href="{{ route($item['route']) }}"
                                        class="absolute inset-0 z-10 rounded-md"
                                        x-show="!open"
                                        aria-label="{{ $item['title'] }}"
                                    ></a>
                                @endif
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
