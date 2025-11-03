<div class="w-full lg:w-64 shrink-0">
    <div class="sticky top-4 bg-card border rounded-lg shadow-sm">
        <div class="p-4 border-b bg-muted/40 font-semibold text-sm">
            {{ __('Landing Page Navigation') }}
        </div>
        <div class="divide-y">
            <a href="{{ route('landingpage.index') }}" class="flex items-center justify-between px-4 py-3 text-sm transition rounded {{ (Request::route()->getName() == 'landingpage.index') ? ' bg-primary text-primary-foreground font-medium' : ' hover:bg-muted' }}">{{ __('Top Bar') }} <x-icons name="chevron-right" class="w-4 h-4" /></a>

            <a href="{{ route('custom_page.index') }}" class="flex items-center justify-between px-4 py-3 text-sm transition rounded {{ (Request::route()->getName() == 'custom_page.index') ? ' bg-primary text-primary-foreground font-medium' : ' hover:bg-muted' }}">{{ __('Custom Page') }} <x-icons name="chevron-right" class="w-4 h-4" /></a>

            <a href="{{ route('homesection.index') }}" class="flex items-center justify-between px-4 py-3 text-sm transition rounded {{ (Request::route()->getName() == 'homesection.index') ? ' bg-primary text-primary-foreground font-medium' : ' hover:bg-muted' }}">{{ __('Home') }} <x-icons name="chevron-right" class="w-4 h-4" /></a>

            <a href="{{ route('features.index') }}" class="flex items-center justify-between px-4 py-3 text-sm transition rounded {{ (Request::route()->getName() == 'features.index') ? ' bg-primary text-primary-foreground font-medium' : ' hover:bg-muted' }}">{{ __('Features') }} <x-icons name="chevron-right" class="w-4 h-4" /></a>

            <a href="{{ route('discover.index') }}" class="flex items-center justify-between px-4 py-3 text-sm transition rounded {{ (Request::route()->getName() == 'discover.index') ? ' bg-primary text-primary-foreground font-medium' : ' hover:bg-muted' }}">{{ __('Discover') }} <x-icons name="chevron-right" class="w-4 h-4" /></a>

            <a href="{{ route('screenshots.index') }}" class="flex items-center justify-between px-4 py-3 text-sm transition rounded {{ (Request::route()->getName() == 'screenshots.index') ? ' bg-primary text-primary-foreground font-medium' : ' hover:bg-muted' }}">{{ __('Screenshots') }} <x-icons name="chevron-right" class="w-4 h-4" /></a>

            <a href="{{ route('pricing_plan.index') }}" class="flex items-center justify-between px-4 py-3 text-sm transition rounded {{ (Request::route()->getName() == 'pricing_plan.index') ? ' bg-primary text-primary-foreground font-medium' : ' hover:bg-muted' }}">{{ __('Pricing Plan') }} <x-icons name="chevron-right" class="w-4 h-4" /></a>

            <a href="{{ route('faq.index') }}" class="flex items-center justify-between px-4 py-3 text-sm transition rounded {{ (Request::route()->getName() == 'faq.index') ? ' bg-primary text-primary-foreground font-medium' : ' hover:bg-muted' }}">{{ __('FAQ') }} <x-icons name="chevron-right" class="w-4 h-4" /></a>

            <a href="{{ route('testimonials.index') }}" class="flex items-center justify-between px-4 py-3 text-sm transition rounded {{ (Request::route()->getName() == 'testimonials.index') ? ' bg-primary text-primary-foreground font-medium' : ' hover:bg-muted' }}">{{ __('Testimonials') }} <x-icons name="chevron-right" class="w-4 h-4" /></a>

            <a href="{{ route('join_us.index') }}" class="flex items-center justify-between px-4 py-3 text-sm transition rounded {{ (Request::route()->getName() == 'join_us.index') ? ' bg-primary text-primary-foreground font-medium' : ' hover:bg-muted' }}">{{ __('Join Us') }} <x-icons name="chevron-right" class="w-4 h-4" /></a>
        </div>
    </div>
</div>
