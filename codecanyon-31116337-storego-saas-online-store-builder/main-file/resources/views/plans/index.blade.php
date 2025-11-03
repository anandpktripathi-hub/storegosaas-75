@extends('layouts-1.admin')

@php
    $pageTitle = __('Plans');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Plans'), 'active' => true]
    ];

    $settings = Utility::settings();
@endphp

@section('page-buttons')
    @if (Auth::user()->type == 'super admin')
        @can('Create Plans')
            <x-dialog>
                <x-dialog.trigger>
                    <x-tooltip.index>
                        <x-tooltip.trigger>
                            <x-button.index class="flex-1">
                                <x-icons name="plus" class="mr-2" width="14" height="14" />
                                {{ __('Add Plan') }}
                            </x-button.index>
                        </x-tooltip.trigger>
                        <x-tooltip.content>
                            {{ __('Create') }}
                        </x-tooltip.content>
                    </x-tooltip.index>
                </x-dialog.trigger>
                @component('plans.create', ['arrDuration' => $arrDuration, 'settings' => $settings, 'admin_payments_setting' => $admin_payments_setting, 'templateName' => $templateName, 'currantLang' => $currantLang])
                @endcomponent
            </x-dialog>
        @endcan
    @endif
@endsection

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
        @foreach($plans as $plan)
            <div class="group relative {{ $plan->is_active ? '' : 'opacity-80' }} transition-all duration-500 hover:scale-105">
                <!-- Card Container -->
                <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-white to-gray-50 dark:from-gray-800 dark:to-gray-900 p-1 shadow-lg hover:shadow-xl transition-shadow">
                    <!-- Inner Content -->
                    <div class="relative rounded-xl bg-white dark:bg-gray-900 p-5 shadow-inner">
                        @if(\Auth::user() && \Auth::user()->type == 'super admin')
                            @can('Edit Plans')
                                @if($plan->id != 1)
                                    <div class="absolute right-4 top-4 z-10">
                                        <x-tooltip.index>
                                            <x-tooltip.trigger>
                                                <x-switch name="plan_active" id="plan_active" data-id="{{ $plan->id }}" data-name="{{ __('plan') }}" :checked="$plan->is_active == '1' ? true : false" class="is_active" />
                                            </x-tooltip.trigger>
                                            <x-tooltip.content side="left">
                                                {{ __('Enable/Disable') }}
                                            </x-tooltip.content>
                                        </x-tooltip.index>
                                    </div>
                                @endif
                            @endcan
                        @endif
                        @if (\Auth::user()->type !== 'super admin' && \Auth::user()->plan == $plan->id)
                            <div class="absolute right-4 top-4 z-10">
                                <span class="d-flex align-items-center ">
                                    <i class="f-10 lh-1 fas fa-circle text-primary"></i>
                                    <span class="ms-2">{{ __('Active') }}</span>
                                </span>
                            </div>
                        @endif
                        <!-- Plan Header -->
                        <div class="mb-5">
                            @if(\Auth::user()->type !== 'super admin' && isset($mostRecommendedPlan) && $mostRecommendedPlan->id == $plan->id)
                                <span class="inline-flex items-center rounded-full bg-primary/10 px-3 py-1 text-xs font-medium text-primary mb-3">
                                    <x-icons name="star" class="mr-1" width="12" height="12" />
                                    {{ __('Recommended') }}
                                </span>
                            @endif

                            <h3 class="text-2xl font-bold bg-gradient-to-r from-gray-900 to-gray-600 dark:from-white dark:to-gray-300 bg-clip-text text-transparent">
                                {{ $plan->name }}
                            </h3>

                            <div class="mt-3 flex items-baseline">
                                <span class="text-4xl font-bold tracking-tight">{{ isset($admin_payments_setting['currency_symbol']) ? $admin_payments_setting['currency_symbol'] : '$' }}{{ $plan->price }}</span>
                                <span class="ml-1 text-sm text-muted-foreground">{{' / ' . __(\App\Models\Plan::$arrDuration[$plan->duration]) }}</span>
                            </div>

                            @if ($plan->trial == 'on')
                                <p class="mt-2 text-sm text-muted-foreground"><span class="font-medium">{{ $plan->trial_days }} {{ __('days') }}</span> {{ __('free trial') }}</p>
                            @else
                                <p class="mt-2 text-sm text-muted-foreground"><span class="font-medium">{{ 0 }} {{ __('days') }}</span> {{ __('free trial') }}</p>
                            @endif

                            @if ($plan->description)
                                <p class="mt-2 text-sm text-muted-foreground">
                                    <span class="font-medium">{{ $plan->description }}</span>
                                </p>
                            @endif
                        </div>

                        <div class="mb-5">
                            <ul class="space-y-2.5">
                                @if ($plan->enable_custdomain == 'on')
                                    <li class="flex items-center text-sm">
                                        <span class="flex-shrink-0 h-5 w-5 rounded-full bg-primary/10 flex items-center justify-center mr-3">
                                            <x-icons name="check" class="text-primary" width="12" height="12" />
                                        </span>
                                        <span>{{ __('Custom Domain') }}</span>
                                    </li>
                                @else
                                   <li class="flex items-center text-sm text-red-500">
                                        <span class="flex-shrink-0 h-5 w-5 rounded-full bg-muted/50 flex items-center justify-center mr-3">
                                            <x-icons name="x" class="text-muted-foreground" width="12" height="12" />
                                        </span>
                                        <span class="text-muted-foreground">{{ __('Custom Domain') }}</span>
                                    </li>
                                @endif
                                @if ($plan->enable_custsubdomain == 'on')
                                    <li class="flex items-center text-sm">
                                        <span class="flex-shrink-0 h-5 w-5 rounded-full bg-primary/10 flex items-center justify-center mr-3">
                                            <x-icons name="check" class="text-primary" width="12" height="12" />
                                        </span>
                                        <span>{{ __('Sub Domain') }}</span>
                                    </li>
                                @else
                                   <li class="flex items-center text-sm text-red-500">
                                        <span class="flex-shrink-0 h-5 w-5 rounded-full bg-muted/50 flex items-center justify-center mr-3">
                                            <x-icons name="x" class="text-muted-foreground" width="12" height="12" />
                                        </span>
                                        <span class="text-muted-foreground">{{ __('Sub Domain') }}</span>
                                    </li>
                                @endif
                                @if ($plan->shipping_method == 'on')
                                    <li class="flex items-center text-sm">
                                        <span class="flex-shrink-0 h-5 w-5 rounded-full bg-primary/10 flex items-center justify-center mr-3">
                                            <x-icons name="check" class="text-primary" width="12" height="12" />
                                        </span>
                                        <span>{{ __('Shipping Method') }}</span>
                                    </li>
                                @else
                                   <li class="flex items-center text-sm text-red-500">
                                        <span class="flex-shrink-0 h-5 w-5 rounded-full bg-muted/50 flex items-center justify-center mr-3">
                                            <x-icons name="x" class="text-muted-foreground" width="12" height="12" />
                                        </span>
                                        <span class="text-muted-foreground">{{ __('Shipping Method') }}</span>
                                    </li>
                                @endif

                                @if ($plan->additional_page == 'on')
                                    <li class="flex items-center text-sm">
                                        <span class="flex-shrink-0 h-5 w-5 rounded-full bg-primary/10 flex items-center justify-center mr-3">
                                            <x-icons name="check" class="text-primary" width="12" height="12" />
                                        </span>
                                        <span>{{ __('Additional Page') }}</span>
                                    </li>
                                @else
                                   <li class="flex items-center text-sm text-red-500">
                                        <span class="flex-shrink-0 h-5 w-5 rounded-full bg-muted/50 flex items-center justify-center mr-3">
                                            <x-icons name="x" class="text-muted-foreground" width="12" height="12" />
                                        </span>
                                        <span class="text-muted-foreground">{{ __('Additional Page') }}</span>
                                    </li>
                                @endif
                                @if ($plan->blog == 'on')
                                    <li class="flex items-center text-sm">
                                        <span class="flex-shrink-0 h-5 w-5 rounded-full bg-primary/10 flex items-center justify-center mr-3">
                                            <x-icons name="check" class="text-primary" width="12" height="12" />
                                        </span>
                                        <span>{{ __('Blog') }}</span>
                                    </li>
                                @else
                                   <li class="flex items-center text-sm text-red-500">
                                        <span class="flex-shrink-0 h-5 w-5 rounded-full bg-muted/50 flex items-center justify-center mr-3">
                                            <x-icons name="x" class="text-muted-foreground" width="12" height="12" />
                                        </span>
                                        <span class="text-muted-foreground">{{ __('Blog') }}</span>
                                    </li>
                                @endif
                                @if ($plan->pwa_store == 'on')
                                    <li class="flex items-center text-sm">
                                        <span class="flex-shrink-0 h-5 w-5 rounded-full bg-primary/10 flex items-center justify-center mr-3">
                                            <x-icons name="check" class="text-primary" width="12" height="12" />
                                        </span>
                                        <span>{{ __('Progressive Web App (PWA)') }}</span>
                                    </li>
                                @else
                                    <li class="flex items-center text-sm text-red-500">
                                        <span class="flex-shrink-0 h-5 w-5 rounded-full bg-muted/50 flex items-center justify-center mr-3">
                                            <x-icons name="x" class="text-muted-foreground" width="12" height="12" />
                                        </span>
                                        <span class="text-muted-foreground">{{ __('Progressive Web App (PWA)') }}</span>
                                    </li>
                                @endif

                                @if ($plan->enable_chatgpt == 'on')
                                    <li class="flex items-center text-sm">
                                        <span class="flex-shrink-0 h-5 w-5 rounded-full bg-primary/10 flex items-center justify-center mr-3">
                                            <x-icons name="check" class="text-primary" width="12" height="12" />
                                        </span>
                                        <span>{{ __('Chatgpt') }}</span>
                                    </li>
                                @else
                                   <li class="flex items-center text-sm text-red-500">
                                        <span class="flex-shrink-0 h-5 w-5 rounded-full bg-muted/50 flex items-center justify-center mr-3">
                                            <x-icons name="x" class="text-muted-foreground" width="12" height="12" />
                                        </span>
                                        <span class="text-muted-foreground">{{ __('Chatgpt') }}</span>
                                    </li>
                                @endif
                            </ul>
                        </div>

                        <div class="grid grid-cols-2 gap-2.5 mb-5">
                            <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-800 dark:to-gray-700 rounded-xl p-2.5 transition-colors">
                                <div class="text-xs text-muted-foreground uppercase tracking-wider">{{ __('Products') }}</div>
                                @if ($plan->max_products == '-1')
                                    <div class="font-medium mt-0.5">{{ __('Unlimited') }}</div>
                                @else
                                    <div class="font-medium mt-0.5">{{ $plan->max_products }}</div>
                                @endif
                            </div>
                            <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-800 dark:to-gray-700 rounded-xl p-2.5 transition-colors">
                                <div class="text-xs text-muted-foreground uppercase tracking-wider">{{ __('Stores') }}</div>
                                @if ($plan->max_stores == '-1')
                                    <div class="font-medium mt-0.5">{{ __('Unlimited') }}</div>
                                @else
                                    <div class="font-medium mt-0.5">{{ $plan->max_stores }}</div>
                                @endif
                            </div>
                            <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-800 dark:to-gray-700 rounded-xl p-2.5 transition-colors">
                                <div class="text-xs text-muted-foreground uppercase tracking-wider">{{ __('Users') }}</div>
                                @if ($plan->max_users == '-1')
                                    <div class="font-medium mt-0.5">{{ __('Unlimited') }}</div>
                                @else
                                    <div class="font-medium mt-0.5">{{ $plan->max_users }}</div>
                                @endif
                            </div>
                            <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-800 dark:to-gray-700 rounded-xl p-2.5 transition-colors">
                                <div class="text-xs text-muted-foreground uppercase tracking-wider">{{ __('Storage Limit') }}</div>
                                @if ($plan->storage_limit == '-1')
                                    <div class="font-medium mt-0.5">{{ __('Unlimited') }}</div>
                                @else
                                    <div class="font-medium mt-0.5">{{ $plan->storage_limit }}</div>
                                @endif
                            </div>
                        </div>

                        <div class="flex gap-2 justify-center">
                            @can('Edit Plans')
                                <x-button.index variant="outline" size="sm" class="flex-1" x-data @click="$dispatch('edit-plan', {{ json_encode([
                                    'url' => route('plans.update', $plan->id),
                                    'plan' => $plan,
                                    'arrDuration' => $arrDuration,
                                    'settings' => $settings,
                                    'admin_payments_setting' => $admin_payments_setting,
                                    'templateName' => $templateName,
                                    'currantLang' => $currantLang]) }})">
                                    <x-icons name="edit" class="mr-1" width="14" height="14" />
                                    {{ __('Edit') }}
                                </x-button.index>
                            
                                @if($plan->id != 1)
                                    <x-button.index type="button" variant="destructive" size="sm" class="flex-1" x-data @click="$dispatch('delete-plan', {{ json_encode(['url' => route('plans.destroy', $plan->id),
                                    'plan' => $plan]) }})">
                                        <x-icons name="delete" class="mr-1" width="14" height="14" />
                                        {{ __('Delete') }}
                                    </x-button.index>
                                @endif
                            @endcan
                        
                            @if (\Auth::user()->type != 'super admin')
                                @if($plan->price <= 0)
                                    <div class="grid grid-cols-1 items-center">
                                        <p class="server-plan font-medium text-center my-2">
                                            {{ __('Lifetime') }}
                                        </p>
                                    </div>
                                @elseif(\Auth::user()->trial_plan == $plan->id && \Auth::user()->trial_expire_date && date('Y-m-d') < \Auth::user()->trial_expire_date)
                                    <div class="grid grid-cols-1 items-center">
                                        <p class="display-total-time font-medium mb-0">
                                            {{ __('Plan Trial Expired : ') }}
                                            {{ !empty(\Auth::user()->trial_expire_date) ? \Auth::user()->dateFormat(\Auth::user()->trial_expire_date) : 'lifetime' }}
                                        </p>
                                    </div>
                                @elseif (\Auth::user()->plan == $plan->id && date('Y-m-d') < \Auth::user()->plan_expire_date && \Auth::user()->is_trial_done != 1)
                                    <h5 class="font-medium my-4">
                                        {{ __('Expired : ') }}
                                        {{ \Auth::user()->plan_expire_date? \App\Models\Utility::dateFormat(\Auth::user()->plan_expire_date): __('Lifetime') }}
                                    </h5>
                                @elseif(\Auth::user()->plan == $plan->id && !empty(\Auth::user()->plan_expire_date) && \Auth::user()->plan_expire_date < date('Y-m-d'))
                                    <div class="grid grid-cols-1 items-center">
                                        <p class="server-plan font-medium text-center mx-sm-5">
                                            {{ __('Expired') }}
                                        </p>
                                    </div>
                                @elseif(\Auth::user()->plan == $plan->id && $plan->duration == 'Lifetime')
                                    <h5 class="font-medium my-2">
                                        {{ __('Expired : ') }}
                                        {{ __('Lifetime') }}
                                    </h5>

                                @else
                                    @if (
                                        $plan->price > 0 &&
                                            \Auth::user()->trial_plan == 0 &&
                                            \Auth::user()->plan != $plan->id && $plan->trial != 'off' && $plan->trial_days != 0)
                                        <div class="{{ $plan->id == 1 ? 'col-auto' : 'col-auto' }} px-0">
                                            <x-tooltip.index>
                                                <x-tooltip.trigger>
                                                    <a href="{{ route('plan.trial', \Illuminate\Support\Facades\Crypt::encrypt($plan->id)) }}">
                                                        <x-button.index size="lg" class="flex-1">
                                                            {{ __('Free Trial') }}
                                                            <x-icons name="arrow-right" class="mr-1" width="14" height="14" />
                                                        </x-button.index>
                                                    </a>
                                                </x-tooltip.trigger>
                                                <x-tooltip.content>
                                                    {{ __('Free Trial') }}
                                                </x-tooltip.content>
                                            </x-tooltip.index>
                                        </div>
                                        <div class="{{ $plan->id == 1 ? 'col-auto' : 'col-auto' }} p-0">
                                            <x-tooltip.index>
                                                <x-tooltip.trigger>
                                                    <a href="{{ route('stripe', \Illuminate\Support\Facades\Crypt::encrypt($plan->id)) }}">
                                                        <x-button.index size="lg" class="flex-1">
                                                            {{ __('Subscribe') }}
                                                            <x-icons name="arrow-right" class="mr-1" width="14" height="14" />
                                                        </x-button.index>
                                                    </a>
                                                </x-tooltip.trigger>
                                                <x-tooltip.content>
                                                    {{ __('Subscribe') }}
                                                </x-tooltip.content>
                                            </x-tooltip.index>
                                        </div>
                                    @else
                                        <div class="{{ $plan->id == 1 ? 'col-auto' : 'col-auto' }} p-0">
                                            <x-tooltip.index>
                                                <x-tooltip.trigger>
                                                    <a href="{{ route('stripe', \Illuminate\Support\Facades\Crypt::encrypt($plan->id)) }}">
                                                        <x-button.index size="lg" class="flex-1">
                                                            {{ __('Subscribe') }}
                                                            <x-icons name="arrow-right" class="mr-1" width="14" height="14" />
                                                        </x-button.index>
                                                    </a>
                                                </x-tooltip.trigger>
                                                <x-tooltip.content>
                                                    {{ __('Subscribe') }}
                                                </x-tooltip.content>
                                            </x-tooltip.index>
                                        </div>
                                    @endif

                                @endif
                            @endif
                            @if (\Auth::user()->type != 'super admin' && \Auth::user()->plan != $plan->id)
                                @if ($plan->id != 1)
                                    @if (\Auth::user()->requested_plan != $plan->id)
                                        <div class="col-auto px-0">
                                            <x-tooltip.index>
                                                <x-tooltip.trigger>
                                                    <a href="{{ route('send.request',[\Illuminate\Support\Facades\Crypt::encrypt($plan->id)]) }}">
                                                        <x-button.index type="button" size="lg" class="flex-1">
                                                            <x-icons name="arrow-corner-up-right" width="14" height="14" />
                                                        </x-button.index>
                                                    </a>
                                                </x-tooltip.trigger>
                                                <x-tooltip.content>
                                                    {{ __('Send Request') }}
                                                </x-tooltip.content>
                                            </x-tooltip.index>
                                        </div>
                                    @else
                                        <div class="col-auto px-0">
                                            <x-tooltip.index>
                                                <x-tooltip.trigger>
                                                    <a href="{{  route('request.cancel',\Auth::user()->id) }} }}" data-title="{{ __('Cancel Request') }}">
                                                        <x-button.index type="button" variant="destructive" size="lg" class="flex-1">
                                                            <x-icons name="x" width="14" height="14" />
                                                        </x-button.index>
                                                    </a>
                                                </x-tooltip.trigger>
                                                <x-tooltip.content>
                                                    {{ __('Cancel Request') }}
                                                </x-tooltip.content>
                                            </x-tooltip.index>
                                        </div>
                                    @endif
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @can('Edit Plans')
        <!-- Edit Plan Modal -->
        <div x-data="{ 
                open: false,
                url: '',
                plan: null,
                arrDuration: [],
                settings: {},
                admin_payments_setting: {},
                templateName: '',
                currantLang: '',
                init() {
                    window.addEventListener('edit-plan', (e) => {
                        this.url = e.detail.url;
                        this.plan = e.detail.plan;
                        this.arrDuration = e.detail.arrDuration;
                        this.settings = e.detail.settings;
                        this.admin_payments_setting = e.detail.admin_payments_setting;
                        this.templateName = e.detail.templateName;
                        this.currantLang = e.detail.currantLang;
                        this.open = true;
                        $dispatch('dialog-change', { open: true });
                    });
                }
            }" x-show="open" x-cloak class="fixed inset-0 z-[10000] flex items-center justify-center" @keydown.escape.window="open = false">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-black/50 z-[9999]" style="position: fixed !important; top: 0 !important; right: 0 !important; bottom: 0 !important; left: 0 !important;" @click="open = false; $dispatch('dialog-change', { open: false })"></div>
            
            <!-- Modal -->
            <div class="bg-white dark:bg-gray-900 rounded-lg shadow-lg w-full max-w-[calc(100%-2rem)] sm:max-w-xl mx-4 z-[10001] relative" @click.outside="open = false; $dispatch('dialog-change', { open: false })">
                <!-- Close Button -->
                <button @click="open = false; $dispatch('dialog-change', { open: false })" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                    <x-icons name="x" class="h-4 w-4" />
                    <span class="sr-only">{{ __('Close') }}</span>
                </button>
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-1" x-text="'Edit Plan: ' + (plan ? plan.name : '')"></h3>
                    <p class="text-sm text-muted-foreground mb-4">{{ __('Make changes to the plan details below.') }}</p>
                    <template x-if="plan">
                        <div class="main-form-data">
                            @if(!empty($settings['chatgpt_key']))
                                <div class="grid grid-cols-1 gap-6">
                                    <div class="grid grid-cols-1 items-center gap-4">
                                        <div class="flex justify-end">
                                            @php
                                                $modalId = \Illuminate\Support\Str::uuid(); 
                                            @endphp
                                            <x-dialog>
                                                <x-dialog.trigger>
                                                    <x-tooltip.index>
                                                        <x-tooltip.trigger>
                                                            <x-button.index type="button" class="generate_data" data-modal-id="{{ $modalId }}">
                                                                <x-icons name="ai" class="mr-2" width="14" height="14" />
                                                                {{ __('Generate with AI') }}
                                                            </x-button.index>
                                                        </x-tooltip.trigger>
                                                        <x-tooltip.content>
                                                            {{ __('Generate with AI') }}
                                                        </x-tooltip.content>
                                                    </x-tooltip.index>
                                                </x-dialog.trigger>
                                                @component('generate', ['currantLang' => $currantLang, 'templateName' => $templateName, 'modalId' => $modalId])
                                                @endcomponent
                                            </x-dialog>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            <x-form.index x-bind:action="url" method="PUT" enctype="multipart/form-data" class="needs-validation" novalidate>
                                <div class="grid gap-4 {{ !empty($settings['chatgpt_key']) ? : 'py-4' }} trial-wrapper">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div class="grid grid-cols-1">
                                            <div>
                                                <x-label for="name" class="block text-sm font-medium mb-1.5">{{ __('Name') }} <x-required></x-required></x-label>
                                                <x-input.input type="text" name="name" id="name" x-model="plan.name" placeholder="{{ __('Enter Name') }}" class="w-full" required />
                                            </div>
                                        </div>
                        
                                        <div class="grid grid-cols-1 items-center" x-show="plan.id !== 1">
                                            <x-label for="price" class="block text-sm font-medium mb-1.5">{{ __('Price') }} <x-required></x-required></x-label>
                                            <x-input.input type="number" name="price" id="price" x-model="plan.price" placeholder="{{ __('Enter Price') }}" min="0" step="0.01" class="w-full" required />
                                        </div>
                        
                                        <div class="grid grid-cols-1" x-show="plan.id !== 1">
                                            <div>
                                                <x-label for="duration" class="block text-sm font-medium mb-1.5">{{ __('Duration') }} <x-required></x-required></x-label>
                                                <select name="duration" id="duration" x-model="plan.duration" class="h-9 text-sm border-input data-[placeholder]:text-muted-foreground [&_svg:not([class*=\'text-\'])]:text-muted-foreground focus-visible:border-ring focus-visible:ring-ring/50 aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive dark:bg-input/30 dark:hover:bg-input/50 flex w-full items-center justify-between gap-2 rounded-md border bg-transparent px-3 py-2 text-sm whitespace-nowrap shadow-xs transition-[color,box-shadow] outline-none focus-visible:ring-[3px] disabled:cursor-not-allowed disabled:opacity-50" required>
                                                    @foreach ($arrDuration as $key => $duration)
                                                        <option value="{{ $key }}">{{ $duration }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <x-input.input type="hidden" name="duration" id="duration" value="Lifetime" x-show="plan.id == 1"></x-input.input>

                                        <div class="grid grid-cols-1 items-center">
                                            <x-label for="max_stores" class="block text-sm font-medium mb-1.5">{{ __('Maximum Store') }} <x-required></x-required></x-label>
                                            <x-input.input type="number" name="max_stores" id="max_stores" x-model="plan.max_stores" placeholder="{{ __('Enter Max Store') }}" class="w-full" required />
                                            <span><small>{{ __("Note: '-1' for Unlimited") }}</small></span>
                                        </div>
                        
                                        <div class="grid grid-cols-1 items-center">
                                            <x-label for="max_products" class="block text-sm font-medium mb-1.5">{{ __('Maximum Products Per Store') }} <x-required></x-required></x-label>
                                            <x-input.input type="number" name="max_products" id="max_products" x-model="plan.max_products" placeholder="{{ __('Enter Max Products') }}" class="w-full" required />
                                            <span><small>{{ __("Note: '-1' for Unlimited") }}</small></span>
                                        </div>
                        
                                        <div class="grid grid-cols-1 items-center">
                                            <x-label for="max_users" class="block text-sm font-medium mb-1.5">{{ __('Maximum Users Per Store') }} <x-required></x-required></x-label>
                                            <x-input.input type="number" name="max_users" id="max_users" x-model="plan.max_users" placeholder="{{ __('Enter Max Users') }}" class="w-full" required />
                                            <span><small>{{ __("Note: '-1' for Unlimited") }}</small></span>
                                        </div>
                        
                                        <div class="grid grid-cols-1 items-center">
                                            <x-label for="storage_limit" class="block text-sm font-medium mb-1.5">{{ __('Storage Limit') }} <x-required></x-required></x-label>
                                            <x-input.input type="number" name="storage_limit" id="storage_limit" x-model="plan.storage_limit" placeholder="{{ __('Enter Storage Limit') }}" class="w-full" required />
                                            {{-- <span class="input-group-text bg-transparent">{{__('MB')}}</span> --}}
                                            <span><small>{{ __("Note: '-1' for Unlimited") }}</small></span>
                                        </div>
                                        <div class="grid grid-cols-1 items-center">
                                        </div>
                        
                                        <div class="flex items-between gap-2">
                                            <x-switch name="enable_custdomain" id="enable_custdomain" x-model="plan.enable_custdomain" x-bind:checked="plan.enable_custdomain === 'on'" class="" />
                                            <x-label for="enable_custdomain" class="block text-sm font-medium mb-1.5">{{ __('Enable Domain') }}</x-label>
                                        </div>
                                        <div class="flex items-between gap-2">
                                            <x-switch name="enable_custsubdomain" id="enable_custsubdomain" x-model="plan.enable_custsubdomain" x-bind:checked="plan.enable_custsubdomain === 'on'" class="" />
                                            <x-label for="enable_custsubdomain" class="block text-sm font-medium mb-1.5">{{ __('Enable Sub Domain') }}</x-label>
                                        </div>
                                        <div class="flex items-between gap-2">
                                            <x-switch name="additional_page" id="additional_page" x-model="plan.additional_page" x-bind:checked="plan.additional_page === 'on'" class="" />
                                            <x-label for="additional_page" class="block text-sm font-medium mb-1.5">{{ __('Enable Additional Page') }}</x-label>
                                        </div>
                                        <div class="flex items-between gap-2">
                                            <x-switch name="blog" id="blog" x-model="plan.blog" x-bind:checked="plan.blog === 'on'" class="" />
                                            <x-label for="blog" class="block text-sm font-medium mb-1.5">{{ __('Enable Blog') }}</x-label>
                                        </div>
                                        <div class="flex items-between gap-2">
                                            <x-switch name="shipping_method" id="shipping_method" x-model="plan.shipping_method" x-bind:checked="plan.shipping_method === 'on'" class="" />
                                            <x-label for="shipping_method" class="block text-sm font-medium mb-1.5">{{ __('Enable Shipping Method') }}</x-label>
                                        </div>
                                        <div class="flex items-between gap-2">
                                            <x-switch name="pwa_store" id="pwa_store" x-model="plan.pwa_store" x-bind:checked="plan.pwa_store === 'on'" class="" />
                                            <x-label for="pwa_store" class="block text-sm font-medium mb-1.5">{{ __('Progressive Web App (PWA)') }}</x-label>
                                        </div>
                                        <div class="flex items-between gap-2">
                                            <x-switch name="enable_chatgpt" id="enable_chatgpt" x-model="plan.enable_chatgpt" x-bind:checked="plan.enable_chatgpt === 'on'" class="" />
                                            <x-label for="enable_chatgpt" class="block text-sm font-medium mb-1.5">{{ __('Enable Chatgpt') }}</x-label>
                                        </div>
                                        <div class="flex items-between gap-2" x-show="plan.id !== 1">
                                            <x-switch name="trial" id="trial" x-model="plan.trial" x-bind:checked="plan.trial === 'on'" class="" />
                                            <x-label for="trial" class="block text-sm font-medium mb-1.5">{{ __('Trial is enable(on/off)') }}</x-label>
                                        </div>
                        
                                    </div>
                                    <div class="grid grid-cols-1 items-center hidden plan_div"> {{-- {{ $plan->trial == 'on' ? '' : 'hidden' }}  --}}
                                        <x-label for="trial_days" class="block text-sm font-medium mb-1.5">{{ __('Trial Days') }} <x-required></x-required></x-label>
                                        <x-input.input type="number" name="trial_days" id="trial_days" x-model="plan.trial_days" placeholder="{{ __('Enter Trial days') }}" class="w-full" min="1" step="1" />
                                    </div>
                                    <div class="grid grid-cols-1 items-center">
                                        <x-label for="description" class="block text-sm font-medium mb-1.5">{{ __('Description') }}</x-label>
                                        <x-textarea.textarea name="description" id="description" x-model="plan.description" rows="3" class="w-full" placeholder="{{ __('Enter Description') }}"></x-textarea.textarea>
                                    </div>
                                </div>
                                
                                <x-dialog.footer>
                                    <x-button.index type="button" @click="open = false; $dispatch('dialog-change', { open: false })" variant="outline">{{ __('Cancel') }}</x-button.index>
                                    <x-button.index type="submit">
                                        {{ __('Update') }}
                                    </x-button.index>
                                </x-dialog.footer>
                            </x-form.index>
                        </div>
                    </template>
                </div>
            </div>
        </div>
        
        <!-- Delete Plan Confirmation Modal -->
        <div x-data="{ 
                open: false,
                url: '',
                plan: null,
                init() {
                    window.addEventListener('delete-plan', (e) => {
                        this.url = e.detail.url;
                        this.plan = e.detail.plan;
                        this.open = true;
                        $dispatch('dialog-change', { open: true });
                    });
                }
            }" x-show="open" x-cloak class="fixed inset-0 z-[10000] flex items-center justify-center" @keydown.escape.window="open = false">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-black/50 z-[9999]" style="position: fixed !important; top: 0 !important; right: 0 !important; bottom: 0 !important; left: 0 !important;" @click="open = false; $dispatch('dialog-change', { open: false })"></div>
            
            <!-- Modal -->
            <div class="bg-white dark:bg-gray-900 rounded-lg shadow-lg w-full max-w-md mx-4 z-[10001] relative" @click.outside="open = false; $dispatch('dialog-change', { open: false })">
                <!-- Close Button -->
                <button @click="open = false; $dispatch('dialog-change', { open: false })" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                    <x-icons name="x" class="h-4 w-4" />
                    <span class="sr-only">{{ __('Close') }}</span>
                </button>
                
                <div class="p-6">
                    <h3 class="text-lg font-semibold">{{ __('Confirm Deletion') }}</h3>
                    <p class="text-sm text-muted-foreground mt-2 mb-4">{{ __('Are you sure you want to delete this item? This action cannot be undone.') }}</p>
                    
                    <div class="flex justify-end space-x-2">
                        <x-button variant="outline" @click="open = false; $dispatch('dialog-change', { open: false })">{{ __('Cancel') }}</x-button>
                        <form x-bind:action="url" method="POST" action="#">
                            @csrf
                            @method('DELETE')
                            <x-button type="submit" variant="destructive">{{ __('Yes, Delete') }}</x-button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endcan
    
    <div class="bg-card border rounded-lg p-6 shadow-sm">
        <h2 class="text-2xl font-semibold mb-6">{{ __('Plan order History') }}</h2>
        <x-table :data="$orders" :columns="$columns" :pagination="$orders" />
    </div>

@endsection

@push('script-page')
    <script>
        $(document).on("click", ".is_active", function() {

            var id = $(this).attr('data-id');
            let is_active = $(this).attr('data-state') === 'checked' ? 1 : 0;

            $.ajax({
                url: '{{ route('plan.enable') }}',
                type: 'POST',
                data: {
                    "is_active": is_active,
                    "id": id,
                    "_token": "{{ csrf_token() }}",
                },
                success: function(data) {
                    if (data.success) {
                        show_toastr('Success', data.success, 'success');
                    } else {
                        show_toastr('Error', data.error, 'error');
                    }
                }
            });
        });
    </script>
    <script>
        $(document).on('click', '#trial', function () {
        let wrapper = $(this).closest('.trial-wrapper');
    
        setTimeout(function () {
            let isEnabled = wrapper.find('input[name="trial"]').val() === 'on';
    
            if (isEnabled) {
                wrapper.find('.plan_div').removeClass('hidden');
                wrapper.find('.trial_days').attr("required", true);
            } else {
                wrapper.find('.plan_div').addClass('hidden');
                wrapper.find('.trial_days').removeAttr("required");
            }
        }, 10);
    });
    </script>
@endpush
