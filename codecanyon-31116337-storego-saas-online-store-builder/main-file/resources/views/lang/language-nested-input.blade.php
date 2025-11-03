@php
    $currentPath = $path;
    $inputName = 'message';
    foreach ($currentPath as $segment) {
        $inputName .= "[$segment]";
    }
@endphp

@if(is_array($value))
    @foreach($value as $subKey => $subValue)
        @include('lang.language-nested-input', ['path' => array_merge($currentPath, [$subKey]), 'value' => $subValue])
    @endforeach
@else
    <div>
        <x-label class="break-words mb-1" for="{{ implode('_', $currentPath) }}">
            {{ implode('.', $currentPath) }}
        </x-label>
        <x-input.input type="text" id="{{ implode('_', $currentPath) }}" name="{{ $inputName }}" value="{{ $value }}" />
    </div>
@endif