@props([
    'name' => 'date',
    'value' => '',
    'placeholder' => 'Pick a date',
    'format' => 'YYYY-MM-DD',
    'class' => '',
    'disabled' => false,
])

<div
    x-data="{
        open: false,
        selectedDate: @js($value),
        currentMonth: null,
        currentYear: null,
        disabled: {{ $disabled ? 'true' : 'false' }},
        format: @js($format),
        
        init() {
            if (this.selectedDate) {
                const date = new Date(this.selectedDate);
                this.currentMonth = date.getMonth();
                this.currentYear = date.getFullYear();
            } else {
                const now = new Date();
                this.currentMonth = now.getMonth();
                this.currentYear = now.getFullYear();
            }
        },
        
        toggleCalendar() {
            if (this.disabled) return;
            this.open = !this.open;
        },
        
        closeCalendar() {
            this.open = false;
        },
        
        nextMonth() {
            if (this.currentMonth === 11) {
                this.currentMonth = 0;
                this.currentYear++;
            } else {
                this.currentMonth++;
            }
        },
        
        prevMonth() {
            if (this.currentMonth === 0) {
                this.currentMonth = 11;
                this.currentYear--;
            } else {
                this.currentMonth--;
            }
        },
        
        getDaysInMonth(year, month) {
            return new Date(year, month + 1, 0).getDate();
        },
        
        getFirstDayOfMonth(year, month) {
            return new Date(year, month, 1).getDay();
        },
        
        isToday(year, month, day) {
            const today = new Date();
            return year === today.getFullYear() && month === today.getMonth() && day === today.getDate();
        },
        
        isSelected(year, month, day) {
            if (!this.selectedDate) return false;
            const date = new Date(this.selectedDate);
            return year === date.getFullYear() && month === date.getMonth() && day === date.getDate();
        },
        
        selectDate(year, month, day) {
            const date = new Date(year, month, day);
            this.selectedDate = this.formatDate(date);
            this.closeCalendar();
            this.$dispatch('input', this.selectedDate);
        },
        
        formatDate(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        },
        
        displayDate() {
            if (!this.selectedDate) return '';
            
            const date = new Date(this.selectedDate);
            
            if (this.format === 'MM/DD/YYYY') {
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const day = String(date.getDate()).padStart(2, '0');
                const year = date.getFullYear();
                return `${month}/${day}/${year}`;
            } else {
                const options = { year: 'numeric', month: 'long', day: 'numeric' };
                return date.toLocaleDateString(undefined, options);
            }
        },
        
        monthName() {
            const date = new Date(this.currentYear, this.currentMonth, 1);
            return date.toLocaleString('default', { month: 'long' });
        },
        
        buildCalendar() {
            const daysInMonth = this.getDaysInMonth(this.currentYear, this.currentMonth);
            const firstDay = this.getFirstDayOfMonth(this.currentYear, this.currentMonth);
            
            let days = [];
            
            // Add empty cells for days before the first day of the month
            for (let i = 0; i < firstDay; i++) {
                days.push({ day: null, isCurrentMonth: false });
            }
            
            // Add days of the current month
            for (let i = 1; i <= daysInMonth; i++) {
                days.push({
                    day: i,
                    isCurrentMonth: true,
                    isToday: this.isToday(this.currentYear, this.currentMonth, i),
                    isSelected: this.isSelected(this.currentYear, this.currentMonth, i)
                });
            }
            
            // Group days into weeks
            let weeks = [];
            let week = [];
            
            days.forEach((day, index) => {
                week.push(day);
                if ((index + 1) % 7 === 0 || index === days.length - 1) {
                    weeks.push(week);
                    week = [];
                }
            });
            
            return weeks;
        }
    }"
    @click.away="closeCalendar"
    @keydown.escape="closeCalendar"
    {{ $attributes->merge(['class' => 'relative ' . $class]) }}
>
    <input type="hidden" name="{{ $name }}" x-model="selectedDate">
    
    <button
        type="button"
        @click="toggleCalendar"
        :disabled="disabled"
        class="flex h-10 w-full items-center justify-between rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
    >
        <span x-text="displayDate() || '{{ $placeholder }}'"></span>
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 opacity-50">
            <rect width="18" height="18" x="3" y="4" rx="2" ry="2"></rect>
            <line x1="16" x2="16" y1="2" y2="6"></line>
            <line x1="8" x2="8" y1="2" y2="6"></line>
            <line x1="3" x2="21" y1="10" y2="10"></line>
        </svg>
    </button>
    
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute z-50 mt-2 w-full rounded-md border bg-popover p-3 text-popover-foreground shadow-md"
        style="display: none;"
    >
        <div class="flex items-center justify-between">
            <button 
                type="button" 
                @click="prevMonth"
                class="inline-flex items-center justify-center rounded-md p-1 text-muted-foreground hover:bg-accent hover:text-accent-foreground"
            >
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                    <path d="m15 18-6-6 6-6"/>
                </svg>
            </button>
            
            <div class="text-sm font-medium">
                <span x-text="monthName()"></span>
                <span x-text="currentYear"></span>
            </div>
            
            <button 
                type="button" 
                @click="nextMonth"
                class="inline-flex items-center justify-center rounded-md p-1 text-muted-foreground hover:bg-accent hover:text-accent-foreground"
            >
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                    <path d="m9 18 6-6-6-6"/>
                </svg>
            </button>
        </div>
        
        <div class="mt-3 grid grid-cols-7 gap-1 text-center text-xs">
            <div class="text-muted-foreground">Su</div>
            <div class="text-muted-foreground">Mo</div>
            <div class="text-muted-foreground">Tu</div>
            <div class="text-muted-foreground">We</div>
            <div class="text-muted-foreground">Th</div>
            <div class="text-muted-foreground">Fr</div>
            <div class="text-muted-foreground">Sa</div>
        </div>
        
        <div class="mt-1 grid grid-cols-7 gap-1 text-center text-sm">
            <template x-for="week in buildCalendar()" :key="week">
                <template x-for="day in week" :key="day">
                    <div>
                        <button
                            x-show="day.isCurrentMonth"
                            @click="selectDate(currentYear, currentMonth, day.day)"
                            type="button"
                            :class="{
                                'bg-primary text-primary-foreground hover:bg-primary hover:text-primary-foreground focus:bg-primary focus:text-primary-foreground': day.isSelected,
                                'bg-accent text-accent-foreground': day.isToday && !day.isSelected,
                                'hover:bg-accent hover:text-accent-foreground focus:bg-accent focus:text-accent-foreground': !day.isSelected
                            }"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-md p-0 text-sm font-normal"
                            x-text="day.day"
                        ></button>
                    </div>
                </template>
            </template>
        </div>
    </div>
</div>