@extends('vendor.layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>
    [x-cloak] { display: none !important; }
</style>
@endpush

@section('content')

<!-- Header / Welcome Banner -->
<header class="relative w-full h-48 flex items-end p-8 overflow-hidden bg-primary/10">
    <div class="absolute inset-0 bg-cover bg-center mix-blend-overlay opacity-40"
         style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAFQlXkCyrNx50NOU84JkTt2lMUL5tI_nOl19S50Afa0w_OC7r2y89QwHqjtX773yB7360nKXRENdilXAvu2B_ZjUzwc-PbuVGcrMDk35ea3bArhEVfglTs0TCSbdS7dYprPMTkN_TptPPEk2KuU0T4PClkxf63SG2MXHJF4OFIVTC5qAPgRnS_iFde9s6Xdpinu03wLNMAF80h9nICjdNZuHvWUhsVQ2JSDzLh_SkTlrGD7gP8r29fa04BCcWYPVN4scp-ZG1Tsy4');">
    </div>

    <div class="relative z-10 w-full flex justify-between items-end">
        <div>
            <h2 class="serif-heading text-4xl font-bold text-primary dark:text-white">
                Good morning, {{ session('Display Name') }}
            </h2>
            <p class="text-primary-dark/70 dark:text-white/70 mt-1">
                Here is what's happening with your wedding business today.
            </p>
        </div>

        <div class="flex gap-4 mb-2">
            <button class="w-10 h-10 rounded-full bg-white shadow-sm flex items-center justify-center text-primary">
                <span class="material-symbols-outlined">notifications</span>
            </button>

            <div class="flex items-center gap-3 bg-white px-3 py-1.5 rounded-full shadow-sm">
                <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center text-white text-xs">
                    {{ strtoupper(substr($vendor['name'] ?? 'V', 0, 2)) }}
                </div>
                <span class="text-sm font-semibold pr-2">
                    {{ $vendor['name'] ?? 'Vendor' }}
                </span>
            </div>
        </div>
    </div>
</header>

<!-- Content Grid -->
<div class="p-8 grid grid-cols-12 gap-6">

    <!-- KPI Stats -->
    <div class="col-span-12 grid grid-cols-1 md:grid-cols-4 gap-6">

        {{-- Pending Inquiries --}}
        <div class="bg-cream-base p-6 rounded-xl border border-primary/5 shadow-sm">
            <p class="text-primary-dark/60 text-sm font-bold uppercase">
                Pending Inquiries
            </p>
            <div class="flex justify-between mt-2">
                <span class="text-4xl font-black text-primary">
                    {{ $pendingInquiries }}
                </span>
            </div>
        </div>

        {{-- Confirmed Bookings --}}
        <div class="bg-cream-base p-6 rounded-xl border border-primary/5 shadow-sm">
            <p class="text-primary-dark/60 text-sm font-bold uppercase">
                Confirmed Bookings
            </p>
            <div class="flex justify-between mt-2">
                <span class="text-4xl font-black text-primary">
                    {{ $confirmedBookings }}
                </span>
            </div>
        </div>

        {{-- Total Revenue --}}
        <div class="bg-cream-base p-6 rounded-xl border border-primary/5 shadow-sm">
            <p class="text-primary-dark/60 text-sm font-bold uppercase">
                Total Revenue
            </p>
            <div class="flex justify-between mt-2">
                <span class="text-4xl font-black text-primary">
                    ${{ $totalRevenue }}
                </span>
            </div>
        </div>

        {{-- Average Rating --}}
        <div class="bg-cream-base p-6 rounded-xl border border-primary/5 shadow-sm">
            <p class="text-primary-dark/60 text-sm font-bold uppercase">
                Average Rating
            </p>
            <div class="flex justify-between mt-2 items-center">
                <span class="text-4xl font-black text-primary">
                    {{ $averageRating }}
                </span>

                <div class="flex text-accent-brass">
                    @for ($i = 1; $i <= 5; $i++)
                        <span class="material-symbols-outlined">
                            {{ $i <= floor($averageRating) ? 'star' : 'star_outline' }}
                        </span>
                    @endfor
                </div>
            </div>
        </div>

    </div>

    <!-- Booking Calendar -->
    <div 
        x-data="calendarApp()"
        x-init="init(@js($calendarBookings))"
        class="col-span-12 lg:col-span-8 bg-white rounded-xl shadow-sm border border-black/5 p-6"
    >

        <!-- Header -->
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-bold text-primary text-xl">Booking Calendar</h3>
            <div class="flex items-center gap-2">
                <button @click="prevMonth" class="px-3 py-1 border rounded hover:bg-gray-100">‹</button>
                <span class="font-bold min-w-[150px] text-center" x-text="monthYear"></span>
                <button @click="nextMonth" class="px-3 py-1 border rounded hover:bg-gray-100">›</button>
            </div>
        </div>

        <!-- Days Header -->
        <div class="grid grid-cols-7 text-center text-xs font-bold text-primary/50 mb-2">
            <template x-for="d in days" :key="d">
                <div x-text="d"></div>
            </template>
        </div>

        <!-- Calendar Grid -->
        <div class="grid grid-cols-7 gap-1 text-center">
            <!-- Empty cells before month starts -->
            <template x-for="i in blanks" :key="'blank-'+i">
                <div class="h-16"></div>
            </template>

            <!-- Days -->
            <template x-for="day in daysInMonth" :key="day.date">
                <div
                    @click="openPopup(day)"
                    class="h-16 rounded-lg flex flex-col items-center justify-center cursor-pointer border transition-all"
                    :class="day.hasBooking 
                        ? 'bg-primary/20 border-primary text-primary font-bold hover:bg-primary/30'
                        : 'bg-white hover:bg-gray-50 border-gray-200'"
                >
                    <span x-text="day.day" class="text-sm"></span>
                    <span 
                        x-show="day.hasBooking"
                        class="text-[10px] mt-1"
                        x-text="'(' + day.count + ')'"
                    ></span>
                </div>
            </template>
        </div>

        <!-- Popup -->
        <div 
            x-show="showPopup"
            x-cloak
            @click.self="showPopup = false"
            class="fixed inset-0 bg-black/50 flex items-center justify-center z-50"
        >
            <div class="bg-white w-[90%] max-w-md rounded-xl p-6 shadow-lg max-h-[80vh] overflow-y-auto">
                <h4 class="font-bold text-lg mb-4">
                    Bookings on <span x-text="selectedDay"></span>
                </h4>

                <template x-for="(plan, index) in selectedPlans" :key="index">
                    <div class="border-b last:border-b-0 py-3 text-sm">
                        <p><strong>Service:</strong> <span x-text="plan.plan_id"></span></p>
                        <p><strong>Price:</strong> $<span x-text="plan.price"></span></p>
                        <p><strong>Status:</strong> 
                            <span 
                                x-text="plan.approvble_status ? 'Confirmed' : 'Pending'"
                                :class="plan.approvble_status ? 'text-green-600' : 'text-yellow-600'"
                            ></span>
                        </p>
                        <p><strong>User ID:</strong> <span x-text="plan.user_id"></span></p>
                    </div>
                </template>

                <div class="mt-4 text-right">
                    <button 
                        @click="showPopup = false"
                        class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90"
                    >
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Side Section -->
    <div class="col-span-12 lg:col-span-4 flex flex-col gap-6">
        <div class="bg-white p-6 rounded-xl border shadow-sm">
            <h4 class="font-bold text-primary mb-2">Quick Actions</h4>
            <p class="text-sm text-gray-500">
                Coming soon…
            </p>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
function calendarApp() {
    return {
        bookings: {},
        days: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
        currentMonth: new Date().getMonth(),
        currentYear: new Date().getFullYear(),
        showPopup: false,
        selectedDay: '',
        selectedPlans: [],

        init(bookingsData) {
            this.bookings = bookingsData;
            console.log('📅 Calendar initialized with bookings:', this.bookings);
            console.log('📊 Booking dates:', Object.keys(this.bookings));
        },

        get monthYear() {
            const date = new Date(this.currentYear, this.currentMonth);
            return date.toLocaleString('default', { month: 'long', year: 'numeric' });
        },

        get blanks() {
            const firstDay = new Date(this.currentYear, this.currentMonth, 1).getDay();
            return firstDay;
        },

        get daysInMonth() {
            const lastDay = new Date(this.currentYear, this.currentMonth + 1, 0).getDate();
            const days = [];

            for (let i = 1; i <= lastDay; i++) {
                const date = `${this.currentYear}-${String(this.currentMonth + 1).padStart(2, '0')}-${String(i).padStart(2, '0')}`;
                const hasBooking = this.bookings[date] !== undefined && this.bookings[date].length > 0;
                
                days.push({
                    day: i,
                    date: date,
                    hasBooking: hasBooking,
                    count: hasBooking ? this.bookings[date].length : 0
                });
            }
            
            return days;
        },

        prevMonth() {
            if (this.currentMonth === 0) {
                this.currentMonth = 11;
                this.currentYear--;
            } else {
                this.currentMonth--;
            }
        },

        nextMonth() {
            if (this.currentMonth === 11) {
                this.currentMonth = 0;
                this.currentYear++;
            } else {
                this.currentMonth++;
            }
        },

        openPopup(day) {
            if (!day.hasBooking) return;
            this.selectedDay = day.date;
            this.selectedPlans = this.bookings[day.date] || [];
            this.showPopup = true;
            console.log('Opening popup for:', day.date, this.selectedPlans);
        }
    }
}
</script>
@endpush