@props([
    'class' => '',
    'autoplay' => false,
    'interval' => 5000,
    'loop' => true,
])

<div 
    x-data="{ 
        activeSlide: 0,
        totalSlides: 0,
        autoplayInterval: null,
        init() {
            this.totalSlides = this.$el.querySelectorAll('[role=\'group\']').length;
            if ({{ $autoplay ? 'true' : 'false' }}) {
                this.startAutoplay();
            }
            
            this.$watch('activeSlide', (value) => {
                this.$dispatch('carousel-change', { index: value });
            });
        },
        next() {
            if (this.activeSlide < this.totalSlides - 1) {
                this.activeSlide++;
            } else if ({{ $loop ? 'true' : 'false' }}) {
                this.activeSlide = 0;
            }
        },
        prev() {
            if (this.activeSlide > 0) {
                this.activeSlide--;
            } else if ({{ $loop ? 'true' : 'false' }}) {
                this.activeSlide = this.totalSlides - 1;
            }
        },
        goToSlide(index) {
            if (index >= 0 && index < this.totalSlides) {
                this.activeSlide = index;
            }
        },
        startAutoplay() {
            this.autoplayInterval = setInterval(() => {
                this.next();
            }, {{ $interval }});
        },
        stopAutoplay() {
            if (this.autoplayInterval) {
                clearInterval(this.autoplayInterval);
                this.autoplayInterval = null;
            }
        },
        pauseAutoplay() {
            this.stopAutoplay();
        },
        resumeAutoplay() {
            if ({{ $autoplay ? 'true' : 'false' }}) {
                this.startAutoplay();
            }
        }
    }"
    @mouseenter="pauseAutoplay()"
    @mouseleave="resumeAutoplay()"
    @touchstart="pauseAutoplay()"
    @touchend="resumeAutoplay()"
    {{ $attributes->merge(['class' => 'relative w-full overflow-hidden ' . $class]) }}
    role="region"
    aria-roledescription="carousel"
>
    <div class="flex transition-transform duration-500 ease-in-out" :style="{ transform: `translateX(-${activeSlide * 100}%)` }">
        {{ $slot }}
    </div>
    
    {{ $controls ?? '' }}
</div>