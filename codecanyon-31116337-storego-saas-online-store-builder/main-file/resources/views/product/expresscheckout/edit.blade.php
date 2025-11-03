@props(['product', 'product_variant', 'expresscheckout'])

<x-dialog.content size="md">
    <x-dialog.header>
        <x-dialog.title>{{ __('Edit Express Checkout') }}</x-dialog.title>
    </x-dialog.header>

    <x-form.index action="{{ route('expresscheckout.update',$expresscheckout->id) }}" method="PUT" enctype="multipart/form-data" class="needs-validation" novalidate>
        <div class="grid gap-4 py-4">
            @if ($product->enable_product_variant == 'on')
                @foreach ($product_variant as $key => $variant)
                    <div class="grid grid-cols-1 items-center">
                        <x-label for="variant_name" class="block text-sm font-medium mb-1.5">{{ ucfirst($variant->variant_name) }} <x-required></x-required></x-label>
                        @php
                            $selected = array_intersect(explode(' : ',$expresscheckout->variant_name),$variant->variant_options);
                        @endphp
                        <x-select id="choices-multiple-{{$key}}" name="variant_name[]" :value="implode('',$selected)" class="mt-1 block w-full">
                            @foreach ($variant->variant_options as $key => $values)
                                <x-select.option value="{{ $values }}">{{ $values }}</x-select.option>
                            @endforeach
                        </x-select>
                    </div>
                @endforeach
            @endif
            <div class="grid grid-cols-1 items-center">
                <x-label for="quantity" class="block text-sm font-medium mb-1.5">{{ __('Quantity') }} <x-required></x-required></x-label>
                <x-input.input type="number" name="quantity" id="quantity" value="{{ $expresscheckout->quantity }}" placeholder="{{ __('Enter Product Quantity') }}" min="1" class="w-full" required />
            </div>
            <input type="hidden" name="product_id" value="{{ $product->id }}">
        </div>
        
        <x-dialog.footer>
            <x-button.index type="button" @click="open = false" variant="outline">{{ __('Cancel') }}</x-button.index>
            <x-button.index type="submit">
                {{ __('Generate URL') }}
            </x-button.index>
        </x-dialog.footer>
    </x-form.index>
</x-dialog.content>

{{-- {{ Form::open(['route' => ['expresscheckout.update',$expresscheckout->id], 'method' => 'post', 'class'=>'needs-validation', 'novalidate']) }}
    <div class="row">
        @if ($product->enable_product_variant == 'on')
        @foreach ($product_variant_names as $key => $variant)
                <div class="col-sm-6 mb-4 mb-sm-0">
                    <div class="form-group">
                        <span class="d-block h6 mb-0">
                            <th>
                                <label for="" class="form-label"> {{ ucfirst($variant->variant_name) }}</label><x-required></x-required>
                            </th>
                            <select name="variant_name[]" id='choices-multiple-{{$key}}'  class="form-control" required>
                                <option value="">{{ __('Select')  }}</option>

                                @foreach ($variant->variant_options as $key => $values)
                                @php
                                    $selected = array_intersect(explode(' : ',$expresscheckout->variant_name),$variant->variant_options);
                                @endphp
                                    <option value="{{$values}}" @if(implode('',$selected) == $values) selected  @endif>{{$values}}</option>
                                @endforeach
                            </select>
                        </span>
                    </div>
                </div>
            @endforeach
        @endif
        <div class="{{ $product->enable_product_variant == 'on' ? 'col-sm-6 mb-4 mb-sm-0' : 'col-12' }}">
            <div class="form-group">
                {{ Form::label('quantity',__('Quantity'),['class'=>'form-label']) }}<x-required></x-required>
                {{ Form::number('quantity', $expresscheckout->quantity, ['class' => 'form-control', 'min' => 1, 'placeholder'=>__('Enter product Quantity') , 'required']) }}
            </div>
            <input type="hidden" name="product_id" value="{{ $product->id }}">
        </div>
    </div>
    <div class="row">
        <div class="d-flex justify-content-end">
            <button class="btn btn-primary">{{ __('Generate URL') }}</button>
        </div>
    </div>
{{ Form::close() }} --}}
