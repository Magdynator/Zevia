@extends('vendor.layouts.app')

@section('title', 'Services & Packages')

@section('content')

<main class="max-w-7xl mx-auto px-6 py-10">
    <!-- Page Heading -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
        <div class="flex flex-col gap-2">
            <div class="flex items-center gap-2 text-primary font-medium text-sm">
                <span class="material-symbols-outlined text-sm">inventory_2</span>
                <span>Inventory Management</span>
            </div>
            <h2 class="font-display text-4xl font-bold tracking-tight">Services &amp; Packages</h2>
            <p class="text-[#7e6d6e] dark:text-gray-400 max-w-xl">
                Curate your artisanal wedding offerings. Define tiers, pricing, and visibility for the Zafafak mobile app.
            </p>
        </div>
        <button onclick="location.href='{{ route(name: 'services.create') }}'" class="bg-primary hover:bg-[#6a3236] text-white px-6 py-3 rounded-lg flex items-center gap-2 font-bold transition-all shadow-lg shadow-primary/20">
            <span class="material-symbols-outlined">add_circle</span>
            <span>Add New Service</span>
        </button>
    </div>

    <!-- Stats Overview -->
    <!-- ... (يمكن تتركها كما هي) ... -->

    <!-- Active Offerings -->
    <div class="space-y-10">
        @forelse($packages as $index => $pkg)
            <div class="bg-white dark:bg-gray-900 rounded-xl border border-[#e3dedf] dark:border-gray-800 overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                <div class="p-6 flex flex-col lg:flex-row items-start gap-6 border-b border-[#e3dedf] dark:border-gray-800">
                    <div class="w-full lg:w-72 h-48 rounded-lg overflow-hidden bg-cover bg-center shrink-0 border border-cream"
                         style='background-image: url("{{ $pkg['cover_image'] ?? 'https://via.placeholder.com/300x200?text=No+Image' }}");'>
                    </div>
                    <div class="grow flex flex-col justify-between h-full py-1">
                        <div class="flex items-start justify-between w-full">
                            <div class="flex flex-col gap-1">
                                <div class="flex items-center gap-3">
                                    <span class="bg-soft-rose/20 text-primary px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">Active</span>
                                    <span class="text-xs font-medium text-[#7e6d6e] dark:text-gray-400">ID: {{ $index + 1 }}</span>
                                </div>
                                <h4 class="font-serif text-2xl font-bold mt-1">{{ $pkg['name'] }}</h4>
                                <p class="text-[#7e6d6e] dark:text-gray-400 mt-2">
                                    {{ $pkg['description'] }}
                                </p>
                            </div>
                            <div class="flex flex-col items-end gap-3">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input checked class="sr-only peer toggle-checkbox" type="checkbox" value=""/>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary"></div>
                                    <span class="ml-3 text-sm font-medium text-[#7e6d6e] dark:text-gray-400">Mobile Visibility</span>
                                </label>
                                <button class="text-primary hover:bg-primary/10 px-4 py-2 rounded-lg text-sm font-bold flex items-center gap-1 transition-colors border border-primary/20">
                                    <span class="material-symbols-outlined text-sm">edit</span>
                                    Edit Package
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Package Levels Grid -->
                <div class="bg-cream/20 dark:bg-background-dark/30 p-8">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#7e6d6e] mb-6">Package Tiers &amp; Pricing</p>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-white dark:bg-gray-800 p-4 rounded-lg border border-gray-300 dark:border-gray-700">
                            <h5 class="font-bold">{{ $pkg['name'] }}</h5>
                            <p class="text-sm text-[#7e6d6e] dark:text-gray-400">{{ $pkg['description'] }}</p>
                            <p class="text-sm font-bold text-primary mt-2">${{ number_format($pkg['price'], 2) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center text-gray-500 dark:text-gray-400">No packages added yet.</p>
        @endforelse
    </div>
</main>

@endsection
