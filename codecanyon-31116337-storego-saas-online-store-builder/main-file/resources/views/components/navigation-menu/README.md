# Navigation Menu Component

A collection of links for navigating websites.

## Usage

```blade
<x-ui.navigation-menu>
    <x-ui.navigation-menu.item :index="0" href="/" :active="true">
        Home
    </x-ui.navigation-menu.item>
    
    <x-ui.navigation-menu.item :index="1" href="/features">
        Features
        
        <x-slot:content>
            <div class="grid gap-3 p-4 md:w-[400px] lg:w-[500px] lg:grid-cols-2">
                <x-ui.navigation-menu.link 
                    href="/features/feature-1"
                    title="Feature 1"
                    description="Advanced analytics and reporting tools for your business."
                />
                <x-ui.navigation-menu.link 
                    href="/features/feature-2"
                    title="Feature 2"
                    description="Streamlined workflow automation for increased productivity."
                />
                <x-ui.navigation-menu.link 
                    href="/features/feature-3"
                    title="Feature 3"
                    description="Secure data storage with end-to-end encryption."
                />
                <x-ui.navigation-menu.link 
                    href="/features/feature-4"
                    title="Feature 4"
                    description="Collaborative tools for remote teams."
                />
            </div>
        </x-slot:content>
    </x-ui.navigation-menu.item>
    
    <x-ui.navigation-menu.item :index="2" href="/pricing">
        Pricing
    </x-ui.navigation-menu.item>
    
    <x-ui.navigation-menu.item :index="3" href="/about">
        About
    </x-ui.navigation-menu.item>
</x-ui.navigation-menu>
```

## Navigation Menu with Icons

```blade
<x-ui.navigation-menu>
    <x-ui.navigation-menu.item :index="0" href="/" :active="true">
        <div class="flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            Home
        </div>
    </x-ui.navigation-menu.item>
    
    <x-ui.navigation-menu.item :index="1" href="/dashboard">
        <div class="flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
            Dashboard
        </div>
    </x-ui.navigation-menu.item>
</x-ui.navigation-menu>
```

## Navigation Menu with Custom Styling

```blade
<x-ui.navigation-menu class="bg-muted/50 p-2 rounded-lg">
    <x-ui.navigation-menu.item :index="0" href="/" :active="true" class="font-semibold">
        Home
    </x-ui.navigation-menu.item>
    
    <x-ui.navigation-menu.item :index="1" href="/features" class="font-semibold">
        Features
    </x-ui.navigation-menu.item>
</x-ui.navigation-menu>
```

## Navigation Menu with Rich Content

```blade
<x-ui.navigation-menu>
    <x-ui.navigation-menu.item :index="0" href="/">
        Home
    </x-ui.navigation-menu.item>
    
    <x-ui.navigation-menu.item :index="1" href="/solutions">
        Solutions
        
        <x-slot:content>
            <div class="p-6 md:w-[600px] lg:w-[700px]">
                <div class="grid gap-4 md:grid-cols-2">
                    <div class="row-span-3">
                        <div class="font-medium mb-2 text-lg">Enterprise Solutions</div>
                        <p class="text-sm text-muted-foreground mb-4">
                            Powerful tools designed for businesses of all sizes.
                        </p>
                        <div class="bg-primary/10 p-4 rounded-lg">
                            <div class="font-medium mb-1">Featured Case Study</div>
                            <p class="text-sm text-muted-foreground">
                                How Company X increased productivity by 200% with our platform.
                            </p>
                        </div>
                    </div>
                    <div>
                        <div class="font-medium mb-2">For Small Business</div>
                        <ul class="space-y-2 text-sm">
                            <li class="flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 mr-2 text-primary"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>Affordable plans</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </x-slot:content>
    </x-ui.navigation-menu.item>
</x-ui.navigation-menu>
```

## Navigation Menu Props

- `class` (string): Additional CSS classes

## Navigation Menu Item Props

- `index` (number): Unique index for the item (required)
- `href` (string): The URL the item links to
- `active` (boolean): Whether the item is currently active
- `class` (string): Additional CSS classes

## Navigation Menu Link Props

- `href` (string): The URL the link points to
- `title` (string): The title of the link
- `description` (string): The description of the link
- `class` (string): Additional CSS classes

## Features

- Hover and click interactions
- Dropdown menus for nested navigation
- Responsive design
- Active state styling
- Smooth animations
- Support for icons
- Custom styling options
- Rich content in dropdowns

## Accessibility
- Proper ARIA attributes
- Keyboard navigation support
- Focus management