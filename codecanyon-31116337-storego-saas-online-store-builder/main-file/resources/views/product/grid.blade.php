@extends('layouts-1.admin')

@php
    $pageTitle = __('Products');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => '/', 'active' => false],
        ['title' => __('Products'), 'active' => true],
    ];

    $coverImagePath = \App\Models\Utility::get_file('uploads/is_cover_image/');
@endphp

@section('page-buttons')
    <x-tooltip.index>
        <x-tooltip.trigger>
            <a href="{{ route('product.export') }}">
                <x-button.index class="flex-1">
                    <x-icons name="export" class="" width="14" height="14" />
                </x-button.index>
            </a>
        </x-tooltip.trigger>
        <x-tooltip.content>
            {{ __('Export') }}
        </x-tooltip.content>
    </x-tooltip.index>

    @can('Create Products')
        <x-dialog>
            <x-dialog.trigger>
                <x-tooltip.index>
                    <x-tooltip.trigger>
                        <x-button.index class="flex-1">
                            <x-icons name="import" class="" width="14" height="14" />
                        </x-button.index>
                    </x-tooltip.trigger>
                    <x-tooltip.content>
                        {{ __('Import') }}
                    </x-tooltip.content>
                </x-tooltip.index>
            </x-dialog.trigger>
            @component('product.import', [])
            @endcomponent
        </x-dialog>
    @endcan

    <x-tooltip.index>
        <x-tooltip.trigger>
            <a href="{{ route('product.index') }}">
                <x-button.index class="flex-1">
                    <x-icons name="list-view" class="" width="14" height="14" />
                </x-button.index>
            </a>
        </x-tooltip.trigger>
        <x-tooltip.content>
            {{ __('List View') }}
        </x-tooltip.content>
    </x-tooltip.index>
    
    @can('Create Products')
        <x-tooltip.index>
            <x-tooltip.trigger>
                <a href="{{ route('product.create') }}">
                    <x-button.index class="flex-1">
                        <x-icons name="plus" class="" width="14" height="14" />
                    </x-button.index>
                </a>
            </x-tooltip.trigger>
            <x-tooltip.content>
                {{ __('Create') }}
            </x-tooltip.content>
        </x-tooltip.index>
    @endcan
@endsection

@section('content')
<main class="flex-1">
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-4">
        @foreach ($products as $product)
            <x-card class="!gap-2 p-3 h-full flex flex-col justify-between">
                <div class="flex justify-end mb-2">
                    @if($product->is_active == 1)
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="p-1.5 rounded-md hover:bg-muted focus:outline-none">
                                <x-icons name="more-vertical" class="w-4 h-4" />
                            </button>

                            <div
                                x-show="open"
                                @click.outside="open = false"
                                x-transition
                                class="absolute right-0 mt-2 w-44 z-50 bg-white rounded-md border shadow-lg py-1 text-sm text-gray-700"
                            >
                                @can('Show Products')
                                    <a href="{{ route('product.show', $product->id) }}"
                                    class="flex items-center px-4 py-2 hover:bg-gray-100">
                                        <x-icons name="eye" class="w-4 h-4 mr-2" />
                                        {{ __('View') }}
                                    </a>
                                @endcan

                                @can('Edit Products')
                                    <a href="{{ route('product.edit', $product->id) }}"
                                    class="flex items-center px-4 py-2 hover:bg-gray-100">
                                        <x-icons name="pencil" class="w-4 h-4 mr-2" />
                                        {{ __('Edit') }}
                                    </a>
                                @endcan

                                @can('Delete Products')
                                    <x-dialog>
                                        <x-dialog.trigger>
                                            <button type="button" class="flex items-center w-full text-left px-4 py-2 hover:bg-red-50 text-red-600">
                                                <x-icons name="trash" class="w-4 h-4 mr-2 text-red-500" />
                                                {{ __('Delete') }}
                                            </button>
                                        </x-dialog.trigger>
                                        <x-dialog.content>
                                            <x-dialog.header>
                                                <x-dialog.title>{{ __('Confirm Deletion') }}</x-dialog.title>
                                            </x-dialog.header>
                                            <div class="py-4">
                                                {{ __('Are you sure you want to delete this product? This action cannot be undone.') }}
                                            </div>
                                            <x-dialog.footer>
                                                <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
                                                <form method="POST" action="{{ route('product.destroy', $product->id) }}" id="delete-form-{{ $product->id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <x-button.index type="submit" variant="destructive">{{ __('Yes, Delete') }}</x-button.index>
                                                </form>
                                            </x-dialog.footer>
                                        </x-dialog.content>
                                    </x-dialog>
                                @endcan
                            </div>
                        </div>
                    @else
                        <x-tooltip>
                            <x-tooltip.trigger>
                                <x-button.index type="button" variant="outline" size="sm">
                                    <x-icons name="lock" class="w-3.5 h-3.5" />
                                </x-button.index>
                            </x-tooltip.trigger>
                            <x-tooltip.content>
                                {{ __('Lock') }}
                            </x-tooltip.content>
                        </x-tooltip>
                    @endif
                </div>

                <div class="flex justify-center">
                    <x-avatar class="size-20">
                        @if($product->is_cover)
                            <x-avatar.image src="{{ $coverImagePath . '/' . $product->is_cover }}" alt="{{ $product->name }}" />
                        @else
                            <x-avatar.fallback>{{ strtoupper(substr($product->name, 0, 2)) }}</x-avatar.fallback>
                        @endif
                    </x-avatar>
                </div>

                <div class="mt-3 flex flex-col justify-between gap-1 text-center">
                    <h4 class="font-semibold text-lg text-primary">
                        <a href="{{ route('product.show', $product->id) }}">{{ $product->name }}</a>
                    </h4>

                    <p class="text-gray-500 text-md">
                        @if ($product->enable_product_variant == 'on')
                            {{ __('In Variant') }}
                        @else
                            {{ \App\Models\Utility::priceFormat($product->price) }}
                        @endif
                    </p>

                    @if ($product->enable_product_variant != 'on')
                        @php
                            $variant = $product->quantity == 0 ? 'destructive' : 'default';
                            $label   = $product->quantity == 0 ? __('Out of stock') : __('In stock');
                        @endphp
                        <div>
                            <x-badge :variant="$variant" class="py-1">{{ $label }}</x-badge>
                        </div>
                    @endif
                </div>

                <div class="flex justify-center mt-2">
                    <x-radio.index name="rate" id="rate" value="{{ $product->product_rating() }}">
                        <x-radio.star value="1" maxStars="5" color="yellow" size="sm" readonly></x-radio.star>
                    </x-radio.index>
                </div>
            </x-card>
        @endforeach

        @can('Create Products')
            <x-card class="p-6 flex flex-col items-center justify-center border-dashed border-2 border-primary text-center hover:bg-primary/5">
                <a href="{{ route('product.create') }}" class="flex flex-col items-center">
                    <div class="bg-primary p-3 rounded-full text-white">
                        <x-icons name="plus" class="w-6 h-6" />
                    </div>
                    <h6 class="mt-3 font-semibold">{{ __('New Product') }}</h6>
                    <p class="text-sm text-gray-500">{{ __('Click here to add New Product') }}</p>
                </a>
            </x-card>
        @endcan
    </div>
</main>
@endsection
