@extends('vendor.layouts.app')

@section('title', 'Portfolio Gallery')

@section('content')
<main class="lg:ml-64 min-h-screen pb-20">

    <!-- Header -->
    <header class="sticky top-0 z-40 bg-background-light/80 dark:bg-background-dark/80 backdrop-blur-md border-b border-[#e3dedf] dark:border-zinc-800 px-8 py-4">
        <div class="max-w-6xl mx-auto flex items-center justify-between">
            <div>
                <div class="flex items-center gap-2 text-xs text-[#806b70] uppercase font-bold tracking-tighter mb-1">
                    <span>Dashboard</span>
                    <span class="material-symbols-outlined text-[10px]">chevron_right</span>
                    <span class="text-primary">Portfolio Management</span>
                </div>
                <h2 class="font-serif text-3xl font-bold tracking-tight">Portfolio Gallery</h2>
            </div>
            <div class="flex items-center gap-4">
                <button class="p-2 rounded-full bg-white dark:bg-zinc-800 border border-[#e3dedf] dark:border-zinc-700 text-[#806b70]">
                    <span class="material-symbols-outlined">notifications</span>
                </button>
                <div class="h-10 w-px bg-[#e3dedf] dark:bg-zinc-800"></div>
                <div class="flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-bold">Maison de Fleurs</p>
                        <p class="text-[10px] text-[#806b70] uppercase font-bold tracking-widest">Premium Vendor</p>
                    </div>
                    <div class="size-10 rounded-full bg-cover bg-center ring-2 ring-primary/20 ring-offset-2 ring-offset-background-light dark:ring-offset-background-dark" 
                        style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuB7jNI0vVrX00Y_r4iKQszt_toWRemkfscXYXPmkc_leZzdCODIpxKnuWNzlAkLcftOyg78toIhnVhOwmfglqp-sWpqqYoqNWRf9hjae7wA4008_d4Irq-pFkdKbyUKYZa5ZnHbygOeQE0oSkzow_IqzvQPmuH-D63ZNuVukB8AWlEOAfsp4Suw8Siy-FufJGsKjtn2oneyIxd_d8YHoKUPTJkRSAJWjbNHklGkeRCCawXcwI0WqLDgBIuafFB0nw_DUx7gVncFLMc');">
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="max-w-6xl mx-auto px-8 py-8 space-y-10">

        <!-- Upload Drop Zone -->
        <section>
            <div class="relative group">
                <div class="absolute -inset-1 bg-gradient-to-r from-primary/20 to-accent-gold/20 rounded-xl blur opacity-25 group-hover:opacity-50 transition duration-1000 group-hover:duration-200"></div>
                <div class="relative flex flex-col items-center justify-center gap-6 rounded-xl border-2 border-dashed border-accent-gold/40 bg-white dark:bg-zinc-900 px-6 py-12 transition-all hover:border-primary/50">
                    <div class="size-16 rounded-full bg-primary/5 flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-4xl">cloud_upload</span>
                    </div>
                    <div class="text-center space-y-2">
                        <h3 class="font-serif text-xl font-bold">Expand Your Vision</h3>
                        <p class="text-[#806b70] text-sm max-w-sm mx-auto">
                            Drag and drop high-resolution wedding photos or cinematic reels. 
                            <span class="text-primary font-bold underline decoration-accent-gold decoration-2 underline-offset-4 cursor-pointer">Browse locally</span>.
                        </p>
                    </div>
                    <div class="flex gap-3">
                        <span class="px-3 py-1 bg-[#f3f1f2] dark:bg-zinc-800 text-[10px] font-bold rounded-full uppercase tracking-widest">JPG</span>
                        <span class="px-3 py-1 bg-[#f3f1f2] dark:bg-zinc-800 text-[10px] font-bold rounded-full uppercase tracking-widest">PNG</span>
                        <span class="px-3 py-1 bg-[#f3f1f2] dark:bg-zinc-800 text-[10px] font-bold rounded-full uppercase tracking-widest">MP4</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Galleries -->
        <section class="space-y-12">

            @php
            $categories = [
                [
                    'title' => 'Weddings 2023',
                    'description' => 'A collection of grand celebrations and intimate vows.',
                    'images' => [
                        ['src' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCon9SlQgWSwGB9tOTwvaNk5hFrW2Ll6a0zyOMihxgpZzsATXknxHNjbIYQTbRD0pVIx8Fyf6TwV0VvhFginBRmUY2UMqfL3YfIsMqWuNSmlRxGDqw-F8668RHkra-Crz6_jVctjWvvestJ0An1ngZF64P8n2R8BjL3xpDPsmWXqxdtlhgRk_T4Kgy0iWb2kXOzHrqFD65vnxcuroVOi1zHrzIKipnckwovL1czTztke_zQdZ9C_vRqVk5wjc0-y-Hmg7vhY2AXYKI','large' => true]],
                ],
                [
                    'title' => 'Floral Decor',
                    'description' => 'Exquisite botanical arrangements and venue styling.',
                    'images' => [
                        ['src' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuADeB9nBXXUv6rncFdBepidbgFTROhwPc7imWcndHLEgJ3VZqn8x1ukeBrL1KcZe9e6e873BUNmoCHfLUs_j7PpOBFmatmmpj9ndimZ81vIpJd9D7dbAmPS5L_H14oQLhb82_3gCPsy2QiWwW-DuPLNPxyRk69IdDQyt1DQIZ82Dgg6CcZ60-u_Q9TLkGRxeBHRApkzc4ts-djc3bg1g-yvTgCeiUQXquN2omUpOAcFljNqf717iijzg509LGRD5DYw34uuenQMxTw', 'large' => false]],
                ],
            ];
            @endphp

            @foreach($categories as $category)
            <div class="space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-t border-[#e3dedf] dark:border-zinc-800 pt-12">
                    <div class="space-y-1">
                        <h3 class="font-serif text-2xl font-bold">{{ $category['title'] }}</h3>
                        <p class="text-sm text-[#806b70]">{{ $category['description'] }}</p>
                    </div>
                    <div class="flex items-center gap-4 bg-white dark:bg-zinc-900 p-2 rounded-xl border border-[#e3dedf] dark:border-zinc-800">
                        <div class="flex items-center gap-2 px-3 border-r border-[#e3dedf] dark:border-zinc-800">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#806b70]">View on App</span>
                            <button class="relative inline-flex h-5 w-9 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none bg-[#f3f1f2] dark:bg-zinc-800">
                                <span class="translate-x-0 pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
                            </button>
                        </div>
                        <button class="flex items-center gap-2 px-4 py-2 bg-primary text-white text-xs font-bold rounded-lg hover:bg-primary/90 transition-all">
                            <span class="material-symbols-outlined text-sm">edit</span>
                            Edit Gallery
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 h-[400px]">
                    @foreach($category['images'] as $image)
                        <div class="relative group rounded-xl overflow-hidden {{ $image['large'] ? 'col-span-2' : '' }}">
                            <img class="w-full h-full object-cover" src="{{ $image['src'] }}" alt="Portfolio Image">
                        </div>
                    @endforeach
                </div>
            </div>
            @endforeach

        </section>

    </div>

</main>

@endsection
