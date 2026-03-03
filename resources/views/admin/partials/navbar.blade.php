<header class="flex items-center justify-between whitespace-nowrap border-b border-solid border-primary/10 bg-white/80 dark:bg-background-dark/80 backdrop-blur-md px-6 md:px-10 py-3 sticky top-0 z-50">
    <div class="flex items-center gap-8">
        <div class="flex items-center gap-3 text-primary">
            <div class="size-8 bg-primary rounded-lg flex items-center justify-center text-white">
                <span class="material-symbols-outlined text-xl">favorite</span>
            </div>
            <h2 class="text-[#161313] dark:text-white text-lg font-extrabold leading-tight tracking-[-0.015em]">Zafafak Admin</h2>
        </div>
        <nav class="hidden md:flex items-center gap-6">
            <a class="text-primary text-sm font-bold border-b-2 border-primary pb-1" href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a class="text-[#161313] dark:text-[#f3f1f2] text-sm font-semibold opacity-60 hover:opacity-100 transition-opacity" href="{{ route('admin.users.index') }}">User Management</a>
            <a class="text-[#161313] dark:text-[#f3f1f2] text-sm font-semibold opacity-60 hover:opacity-100 transition-opacity" href="{{ route('admin.vendors.index') }}">Vendor Management</a>
        <a class="text-[#161313] dark:text-[#f3f1f2] text-sm font-semibold opacity-60 hover:opacity-100 transition-opacity" href="{{ route('admin.payments.index') }}">
        Payments
    </a>
    <a class="text-[#161313] dark:text-[#f3f1f2] text-sm font-semibold opacity-60 hover:opacity-100 transition-opacity" 
   href="{{ route('admin.vendor-withdraw.index') }}">Vendor Withdrawals</a>

        </nav>
    </div>

    <div class="flex flex-1 justify-end gap-4 items-center">


        <!-- Profile Dropdown -->
        <div class="relative" x-data="{ open: false }">
            <div @click="open = !open" class="cursor-pointer bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10 border-2 border-primary/20"
                 style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBuekFeiSpagEtzh6o20BPUEHllRFvPYTi_GNWlQ5r15ijJM6sKXHhsCh2rpxiY61C5nihq41VD65RMX1ojU64hqOUjS3zt69Y_j1TDPun9cqir_LsSXdRG3SfCHCXNAXXG-TxVvzb0qGOxEroF2cK3J--Gq7lrS9PFXxSFTWkOOzlLU6J5bLpmUHdhWY0iW0cv95H3s-6BymxT2ErmyGJ1S5LXySlwYQUgeAESonP7ghLTG9lcly1IbCVziCnvnZ8vnIK_8qkHwtU");'>
            </div>

            <div x-show="open" @click.away="open = false"
                 class="absolute right-0 mt-2 w-40 bg-white dark:bg-background-dark border border-primary/10 rounded-lg shadow-lg z-50">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full text-left px-4 py-2 text-sm text-primary hover:bg-primary/5 dark:hover:bg-white/10 transition-colors rounded-lg">
                        Logout
                    </button>
                </form>
            </div>
        </div>

    </div>
</header>
