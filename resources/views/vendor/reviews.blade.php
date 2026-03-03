@extends('vendor.layouts.app')

@section('title', 'Vendor Reviews')

@section('content')
<main class="flex-1 px-4 py-8 md:px-20 lg:px-40 max-w-[1200px] mx-auto w-full">

    <!-- Page Heading -->
    <div class="flex flex-wrap justify-between items-end gap-3 p-4 mb-6">
        <div class="flex flex-col gap-2">
            <h1 class="text-primary font-display text-4xl font-black leading-tight tracking-tight">Reviews & Ratings</h1>
            <p class="text-[#7e6d6e] dark:text-gray-400 text-lg font-normal">Manage your reputation and interact with your couples.</p>
        </div>
        <div class="flex gap-3">
            <button class="flex items-center gap-2 bg-primary text-white px-5 py-2.5 rounded-lg font-bold shadow-lg hover:bg-opacity-90 transition-all">
                <span class="material-symbols-outlined text-sm">share</span>
                Share Review Link
            </button>
        </div>
    </div>

    <!-- Overall Rating -->
    <div class="bg-card-cream dark:bg-[#3d3333] rounded-xl p-8 shadow-sm border border-primary/10 mb-8">
        <div class="flex flex-col lg:flex-row gap-12 items-center justify-center">
            <div class="flex flex-col gap-2 text-center">
                <p class="text-[#7e6d6e] dark:text-gray-400 text-sm font-bold uppercase tracking-wider">Overall Rating</p>
                <div class="flex items-baseline justify-center gap-2">
                    <span class="text-[#161313] dark:text-white text-6xl font-display font-black">{{ $overallRating }}</span>
                    <span class="text-[#7e6d6e] dark:text-gray-400 text-xl font-medium">/ 5.0</span>
                </div>

                <div class="flex justify-center gap-1">
                    @php
                        $fullStars = floor($overallRating);
                        $halfStar = ($overallRating - $fullStars) >= 0.5 ? 1 : 0;
                        $emptyStars = 5 - $fullStars - $halfStar;
                    @endphp

                    @for($i=0; $i<$fullStars; $i++)
                        <span class="text-accent-gold text-xl">&#9733;</span>
                    @endfor

                    @if($halfStar)
                        <span class="text-accent-gold text-xl relative inline-block">
                            <span class="absolute overflow-hidden" style="width:50%">&#9733;</span>
                            <span class="text-gray-300">&#9733;</span>
                        </span>
                    @endif

                    @for($i=0; $i<$emptyStars; $i++)
                        <span class="text-gray-300 text-xl">&#9733;</span>
                    @endfor
                </div>

                <p class="text-primary text-base font-bold mt-2">Based on {{ $reviewsCount }} reviews</p>
            </div>
        </div>
    </div>

    <!-- Reviews List -->
    <div class="flex flex-col gap-6">
        @forelse($reviews as $index => $review)
        <div class="bg-white dark:bg-[#251e1e] rounded-xl p-6 shadow-sm border border-primary/5 hover:border-primary/20 transition-all">
            <div class="flex flex-col md:flex-row gap-6">
                <!-- Avatar -->
                <div class="flex flex-col items-center md:items-start min-w-[120px]">
                    <div class="size-16 rounded-full bg-card-cream flex items-center justify-center text-primary font-display font-bold text-xl">
                        {!! $review['avatar'] !!}
                    </div>
                    <p class="mt-3 font-bold text-center md:text-left">{{ $review['name'] }}</p>
                    <p class="text-xs text-[#7e6d6e] font-medium uppercase tracking-tighter">{{ $review['date'] }}</p>
                </div>

                <!-- Review Content -->
                <div class="flex-1 flex flex-col gap-3">
                    <div class="flex justify-between items-start">
                        <!-- Stars -->
                        <div class="flex gap-1">
                            @for($i=0; $i<$review['fullStars']; $i++)
                                <span class="text-accent-gold text-lg">&#9733;</span>
                            @endfor

                            @if($review['halfStar'])
                                <span class="text-accent-gold text-lg relative inline-block">
                                    <span class="absolute overflow-hidden" style="width:50%">&#9733;</span>
                                    <span class="text-gray-300">&#9733;</span>
                                </span>
                            @endif

                            @for($i=0; $i<$review['emptyStars']; $i++)
                                <span class="text-gray-300 text-lg">&#9733;</span>
                            @endfor
                        </div>

                        <!-- Flag button -->
                        <button class="text-[#7e6d6e] hover:text-red-600 flex items-center gap-1 text-xs font-medium transition-colors">
                            <span class="material-symbols-outlined text-sm">flag</span>
                            Flag
                        </button>
                    </div>

                    <h3 class="text-lg font-display font-bold">{{ $review['title'] }}</h3>
                    <p class="text-[#4a3f3f] dark:text-gray-300 leading-relaxed italic font-display">{{ $review['message'] }}</p>

                    <!-- Reply Section -->
                    @if($review['reply'])
                    <div class="mt-4 p-5 bg-background-light dark:bg-[#3d3333] rounded-lg border-l-4 border-primary">
                        <div class="flex justify-between mb-2">
                            <p class="text-xs font-bold uppercase tracking-wider text-primary">Your Response</p>
                            <p class="text-[10px] text-[#7e6d6e]">{{ $review['reply']['date'] ?? '' }}</p>
                        </div>
                        <p class="text-sm text-[#161313] dark:text-white">{{ $review['reply']['message'] ?? '' }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <p class="text-gray-500">No reviews yet.</p>
        @endforelse
    </div>

</main>
@endsection
