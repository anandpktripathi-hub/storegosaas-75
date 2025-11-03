@props([
    'value' => '',
    'id' => null,
    'disabled' => false,
    'readonly' => false,
    'class' => '',
    'maxStars' => 5,
    'size' => 'md',
    'color' => 'primary',
])

@php
    $id = $id ?? 'star-radio-' . $value;
    $sizeClasses = [
        'sm' => 'w-4 h-4',
        'md' => 'w-6 h-6',
        'lg' => 'w-8 h-8',
    ];
    $starSize = $sizeClasses[$size] ?? $sizeClasses['md'];
    $colorClasses = [
        'primary' => 'text-primary',
        'warning' => 'text-warning',
        'danger' => 'text-danger',
        'success' => 'text-success',
        'yellow' => 'text-yellow-400',
    ];
    $starColor = $colorClasses[$color] ?? $colorClasses['primary'];
    $starColorEmpty = 'text-gray-300';
@endphp

<div class="flex items-center space-x-1">
    @for ($i = 1; $i <= $maxStars; $i++)
        <button 
            type="button"
            id="{{ $id }}-{{ $i }}"
            @click="!{{ $disabled ? 'true' : 'false' }} && !{{ $readonly ? 'true' : 'false' }} && (selectedValue = '{{ $i }}')"
            class="{{ $starSize }} {{ $disabled ? 'opacity-50 cursor-not-allowed' : ($readonly ? 'cursor-default' : 'cursor-pointer') }} focus:outline-none"
            {{ $disabled ? 'disabled' : '' }}
            aria-label="Rate {{ $i }} out of {{ $maxStars }}"
        >
            <svg 
                xmlns="http://www.w3.org/2000/svg" 
                viewBox="0 0 24 24" 
                fill="currentColor" 
                :class="selectedValue >= {{ $i }} ? '{{ $starColor }}' : '{{ $starColorEmpty }}'"
                class="w-full h-full"
            >
                <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.007 5.404.433c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.433 2.082-5.006z" clip-rule="evenodd" />
            </svg>
        </button>
    @endfor
    @if($slot->isNotEmpty())
        <span class="ml-2 text-sm font-medium {{ $disabled ? 'opacity-50' : '' }}">{{ $slot }}</span>
    @endif
</div>