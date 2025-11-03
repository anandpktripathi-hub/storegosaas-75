@props(['plans', 'user', 'admin_payments_setting'])

<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Upgrade Plan') }}</x-dialog.title>
    </x-dialog.header>

    <div class="pt-3">
        @foreach($plans as $plan)
            <div class="border rounded-lg p-4 mb-3 shadow-sm bg-white">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <p class="text-lg font-semibold text-gray-800"><a href="{{ route('plans.index') }}">{{ $plan->name }}</a></p>
                        <p class="text-sm text-gray-600">
                            {{ $admin_payments_setting['currency_symbol'] ?? '$' }}
                            {{ $plan->price . ' / ' . __(\App\Models\Plan::$arrDuration[$plan->duration]) }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-700">{{ __('Stores') }}</p>
                        <p class="text-sm text-gray-600">
                            {{ $plan->max_stores == '-1' ? __('Unlimited') : $plan->max_stores }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-700">{{ __('Products') }}</p>
                        <p class="text-sm text-gray-600">
                            {{ $plan->max_products == '-1' ? __('Unlimited') : $plan->max_products }}
                        </p>
                    </div>
                    <div>
                        @if($user->plan == $plan->id)
                            <span class="inline-flex items-center text-accent-foreground font-medium">
                                <x-icons name="active" class="text-primary"></x-icons>
                                {{ __('Active') }}
                            </span>
                        @else
                            <x-tooltip.index>
                                <x-tooltip.trigger>
                                    <a href="{{ route('plan.active', [$user->id, $plan->id]) }}">
                                        <x-button.index type="button" size="lg">
                                            <x-icons name="shopping-cart" class="w-4 h-4" />
                                        </x-button.index>
                                    </a>
                                </x-tooltip.trigger>
                                <x-tooltip.content>
                                    {{ __('Click to Upgrade Plan') }}
                                </x-tooltip.content>
                            </x-tooltip.index>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</x-dialog.content>
