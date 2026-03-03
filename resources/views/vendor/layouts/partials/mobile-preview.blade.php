<aside class="w-full lg:w-[400px] shrink-0">
    <div class="sticky top-28 space-y-6">

        <!-- Header -->
        <div class="flex items-center justify-between px-2">
            <h3 class="text-sm font-bold uppercase tracking-widest text-[#7e6d6e]">Live Mobile Preview</h3>
            <div class="flex gap-2">
                <button class="p-1.5 rounded-lg bg-white border border-[#e3dedf] text-primary">
                    <span class="material-symbols-outlined text-lg">smartphone</span>
                </button>
            </div>
        </div>

        <!-- Mobile Phone Card -->
        <div class="bg-[#1a1a1a] p-3 rounded-[3rem] border-[8px] border-[#333] shadow-2xl relative overflow-hidden aspect-[9/18.5]">

            <!-- Speaker bar on top -->
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-1/3 h-6 bg-[#333] rounded-b-2xl z-20"></div>

            <!-- Screen -->
            <div class="h-full bg-white rounded-[2.2rem] overflow-hidden relative custom-scrollbar overflow-y-auto">

                <!-- Cover / Hero Section -->
                <div class="w-full h-48 bg-cream flex items-center justify-center relative">
                    <!-- Default image, can later make dynamic -->
                    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuB7KDRqJ5oYKN-jpo8XXT_e35s2RAXPfYq01yO_bILvHi7PvTAlrBQ39U5YZQlFWnnaCGpcbP33HNqdZYJrzZi3AH8wDm8w7EqwHNcxaW7ZHhvf8JtJNJFzeKY9m-I503eczQDkSI9nlvf2uZ9IXuHE-k6YYVEwt0lG1pGo3xFhEc5X3Wwza4xWs4Wj_BUtuq400Xl4jI7x0ISbi2J3cRloejEsTe9rWBbgEpnGEzVahYFrr9LTExq0fy_4Scn_xqf_8OkHVMfgy20');"></div>
                    <div class="absolute top-4 left-4 flex gap-2">
                        <span class="bg-white/80 backdrop-blur-sm px-2 py-0.5 rounded text-[10px] font-bold">NEW</span>
                    </div>
                    <div class="absolute bottom-4 right-4 bg-white/80 backdrop-blur-sm p-1.5 rounded-full">
                        <span class="material-symbols-outlined text-lg">favorite</span>
                    </div>
                </div>

                <!-- Package Info -->
                <div class="p-5">
                    <!-- Category / Tags -->
                    <div class="flex items-center justify-between mb-1">
                        <span id="preview-service-category" class="text-[10px] font-bold text-primary uppercase tracking-wider">Category</span>
                        <div class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-[12px] fill-current text-yellow-500">star</span>
                            <span class="text-[10px] font-bold">New</span>
                        </div>
                    </div>

                    <!-- Package Name -->
                    <h4 id="preview-ser                                                          vice-name" class="font-display text-xl font-bold mb-2">Package Name</h4>

                    <!-- Package Description -->
                    <p id="preview-service-desc" class="text-xs text-[#7e6d6e] line-clamp-2 mb-4">
                        Package description will appear here...
                    </p>

                    <!-- Price -->
                    <div class="flex items-center justify-between mb-6 border-b border-[#eee]">
                        <span id="preview-price" class="text-xl font-bold">$0.00</span>
                        <span class="text-[10px] text-[#7e6d6e]">Starting at</span>
                    </div>

                    <!-- Action Button -->
                    <button class="w-full bg-primary text-white py-3 rounded-xl text-xs font-bold">
                        Book This Package
                    </button>
                </div>

            </div>
        </div>

        <!-- Conversion Tip -->
        <div class="bg-primary/5 border border-primary/10 rounded-xl p-4">
            <div class="flex gap-3">
                <span class="material-symbols-outlined text-primary">tips_and_updates</span>
                <div class="text-xs">
                    <p class="font-bold text-primary mb-1">Conversion Tip</p>
                    <p class="text-[#7e6d6e] leading-relaxed">
                        Packages with at least 3 tiers see higher engagement from clients.
                    </p>
                </div>
            </div>
        </div>

    </div>
</aside>
