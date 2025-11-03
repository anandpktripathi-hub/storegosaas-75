@props(['testimonial'])

<x-radio.index name="rate" id="rate" value="{{ $testimonial->ratting }}">
    <x-radio.star value="1" maxStars="5" color="yellow" readonly></x-radio.star>
</x-radio.index>
