@props([
    'id' => 'summernote-' . uniqid(),
    'name' => null,
    'value' => '',
    'label' => null,
    'placeholder' => '',
    'height' => 300,
    'toolbar' => [
        ['style', ['style']],
        ['font', ['bold', 'underline', 'italic', 'clear']],
        ['color', ['color']],
        ['para', ['ul', 'ol', 'paragraph']],
        ['table', ['table']],
        ['insert', ['link', 'picture', 'video']],
        ['view', ['fullscreen', 'codeview', 'help']]
    ],
    'required' => false,
    'disabled' => false,
])

@php
    $nameAttribute = $name ?? $id;
    $toolbarJson = json_encode($toolbar);
@endphp

<div class="summernote-wrapper">
    @if($label)
        <label for="{{ $id }}" class="block text-sm font-medium mb-1.5">
            {{ $label }}
            @if($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif

    <textarea
        id="{{ $id }}"
        name="{{ $nameAttribute }}"
        placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
        {{ $disabled ? 'disabled' : '' }}
        {{ $attributes->merge(['class' => 'hidden']) }}
    >{{ $value }}</textarea>
</div>

@push('css-page')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
@endpush

@push('script-page')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof jQuery !== 'undefined' && jQuery('#{{ $id }}').length) {
            jQuery('#{{ $id }}').summernote({
                placeholder: '{{ $placeholder }}',
                tabsize: 2,
                height: {{ $height }},
                toolbar: {!! $toolbarJson !!},
                callbacks: {
                    onChange: function(contents) {
                        // Trigger change event for form validation
                        const event = new Event('change', { bubbles: true });
                        document.getElementById('{{ $id }}').dispatchEvent(event);
                    }
                }
            });

            @if($disabled)
                jQuery('#{{ $id }}').summernote('disable');
            @endif
        } else {
            console.error('jQuery or Summernote element not found');
        }
    });
</script>
@endpush