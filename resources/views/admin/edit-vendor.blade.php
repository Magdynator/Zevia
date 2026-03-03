@extends('admin.layouts.app')

@section('title', 'Edit Vendor Status')

@section('content')

<main class="flex-1 px-4 md:px-10 lg:px-20 py-8 max-w-[600px] mx-auto w-full">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <div class="flex items-center gap-3">
            <a href="{{ url()->previous() }}" class="p-2 bg-white rounded-lg border border-primary/10 text-primary hover:bg-rose-pale transition-colors">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
            </a>
            <div>
                <h1 class="text-2xl font-black text-primary tracking-tight">Edit Vendor Status</h1>
                <p class="text-xs text-primary/60 font-medium">Vendor: {{ $vendor['Name'] }} • {{ $vendor['email'] }}</p>
            </div>
        </div>
    </div>

    <!-- Status Form & Toggle -->
    <div class="bg-white dark:bg-background-dark/40 rounded-xl border border-primary/10 shadow-sm p-8" 
         x-data="{
            status: '{{ $vendor['Active'] === true || $vendor['Active'] === 'Active' ? 'Active' : 'Inactive' }}',
            getFormAction() {
                return this.status === 'Active'
                    ? '{{ route('admin.vendor.approve', ['vendorId' => $vendor['id'] ?? 1]) }}'
                    : '{{ route('admin.vendor.reject', ['vendorId' => $vendor['id'] ?? 1]) }}';
            }
         }"
    >
        <div class="space-y-6">

            <!-- Current Status Badge -->
            <div class="flex items-center justify-between px-4 py-3 bg-primary/5 rounded-lg border border-primary/10">
                <span class="text-sm font-bold text-primary/70 uppercase tracking-wider">Current Status</span>
                <span 
                    :class="status === 'Active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'"
                    class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold transition-colors">
                    <span x-text="status"></span>
                </span>
            </div>

            <!-- Toggle Switch Form -->
            <form :action="getFormAction()" method="POST">
                @csrf
                <div class="flex items-center gap-3">
                    <span class="text-sm font-semibold text-primary">Inactive</span>

                    <!-- Toggle button -->
                    <button type="button"
                        @click="status = status === 'Active' ? 'Inactive' : 'Active'"
                        :class="status === 'Active' ? 'bg-green-500' : 'bg-red-500'"
                        class="relative inline-flex h-6 w-12 items-center rounded-full transition-colors focus:outline-none">
                        <span :class="status === 'Active' ? 'translate-x-6' : 'translate-x-1'"
                              class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform"></span>
                    </button>

                    <span class="text-sm font-semibold text-primary">Active</span>
                </div>

                <!-- Optional hidden input (if backend needs it) -->
                <input type="hidden" name="status" :value="status">

                <!-- Submit button -->
                <button type="submit" class="mt-4 px-6 py-3 bg-primary text-white rounded-lg font-bold hover:scale-[1.02] active:scale-95 transition-all">
                    Save Status
                </button>
            </form>

        </div>
    </div>

</main>

<!-- Alpine.js for toggle functionality -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

@endsection
