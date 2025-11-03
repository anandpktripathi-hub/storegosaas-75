@extends('layouts-1.admin')

@php
    $pageTitle = __('Product Coupon');
    $breadcrumbs = [
        ['title' => __('Home'), 'url' => 'dashboard', 'active' => false],
        ['title' => __('Product Coupon'), 'active' => true]
    ];
@endphp

@section('page-buttons')
    <x-tooltip.index>
        <x-tooltip.trigger>
            <a href="{{ route('customer.export') }}">
                <x-button.index class="flex-1">
                    <x-icons name="export" class="" width="14" height="14" />
                </x-button.index>
            </a>
        </x-tooltip.trigger>
        <x-tooltip.content>
            {{ __('Export') }}
        </x-tooltip.content>
    </x-tooltip.index>

    @can('Create Product Coupan')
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
            @component('product-coupon.import', [])
            @endcomponent
        </x-dialog>
        
        <x-dialog>
            <x-dialog.trigger>
                <x-tooltip.index>
                    <x-tooltip.trigger>
                        <x-button.index class="flex-1">
                            <x-icons name="plus" class="" width="14" height="14" />
                        </x-button.index>
                    </x-tooltip.trigger>
                    <x-tooltip.content>
                        {{ __('Create') }}
                    </x-tooltip.content>
                </x-tooltip.index>
            </x-dialog.trigger>
            @component('product-coupon.create', ['plan' => $plan, 'templateName' => $templateName, 'currantLang' => $currantLang])
            @endcomponent
        </x-dialog>
    @endcan
@endsection

@section('content')
    <x-table :data="$productcoupons" :columns="$columns" :pagination="$productcoupons" />
@endsection

@push('script-page')
    <script>
        $(document).on('click', '#code-generate', function() {
            var length = 10;
            var result = '';
            var characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
            var charactersLength = characters.length;
            for (var i = 0; i < length; i++) {
                result += characters.charAt(Math.floor(Math.random() * charactersLength));
            }
            $('#auto-code').val(result);
        });
    </script>

    <script>
        // $(document).on('change', '#enable_flat', function() {
        //     if ($(this).is(':checked')) {
        //         $('#pro_flat_discount').attr("required", true);
        //         $('#discount').removeAttr("required");

        //     } else {
        //         $('#discount').attr("required", true);
        //         $('#pro_flat_discount').removeAttr("required");
        //     }
        // });
        $(document).ready(function () {
            function toggleDiscountFields($el, isChecked) {
                const wrapper = $el.closest('.flex').next('.grid');
                const $nonFlat = wrapper.find('.nonflat_discount');
                const $flat = wrapper.find('.flat_discount');

                if (isChecked) {
                    $flat.show().find('#pro_flat_discount').attr('required', true);
                    $nonFlat.hide().find('#discount').removeAttr('required');
                } else {
                    $nonFlat.show().find('#discount').attr('required', true);
                    $flat.hide().find('#pro_flat_discount').removeAttr('required');
                }
            }

            // Handle live switch toggle via Alpine x-switch input event
            $(document).on('input', '.enable_flat', function (e) {
                const $el = $(this);
                const isChecked = e.originalEvent.detail;
                toggleDiscountFields($el, isChecked);
            });

            // Initial setup on page load
            $('.enable_flat').each(function () {
                const $el = $(this);
                const isChecked = $el.attr('aria-checked') === 'true';
                toggleDiscountFields($el, isChecked);
            });
        });
    </script>
@endpush
