@php
    $locked = !session('vendor_active');
@endphp

<aside class="w-64 bg-primary dark:bg-[#2d1214] text-white flex flex-col shrink-0">

    <!-- Logo -->
    <div class="p-6 flex items-center gap-3 border-b border-white/10">
        <div class="w-24 h-24 rounded-full
            bg-[#EFE1D6] shadow-lg
            flex items-center mb-10">
            <img
                src="{{ asset('images/logo.png') }}"
                class="w-12 h-12 md:w-16 md:h-16 lg:w-16 lg:h-16 object-contain mx-auto mb-4"
                alt="Zevia Logo"
            >       
        </div>  
    </div>

    <!-- Approval Notice -->
    @if($locked)
        <div class="mx-4 mt-4 mb-2 rounded-lg bg-yellow-400/10 text-yellow-200 px-4 py-3 text-xs">
            ⏳ Your account is under review. Features will unlock after approval.
        </div>
    @endif

    <!-- Navigation -->
    <nav class="flex-1 px-4 py-6 flex flex-col gap-1 overflow-y-auto">

        <!-- Dashboard (Always Active) -->
        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-white/10 text-white">
            <span class="material-symbols-outlined">dashboard</span>
            <span class="font-medium text-sm">Dashboard</span>
        </a>

        <!-- Bookings -->
        <a href="{{ $locked ? '#' : route('bookings') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg
           {{ $locked
                ? 'text-white/40 cursor-not-allowed pointer-events-none'
                : 'text-white/70 hover:bg-white/5 hover:text-white'
           }}">
            <span class="material-symbols-outlined">event_available</span>
            <span>Bookings</span>
        </a>

        <!-- Services -->
        <a href="{{ route('services') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg
           {{ $locked
                ? 'text-white/40 cursor-not-allowed pointer-events-none'
                : 'text-white/70 hover:bg-white/5 hover:text-white'
           }}">
            <span class="material-symbols-outlined">auto_awesome</span>
            <span>Services</span>
        </a>

        <!-- Portfolio -->
        <a href="{{ $locked ? '#' : route('portfolio') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg
           {{ $locked
                ? 'text-white/40 cursor-not-allowed pointer-events-none'
                : 'text-white/70 hover:bg-white/5 hover:text-white'
           }}">
            <span class="material-symbols-outlined">photo_library</span>
            <span>Portfolio</span>
        </a>

        <!-- Reviews -->
        <a href="{{route('reviews') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg
           {{ $locked
                ? 'text-white/40 cursor-not-allowed pointer-events-none'
                : 'text-white/70 hover:bg-white/5 hover:text-white'
           }}">
            <span class="material-symbols-outlined">star</span>
            <span>Reviews</span>
        </a>

        <!-- Financials -->
        <a href="{{ $locked ? '#' : route('financials') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg
           {{ $locked
                ? 'text-white/40 cursor-not-allowed pointer-events-none'
                : 'text-white/70 hover:bg-white/5 hover:text-white'
           }}">
            <span class="material-symbols-outlined">payments</span>
            <span>Financials</span>
        </a>

        <!-- Bottom Links -->
        <div class="mt-auto pt-6">

            <!-- Settings -->
           
            <!-- Support -->
         

            <!-- Logout (Always Active) -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-lg
                               text-white/70 hover:bg-white/5 hover:text-white">
                    <span class="material-symbols-outlined">logout</span>
                    <span>Logout</span>
                </button>
            </form>

        </div>
    </nav>
</aside>
