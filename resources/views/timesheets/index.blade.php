@extends('layouts.app')
@section('title', 'Timesheets')
@section('header_title', 'Timesheets Calendar')

@section('content')
<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
        height: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 9999px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
</style>

<div class="pb-12" x-data="yearCalendarComponent({ tasks: window.calendarTasks })">
    
    <div class="bg-white border border-slate-200 rounded-3xl p-8 shadow-sm flex flex-col min-h-[650px]">
        {{-- Calendar Controller Header --}}
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4 border-b border-slate-100 pb-6 mb-6 shrink-0">
            <div>
                <h2 class="text-2xl font-black text-slate-800 tracking-tight" x-text="year + ' Deadlines Calendar'"></h2>
                <p class="text-xs font-medium text-slate-400 mt-0.5">Yearly high-level timeline. Hover or click cells, or view active deadlines listed inside each month.</p>
            </div>
            
            <div class="flex items-center gap-2">
                <button type="button" @click="prevYear()" class="w-10 h-10 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200/60 flex items-center justify-center text-slate-600 hover:text-slate-800 transition-colors shadow-sm cursor-pointer">
                    <i class='bx bx-chevron-left text-2xl'></i>
                </button>
                <button type="button" @click="goToCurrentYear()" class="px-4 py-2 rounded-xl bg-slate-50 hover:bg-indigo-50 hover:text-indigo-700 border border-slate-200/60 font-bold text-xs text-slate-600 transition-colors shadow-sm cursor-pointer">
                    Current Year
                </button>
                <button type="button" @click="nextYear()" class="w-10 h-10 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200/60 flex items-center justify-center text-slate-600 hover:text-slate-800 transition-colors shadow-sm cursor-pointer">
                    <i class='bx bx-chevron-right text-2xl'></i>
                </button>
            </div>
        </div>

        {{-- 12-Month Year Calendar Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <template x-for="month in monthsData" :key="month.index">
                <div class="bg-white border border-slate-200 rounded-3xl overflow-hidden shadow-sm hover:shadow-xl hover:border-slate-300 transition-all duration-300 flex flex-col min-h-[380px]">
                    {{-- Header with month names & custom colors --}}
                    <div class="py-3 px-4 text-center shrink-0 border-b border-slate-100" :style="monthHeaderStyles[month.index]">
                        <h3 class="font-extrabold text-sm tracking-wide" x-text="month.name"></h3>
                    </div>
                    
                    {{-- Card Body --}}
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        {{-- Calendar Grid --}}
                        <div>
                            <div class="gap-1 text-center text-[10px] font-black text-slate-400 mb-1.5 uppercase shrink-0"
                                 style="display: grid; grid-template-columns: repeat(7, minmax(0, 1fr));">
                                <template x-for="(day, index) in daysOfWeek" :key="index">
                                    <div class="py-1" x-text="day"></div>
                                </template>
                            </div>
                            
                            <div class="gap-1"
                                 style="display: grid; grid-template-columns: repeat(7, minmax(0, 1fr));">
                                <template x-for="(day, idx) in month.grid" :key="idx">
                                    <div class="relative aspect-square flex flex-col items-center justify-center rounded-lg transition-all text-xs select-none"
                                         :class="[
                                             day.isCurrentMonth ? 'text-slate-800 font-extrabold' : 'text-slate-300 font-normal',
                                             day.isToday ? 'ring-1.5 ring-indigo-600 bg-indigo-50/20' : '',
                                             day.tasks.length > 0 ? 'bg-indigo-50/30 text-indigo-700 hover:bg-indigo-100/50 cursor-pointer' : ''
                                         ]"
                                         @click="if(day.tasks.length > 0) { selectedDate = day.dateString; selectedDayTasks = day.tasks; }">
                                        
                                        <span x-text="day.dayNumber" class="mb-0.5"></span>
                                        
                                        {{-- Task Dot indicator --}}
                                        <template x-if="day.tasks.length > 0">
                                            <span class="absolute bottom-0.5 w-1 h-1 rounded-full bg-indigo-600"></span>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </div>

                        {{-- Tasks list inside this month --}}
                        <div class="mt-4 pt-4 border-t border-slate-100 space-y-2 overflow-y-auto max-h-36 custom-scrollbar flex-1">
                            <template x-for="task in getMonthTasks(month.index)" :key="task.id">
                                <a :href="task.view_url" data-nav-link
                                   class="group flex items-center gap-2.5 p-2 bg-slate-50 hover:bg-indigo-50/40 border border-slate-200/60 hover:border-indigo-200 rounded-xl transition-all duration-300">
                                    {{-- Day circle indicator --}}
                                    <div class="w-6 h-6 rounded-lg bg-indigo-50 text-indigo-700 font-extrabold text-[10px] flex items-center justify-center shrink-0 border border-indigo-100"
                                         x-text="parseInt(task.due_date.split('-')[2], 10)"></div>
                                    
                                    {{-- Title & project name --}}
                                    <div class="flex-1 min-w-0">
                                        <div class="text-[11px] font-black text-slate-700 group-hover:text-indigo-700 truncate transition-colors" x-text="task.title"></div>
                                        <div class="text-[9px] text-slate-400 font-bold truncate mt-0.5" x-text="task.project_name"></div>
                                    </div>
                                    
                                    {{-- Priority Dot indicator --}}
                                    <span class="w-1.5 h-1.5 rounded-full shrink-0"
                                          :class="[
                                              task.priority === 'urgent' ? 'bg-red-500' :
                                              task.priority === 'high' ? 'bg-orange-400' :
                                              task.priority === 'medium' ? 'bg-amber-400' : 'bg-slate-400'
                                          ]"></span>
                                </a>
                            </template>

                            <template x-if="getMonthTasks(month.index).length === 0">
                                <div class="py-6 text-center text-[10px] font-bold text-slate-400">
                                    No deadlines this month
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </template>
        </div>

    </div>

    <!-- Day Tasks Details Modal -->
    <div x-show="selectedDate" x-cloak
         class="relative z-[160]" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        
        <div x-show="selectedDate" x-cloak
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-slate-900/50 transition-opacity"></div>

        <div class="fixed inset-0 z-[160] w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="selectedDate" x-cloak @click.away="selectedDate = null" @keydown.escape.window="selectedDate = null"
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md flex flex-col">
                    
                    <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                        <div>
                            <h3 class="font-extrabold text-lg text-slate-800">Deadlines</h3>
                            <p class="text-xs font-bold text-indigo-600 mt-0.5" x-text="selectedDate"></p>
                        </div>
                        <button type="button" @click="selectedDate = null" class="text-slate-400 hover:text-slate-600 transition-colors">
                            <i class='bx bx-x text-2xl'></i>
                        </button>
                    </div>
                    
                    <div class="p-6 space-y-3 max-h-[60vh] overflow-y-auto custom-scrollbar">
                        <template x-for="task in selectedDayTasks" :key="task.id">
                            <div class="flex items-center justify-between p-4 bg-slate-50 hover:bg-indigo-50/30 border border-slate-200 rounded-2xl transition-all duration-200">
                                <div class="flex-1 min-w-0 pr-4">
                                    <h4 class="font-black text-sm text-slate-800 truncate" x-text="task.title"></h4>
                                    <div class="flex items-center gap-2 mt-1.5 text-[10px] text-slate-400 font-bold">
                                        <span x-text="task.project_name" class="text-indigo-600"></span>
                                        <span>•</span>
                                        <span class="capitalize" :class="[
                                            task.priority === 'urgent' ? 'text-red-500' :
                                            task.priority === 'high' ? 'text-orange-500' :
                                            task.priority === 'medium' ? 'text-amber-500' : 'text-slate-500'
                                        ]" x-text="task.priority"></span>
                                    </div>
                                </div>
                                <a :href="task.view_url" data-nav-link @click="selectedDate = null"
                                   class="shrink-0 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold transition-colors">
                                    Details
                                </a>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
    window.calendarTasks = {!! $tasksJson !!};
    function yearCalendarComponent(data) {
        return {
            tasks: data.tasks,
            year: new Date().getFullYear(),
            monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
            daysOfWeek: ['S', 'M', 'T', 'W', 'T', 'F', 'S'],
            weekStart: (window.userWeekStart === 'monday') ? 1 : 0,
            monthsData: [],
            selectedDate: null,
            selectedDayTasks: [],
            monthHeaderStyles: [
                'background-color: #4f46e5; color: #ffffff;',
                'background-color: #db2777; color: #ffffff;',
                'background-color: #0284c7; color: #ffffff;',
                'background-color: #0d9488; color: #ffffff;',
                'background-color: #059669; color: #ffffff;',
                'background-color: #65a30d; color: #ffffff;',
                'background-color: #f59e0b; color: #ffffff;',
                'background-color: #ea580c; color: #ffffff;',
                'background-color: #e11d48; color: #ffffff;',
                'background-color: #9333ea; color: #ffffff;',
                'background-color: #c026d3; color: #ffffff;',
                'background-color: #4b5563; color: #ffffff;'
            ],

            init() {
                // Set correct day header order based on weekStart
                if (this.weekStart === 1) {
                    this.daysOfWeek = ['M', 'T', 'W', 'T', 'F', 'S', 'S'];
                } else {
                    this.daysOfWeek = ['S', 'M', 'T', 'W', 'T', 'F', 'S'];
                }
                this.generateYearGrid();
            },

            prevYear() {
                this.year--;
                this.generateYearGrid();
            },

            nextYear() {
                this.year++;
                this.generateYearGrid();
            },

            goToCurrentYear() {
                this.year = new Date().getFullYear();
                this.generateYearGrid();
            },

            generateYearGrid() {
                const months = [];
                for (let m = 0; m < 12; m++) {
                    months.push({
                        name: this.monthNames[m],
                        index: m,
                        grid: this.generateMonthGrid(this.year, m)
                    });
                }
                this.monthsData = months;
            },

            generateMonthGrid(year, month) {
                const tempGrid = [];
                const firstDayOfMonth = new Date(year, month, 1);
                // Adjust first day offset based on weekStart (0=Sun, 1=Mon)
                let startDayOfWeek = firstDayOfMonth.getDay(); // 0=Sun..6=Sat
                if (this.weekStart === 1) {
                    // Convert: Mon=0, Tue=1, ... Sun=6
                    startDayOfWeek = (startDayOfWeek + 6) % 7;
                }
                const daysInMonth = new Date(year, month + 1, 0).getDate();
                const daysInPrevMonth = new Date(year, month, 0).getDate();

                // Previous month padding
                for (let i = startDayOfWeek - 1; i >= 0; i--) {
                    const prevDay = daysInPrevMonth - i;
                    const prevMonthVal = month === 0 ? 11 : month - 1;
                    const prevYear = month === 0 ? year - 1 : year;
                    const dateStr = `${prevYear}-${String(prevMonthVal + 1).padStart(2, '0')}-${String(prevDay).padStart(2, '0')}`;
                    tempGrid.push({
                        dayNumber: prevDay,
                        dateString: dateStr,
                        isCurrentMonth: false,
                        isToday: this.checkIsToday(prevYear, prevMonthVal, prevDay),
                        tasks: this.getTasksForDate(dateStr)
                    });
                }

                // Current month days
                for (let day = 1; day <= daysInMonth; day++) {
                    const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                    tempGrid.push({
                        dayNumber: day,
                        dateString: dateStr,
                        isCurrentMonth: true,
                        isToday: this.checkIsToday(year, month, day),
                        tasks: this.getTasksForDate(dateStr)
                    });
                }

                // Next month padding to make full 42 slots
                const remainingSlots = 42 - tempGrid.length;
                const nextMonthVal = month === 11 ? 0 : month + 1;
                const nextYear = month === 11 ? year + 1 : year;
                let nextDay = 1;
                for (let i = 0; i < remainingSlots; i++) {
                    const dateStr = `${nextYear}-${String(nextMonthVal + 1).padStart(2, '0')}-${String(nextDay).padStart(2, '0')}`;
                    tempGrid.push({
                        dayNumber: nextDay,
                        dateString: dateStr,
                        isCurrentMonth: false,
                        isToday: this.checkIsToday(nextYear, nextMonthVal, nextDay),
                        tasks: this.getTasksForDate(dateStr)
                    });
                    nextDay++;
                }

                return tempGrid;
            },

            checkIsToday(y, m, d) {
                const today = new Date();
                return today.getFullYear() === y && today.getMonth() === m && today.getDate() === d;
            },

            getTasksForDate(dateStr) {
                return this.tasks.filter(t => t.due_date === dateStr);
            },

            getMonthTasks(monthIndex) {
                return this.tasks.filter(t => {
                    if (!t.due_date) return false;
                    const parts = t.due_date.split('-');
                    const taskYear = parseInt(parts[0], 10);
                    const taskMonth = parseInt(parts[1], 10) - 1; // 0-indexed
                    return taskYear === this.year && taskMonth === monthIndex;
                }).sort((a, b) => a.due_date.localeCompare(b.due_date));
            }
        };
    }
</script>
@endsection
