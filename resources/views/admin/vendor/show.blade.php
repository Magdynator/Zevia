@extends('admin.layouts.app')

@section('title', 'Vendor Details')

@section('content')

<div class="max-w-6xl mx-auto px-4 py-8 space-y-8">

    {{-- ===== Header ===== --}}
    <div>
        <h1 class="text-4xl font-black text-primary">{{ $vendor['Name'] ?? 'Unnamed Vendor' }}</h1>
        <p class="text-primary/60 text-lg">
            Detailed information for vendor account.
        </p>
    </div>

    {{-- ===== Basic Info ===== --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <div class="bg-white dark:bg-background-dark/40 rounded-xl border border-primary/10 p-6">
            <div class="flex items-center gap-4">
                <div class="size-14 rounded-full overflow-hidden border border-primary/20 bg-primary/20 flex items-center justify-center font-black text-primary text-lg">
                    @if($vendor['Profile_Pic'])
                        <img src="{{ $vendor['Profile_Pic'] }}" class="w-full h-full object-cover">
                    @else
                        {{ strtoupper(substr($vendor['Name'] ?? 'V', 0, 1)) }}
                    @endif
                </div>
                <div>
                    <p class="text-lg font-bold text-primary">{{ $vendor['Name'] ?? 'Unnamed Vendor' }}</p>
                    <p class="text-sm text-primary/50">{{ $vendor['email'] ?? 'No email' }}</p>
                    <p class="text-sm text-primary/50">{{ $vendor['Mobile_num'] ?? 'No mobile' }}</p>
                    <p class="text-sm text-primary/50">Field: {{ $vendor['Field'] ?? 'General' }}</p>
                    <p class="text-sm text-primary/50">Status: {{ $vendor['Active'] ? 'Active' : 'Inactive' }}</p>
                </div>
            </div>
        </div>

        {{-- National ID --}}
        <div class="bg-white dark:bg-background-dark/40 rounded-xl border border-primary/10 p-6">
            <h3 class="text-lg font-black text-primary mb-4">National ID</h3>
            <p class="text-sm text-primary/70">ID Number: {{ $vendor['National_ID'] ?: 'Not provided' }}</p>

            <div class="grid grid-cols-2 gap-4 mt-4">
                <div>
                    <p class="text-xs font-bold text-primary/50">Front</p>
                    @if(!empty($vendor['National_ID_pic_face']))
                        <img src="{{ $vendor['National_ID_pic_face'] }}" class="rounded-lg border border-primary/10">
                    @else
                        <p class="text-primary/40">—</p>
                    @endif
                </div>
                <div>
                    <p class="text-xs font-bold text-primary/50">Back</p>
                    @if(!empty($vendor['National_ID_pic_back']))
                        <img src="{{ $vendor['National_ID_pic_back'] }}" class="rounded-lg border border-primary/10">
                    @else
                        <p class="text-primary/40">—</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Notes --}}
        <div class="bg-white dark:bg-background-dark/40 rounded-xl border border-primary/10 p-6">
            <h3 class="text-lg font-black text-primary mb-4">Notes</h3>
            <p class="text-sm text-primary/70">{{ $vendor['Notes'] ?: 'No notes' }}</p>
        </div>

    </div>

    {{-- ===== Packages ===== --}}
    <div class="bg-white dark:bg-background-dark/40 rounded-xl border border-primary/10 p-6">
        <h3 class="text-lg font-black text-primary mb-4">Packages</h3>

        @if(!empty($vendor['packages']))
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($vendor['packages'] as $key => $pkg)
                    <div class="bg-primary/5 rounded-lg p-4">
                        <p class="font-bold text-primary">{{ $pkg['name'] ?? 'No name' }}</p>
                        <p class="text-sm text-primary/70">{{ $pkg['description'] ?? 'No description' }}</p>
                        <p class="text-sm font-bold text-primary">Price: {{ $pkg['price'] ?? 0 }}</p>
                        @if(!empty($pkg['cover_image']))
                            <img src="{{ $pkg['cover_image'] }}" class="w-full h-32 object-cover rounded-lg mt-2">
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-primary/40">No packages available</p>
        @endif
    </div>

    {{-- ===== Booked Plans ===== --}}
    <div class="bg-white dark:bg-background-dark/40 rounded-xl border border-primary/10 p-6">
        <h3 class="text-lg font-black text-primary mb-4">Booked Plans</h3>

        @if(!empty($vendor['booked_plan']))
            <ul class="space-y-2 text-sm text-primary/70">
                @foreach($vendor['booked_plan'] as $plan)
                    <li>
                        User ID: {{ $plan['user_id'] ?? 'N/A' }} —
                        Location: {{ $plan['location'] ?? 'N/A' }} —
                        Price: {{ $plan['price'] ?? 0 }}
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-primary/40">No booked plans yet</p>
        @endif
    </div>

    {{-- ===== Reviews ===== --}}
    <div class="bg-white dark:bg-background-dark/40 rounded-xl border border-primary/10 p-6">
        <h3 class="text-lg font-black text-primary mb-4">Reviews</h3>

        @if(!empty($vendor['reviews']))
            <ul class="space-y-2 text-sm text-primary/70">
                @foreach($vendor['reviews'] as $review)
                    <li>
                        {{ $review['name'] ?? 'Anonymous' }} —
                        Stars: {{ $review['stars'] ?? '0' }} —
                        "{{ $review['message'] ?? '' }}"
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-primary/40">No reviews yet</p>
        @endif
    </div>

</div>

@endsection
