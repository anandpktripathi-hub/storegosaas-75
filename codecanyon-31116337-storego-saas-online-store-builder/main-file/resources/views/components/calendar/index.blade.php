@props([
    'showOutsideDays' => true,
    'class' => '',
])

<div 
    x-data="{
        currentMonth: new Date(),
        selectedDate: null,
        days: [],
        getDaysInMonth(year, month) {
            return new Date(year, month + 1, 0).getDate();
        },
        getFirstDayOfMonth(year, month) {
            return new Date(year, month, 1).getDay();
        },
        formatDate(date) {
            return date.toISOString().split('T')[0];
        },
        isToday(year, month, day) {
            const today = new Date();
            return year === today.getFullYear() && month === today.getMonth() && day === today.getDate();
        },
        isSelected(year, month, day) {
            if (!this.selectedDate) return false;
            const date = new Date(year, month, day);
            return this.formatDate(date) === this.formatDate(this.selectedDate);
        },
        selectDate(year, month, day) {
            this.selectedDate = new Date(year, month, day);
            this.$dispatch('calendar-select', this.formatDate(this.selectedDate));
        },
        previousMonth() {
            this.currentMonth = new Date(this.currentMonth.getFullYear(), this.currentMonth.getMonth() - 1, 1);
            this.generateCalendar();
        },
        nextMonth() {
            this.currentMonth = new Date(this.currentMonth.getFullYear(), this.currentMonth.getMonth() + 1, 1);
            this.generateCalendar();
        },
        generateCalendar() {
            const year = this.currentMonth.getFullYear();
            const month = this.currentMonth.getMonth();
            
            const daysInMonth = this.getDaysInMonth(year, month);
            const firstDayOfMonth = this.getFirstDayOfMonth(year, month);
            
            const daysInPrevMonth = this.getDaysInMonth(year, month - 1);
            
            const days = [];
            
            // Previous month's days
            if ({{ $showOutsideDays ? 'true' : 'false' }}) {
                for (let i = firstDayOfMonth - 1; i >= 0; i--) {
                    days.push({
                        day: daysInPrevMonth - i,
                        month: month - 1,
                        year: month === 0 ? year - 1 : year,
                        isCurrentMonth: false,
                        isToday: false,
                        isSelected: false
                    });
                }
            }
            
            // Current month's days
            for (let i = 1; i <= daysInMonth; i++) {
                days.push({
                    day: i,
                    month: month,
                    year: year,
                    isCurrentMonth: true,
                    isToday: this.isToday(year, month, i),
                    isSelected: this.isSelected(year, month, i)
                });
            }
            
            // Next month's days
            if ({{ $showOutsideDays ? 'true' : 'false' }}) {
                const remainingDays = 42 - days.length; // 6 rows * 7 days
                for (let i = 1; i <= remainingDays; i++) {
                    days.push({
                        day: i,
                        month: month + 1,
                        year: month === 11 ? year + 1 : year,
                        isCurrentMonth: false,
                        isToday: false,
                        isSelected: false
                    });
                }
            }
            
            this.days = days;
        }
    }"
    x-init="generateCalendar()"
    {{ $attributes->merge(['class' => 'p-3 ' . $class]) }}
>
    <div class="flex flex-col sm:flex-row gap-2">
        <div class="flex flex-col gap-4">
            <div class="flex justify-center pt-1 relative items-center w-full">
                <div class="text-sm font-medium">
                    <span x-text="new Intl.DateTimeFormat('en-US', { month: 'long', year: 'numeric' }).format(currentMonth)"></span>
                </div>
                <div class="flex items-center gap-1">
                    <button 
                        @click="previousMonth()"
                        class="absolute left-1 inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-input bg-background hover:bg-accent hover:text-accent-foreground size-7 bg-transparent p-0 opacity-50 hover:opacity-100"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                            <path d="m15 18-6-6 6-6"/>
                        </svg>
                    </button>
                    <button 
                        @click="nextMonth()"
                        class="absolute right-1 inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-input bg-background hover:bg-accent hover:text-accent-foreground size-7 bg-transparent p-0 opacity-50 hover:opacity-100"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                            <path d="m9 18 6-6-6-6"/>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="w-full">
                <div class="flex">
                    <template x-for="day in ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa']">
                        <div class="text-muted-foreground rounded-md w-8 font-normal text-[0.8rem] text-center">
                            <span x-text="day"></span>
                        </div>
                    </template>
                </div>
                <div class="grid grid-cols-7 mt-2">
                    <template x-for="(day, index) in days" :key="index">
                        <div 
                            :class="{
                                'bg-accent': day.isSelected,
                                'text-accent-foreground': day.isToday && !day.isSelected,
                                'bg-accent text-accent-foreground': day.isToday && !day.isSelected,
                                'text-muted-foreground opacity-50': !day.isCurrentMonth
                            }"
                            class="relative p-0 text-center text-sm focus-within:relative focus-within:z-20"
                        >
                            <button 
                                @click="selectDate(day.year, day.month, day.day)"
                                :class="{
                                    'bg-primary text-primary-foreground hover:bg-primary hover:text-primary-foreground focus:bg-primary focus:text-primary-foreground': day.isSelected,
                                    'bg-accent text-accent-foreground': day.isToday && !day.isSelected
                                }"
                                class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-input bg-background hover:bg-accent hover:text-accent-foreground size-8 p-0 font-normal"
                            >
                                <span x-text="day.day"></span>
                            </button>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</div>