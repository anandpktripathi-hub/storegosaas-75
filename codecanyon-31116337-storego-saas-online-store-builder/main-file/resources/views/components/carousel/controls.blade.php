@props([
    'class' => '',
    'showArrows' => true,
    'showDots' => true,
])

<div {{ $attributes->merge(['class' => 'absolute bottom-4 left-0 right-0 flex justify-center space-x-2 ' . $class]) }}>
    @if($showArrows)
    <button 
        type="button" 
        @click="prev"
        class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-background/80 hover:bg-background/90"
        aria-label="Previous slide"
        :disabled="activeSlide === 0 && !{{ $loop ?? 'true' ? 'true' : 'false' }}"
        :class="{ 'opacity-50 cursor-not-allowed': activeSlide === 0 && !{{ $loop ?? 'true' ? 'true' : 'false' }} }"
    >
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
            <path d="m15 18-6-6 6-6"/>
        </svg>
    </button>
    @endif
    
    @if($showDots)
    <div class="flex items-center space-x-1">
        <template x-for="(_, index) in Array.from({ length: totalSlides })" :key="index">
            <button 
                type="button"
                @click="goToSlide(index)"
                :class="{ 'bg-foreground': activeSlide === index, 'bg-foreground/20': activeSlide !== index }"
                class="h-2 w-2 rounded-full transition-colors"
                :aria-label="`Go to slide ${index + 1}`"
                :aria-current="activeSlide === index"
            ></button>
        </template>
    </div>
    @endif
    
    @if($showArrows)
    <button 
        type="button" 
        @click="next"
        class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-background/80 hover:bg-background/90"
        aria-label="Next slide"
        :disabled="activeSlide === totalSlides - 1 && !{{ $loop ?? 'true' ? 'true' : 'false' }}"
        :class="{ 'opacity-50 cursor-not-allowed': activeSlide === totalSlides - 1 && !{{ $loop ?? 'true' ? 'true' : 'false' }} }"
    >
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
            <path d="m9 18 6-6-6-6"/>
        </svg>
    </button>
    @endif
</div>