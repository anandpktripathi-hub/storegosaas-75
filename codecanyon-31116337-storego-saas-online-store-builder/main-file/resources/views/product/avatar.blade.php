@props(['product', 'avatarUrl'])

<div class="flex gap-4">
    <div>
        <x-avatar class="size-9">
            @if($avatarUrl)
                <x-avatar.image src="{{ $avatarUrl }}" alt="{{ $product->name }}" />
            @else
                <x-avatar.fallback>{{ strtoupper(substr($product->name, 0, 2)) }}</x-avatar.fallback>
            @endif
        </x-avatar> 
    </div>
    <div>
        <div>
            <a href="{{ route('product.show', $product->id) }}" class="font-medium">{{ $product->name }}</a>
        </div>
        <div>
            <x-radio.index name="rate" id="rate" value="{{ $product->product_rating() }}">
                <x-radio.star value="1" maxStars="5" color="yellow" size="sm" readonly></x-radio.star>
            </x-radio.index>
        </div>
    </div>
</div>