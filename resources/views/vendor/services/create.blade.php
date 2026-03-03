@extends('vendor.layouts.app')

@section('title', 'Create New Package Offering')

@section('content')
<main class="max-w-[1440px] mx-auto px-6 py-10">
    <div class="flex flex-col lg:flex-row gap-10">

        <!-- ================= FORM ================= -->
        <div class="flex-grow space-y-10">

            <a href="{{ route('services') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-gray-500 hover:text-primary">
                <span class="material-symbols-outlined">arrow_back</span>
                Back to Inventory
            </a>

            <div>
                <h2 class="text-4xl font-bold mb-1">Create New Package Offering</h2>
                <p class="text-gray-500">Define your packages and configure pricing.</p>
            </div>

            <form method="POST" action="{{ route('services.create.post') }}" enctype="multipart/form-data" class="space-y-10">
                @csrf

                <!-- Packages -->
                <section class="bg-white rounded-2xl p-8 border shadow-sm">
                    <h3 class="text-2xl font-bold mb-6">Package Configuration</h3>

                    <div id="packages-container" class="space-y-6">

                        <!-- Package 1 -->
                        <div class="package-item p-6 rounded-2xl bg-cream/10 border">
                            <h4 class="text-lg font-bold mb-4">Package 1</h4>

                            <input type="text"
                                   name="packages[0][name]"
                                   placeholder="Package name"
                                   class="package-name w-full mb-3 rounded-lg border px-4 py-3"
                                   required>

                            <textarea name="packages[0][description]"
                                      placeholder="Description"
                                      class="package-description w-full mb-3 rounded-lg border px-4 py-2 resize-none"
                                      required></textarea>

                            <input type="number"
                                   name="packages[0][price]"
                                   placeholder="Price"
                                   min="0"
                                   class="package-price w-full rounded-lg border px-4 py-3 font-bold"
                                   required>

                            <input type="file"
                                   name="packages[0][cover_image]"
                                   accept="image/*"
                                   class="package-cover w-full">
                        </div>

                    </div>

                    <button type="button"
                            id="add-package-btn"
                            class="mt-6 bg-primary text-white px-6 py-2 rounded-lg font-bold">
                        + Add Another Package
                    </button>
                </section>

                <button type="submit"
                        class="bg-primary text-white px-6 py-3 rounded-lg font-bold">
                    Save Packages
                </button>
            </form>
        </div>

        <!-- ================= MOBILE PREVIEW ================= -->
        <aside class="w-full lg:w-[400px] shrink-0">
            <div class="sticky top-24 space-y-4">

                <h3 class="text-sm font-bold uppercase text-gray-500 px-2">
                    Live Mobile Preview
                </h3>

                <div class="bg-black p-3 rounded-[3rem] border-[8px] border-gray-800 shadow-xl aspect-[9/18]">
                    <div class="h-full bg-white rounded-[2rem] overflow-y-auto">

                        <!-- Cover Image Section -->
                        <div class="w-full h-40 bg-gray-200 relative overflow-hidden rounded-t-xl">
                            <img id="preview-cover-image"
                                 src=""
                                 class="w-full h-full object-cover"
                                 alt="Package Cover">
                        </div>

                        <div class="p-5">

                            <!-- Tabs -->
                            <div id="preview-packages-tabs"
                                 class="flex gap-3 mb-4 border-b overflow-x-auto"></div>

                            <h4 id="preview-service-name"
                                class="text-lg font-bold mb-2">
                                Package Name
                            </h4>

                            <p id="preview-service-desc"
                               class="text-xs text-gray-500 mb-4">
                                Package description
                            </p>

                            <div class="flex justify-between items-center mb-6">
                                <span id="preview-price"
                                      class="text-xl font-bold">$0.00</span>
                                <span class="text-xs text-gray-400">Starting at</span>
                            </div>

                            <button class="w-full bg-primary text-white py-3 rounded-xl text-xs font-bold">
                                Book This Package
                            </button>

                        </div>
                    </div>
                </div>

            </div>
        </aside>

    </div>
</main>

<!-- ================= SCRIPT ================= -->
<script>
document.addEventListener('DOMContentLoaded', () => {

    const container   = document.getElementById('packages-container');
    const tabs        = document.getElementById('preview-packages-tabs');
    const nameEl      = document.getElementById('preview-service-name');
    const descEl      = document.getElementById('preview-service-desc');
    const priceEl     = document.getElementById('preview-price');
    const coverEl     = document.getElementById('preview-cover-image');
    const addBtn      = document.getElementById('add-package-btn');

    let activeIndex = 0;

    function getPackages() {
        return [...container.querySelectorAll('.package-item')].map(pkg => ({
            name: pkg.querySelector('.package-name')?.value || 'Package',
            desc: pkg.querySelector('.package-description')?.value || 'Description',
            price: pkg.querySelector('.package-price')?.value || '0.00',
            cover: pkg.querySelector('.package-cover')?.files[0] || null,
        }));
    }

    function renderTabs(pkgs) {
        tabs.innerHTML = '';
        pkgs.forEach((pkg, i) => {
            const btn = document.createElement('button');
            btn.textContent = pkg.name;
            btn.className = `
                pb-2 text-[10px] font-bold whitespace-nowrap
                ${i === activeIndex ? 'border-b-2 border-primary text-primary' : 'text-gray-400'}
            `;
            btn.onclick = () => {
                activeIndex = i;
                render();
            };
            tabs.appendChild(btn);
        });
    }

    function render() {
        const pkgs = getPackages();
        if (!pkgs.length) return;

        const pkg = pkgs[activeIndex] || pkgs[0];

        nameEl.textContent  = pkg.name;
        descEl.textContent  = pkg.desc;
        priceEl.textContent = `$${pkg.price}`;

        // Cover image preview
        if (pkg.cover) {
            const reader = new FileReader();
            reader.onload = e => coverEl.src = e.target.result;
            reader.readAsDataURL(pkg.cover);
        } else {
            coverEl.src = ''; // fallback if no image
        }

        renderTabs(pkgs);
    }

    // Listen to changes for live preview
    container.addEventListener('input', render);
    container.addEventListener('change', e => {
        if (e.target.type === 'file') render();
    });

    addBtn.addEventListener('click', () => {
        const index = container.children.length;

        container.insertAdjacentHTML('beforeend', `
            <div class="package-item p-6 rounded-xl bg-gray-50 border">
                <h4 class="text-lg font-bold mb-4">Package ${index + 1}</h4>
                <input type="text" name="packages[${index}][name]"
                       class="package-name w-full mb-3 rounded-lg border px-4 py-3" placeholder="Package name" required>
                <textarea name="packages[${index}][description]"
                          class="package-description w-full mb-3 rounded-lg border px-4 py-2 resize-none" placeholder="Description" required></textarea>
                <input type="number" name="packages[${index}][price]"
                       class="package-price w-full rounded-lg border px-4 py-3 font-bold" placeholder="Price" required>
                <input type="file" name="packages[${index}][cover_image]" class="package-cover w-full">
            </div>
        `);

        activeIndex = index;
        render();
    });

    // Initial render
    render();
});
</script>
@endsection
