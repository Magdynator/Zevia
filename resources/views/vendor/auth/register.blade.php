{{-- resources/views/vendor/register.blade.php --}}
<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Vendor Detailed Registration | Zevia</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&amp;family=Noto+Serif:ital,wght@0,400;0,700;1,400&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#7F3C41",
                        "primary-dark": "#662f34",
                        "accent-brass": "#A89060",
                        "cream-base": "#EFE1D6",
                        "background-light": "#FAF8F5",
                    },
                    fontFamily: {
                        "sans": ["Inter", "sans-serif"],
                        "serif": ["Noto Serif", "serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                    },
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body {
            font-family: 'Inter', sans-serif;
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #7F3C41;
            border-radius: 10px;
        }
    </style>
</head>
<body class="bg-white text-[#161313] h-screen overflow-hidden">

<div class="flex h-full w-full">
    {{-- Left Banner --}}
    <div class="hidden lg:flex lg:w-1/2 relative">
        <div class="absolute inset-0 bg-primary mix-blend-multiply opacity-80 z-10"></div>
        <img alt="Elegant Wedding Background" class="absolute inset-0 w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAFQlXkCyrNx50NOU84JkTt2lMUL5tI_nOl19S50Afa0w_OC7r2y89QwHqjtX773yB7360nKXRENdilXAvu2B_ZjUzwc-PbuVGcrMDk35ea3bArhEVfglTs0TCSbdS7dYprPMTkN_TptPPEk2KuU0T4PClkxf63SG2MXHJF4OFIVTC5qAPgRnS_iFde9s6Xdpinu03wLNMAF80h9nICjdNZuHvWUhsVQ2JSDzLh_SkTlrGD7gP8r29fa04BCcWYPVN4scp-ZG1Tsy4"/>
        <div class="relative z-20 flex flex-col justify-between p-12 h-full text-white">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-white flex items-center justify-center text-primary font-bold text-2xl">Z</div>
                <span class="text-2xl font-bold tracking-tight">Zafafak</span>
            </div>
            <div>
                <h1 class="font-serif text-5xl font-bold leading-tight mb-6">Partner with Elegance</h1>
                <p class="text-xl text-white/90 max-w-md font-light">
                    Join the most exclusive network of wedding professionals and reach couples planning their dream day.
                </p>
            </div>
            <div class="text-sm text-white/60">
                © 2024 Zafafak Vendor Portal. All rights reserved.
            </div>
        </div>
    </div>

    {{-- Registration Form --}}
    <div class="w-full lg:w-1/2 flex flex-col h-full bg-white overflow-y-auto custom-scrollbar">
        <div class="max-w-xl mx-auto py-16 px-8 w-full">
            {{-- Header --}}
            <div class="mb-10">
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Vendor Registration</h2>
                <p class="text-gray-500">Complete your profile to start receiving booking inquiries.</p>
            </div>

            <form method="POST" action="{{ route('vendor.register') }}" class="space-y-10" enctype="multipart/form-data">
                @csrf

                {{-- Basic Account Info --}}
                <section>
                    <h3 class="text-xs font-bold uppercase tracking-widest text-primary mb-6 flex items-center gap-2">
                        <span class="material-symbols-outlined text-lg">person</span> Basic Account Information
                    </h3>
                    <div class="grid grid-cols-1 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Full Name</label>
                            <input name="name" class="w-full border-gray-200 rounded-lg p-3 focus:ring-primary focus:border-primary" placeholder="John Doe" type="text" value="{{ old('name') }}" required/>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Email Address</label>
                                <input name="email" class="w-full border-gray-200 rounded-lg p-3 focus:ring-primary focus:border-primary" placeholder="john@example.com" type="email" value="{{ old('email') }}" required/>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
                                <input name="password" class="w-full border-gray-200 rounded-lg p-3 focus:ring-primary focus:border-primary" placeholder="••••••••" type="password" required/>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Professional Field</label>
                            <select name="professional_field" class="w-full border-gray-200 rounded-lg p-3 focus:ring-primary focus:border-primary">
                                <option value="">Select your specialty</option>
                                    @foreach(['Sound system', 'Light system', 'Photographer', 'Makeup Artist', 'Hairdresser', 'Catering', 'Decoration', 'Venu', 'Atelier'] as $field)
                                    <option value="{{ $field }}" @selected(old('professional_field') == $field)>{{ $field }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </section>

                {{-- Identity & Profile --}}
                <section>
                    <h3 class="text-xs font-bold uppercase tracking-widest text-primary mb-6 flex items-center gap-2">
                        <span class="material-symbols-outlined text-lg">badge</span> Identity & Profile
                    </h3>
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Profile Picture</label>
                            <div class="flex items-center gap-4">
                                <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center border-2 border-dashed border-gray-300">
                                    <span class="material-symbols-outlined text-gray-400">add_a_photo</span>
                                </div>
                                <button class="text-sm font-medium text-primary hover:text-primary-dark" type="button">Upload Image</button>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">National ID Number</label>
                                <input name="national_id_number" class="w-full border-gray-200 rounded-lg p-3 focus:ring-primary focus:border-primary" placeholder="Enter ID number" type="text" value="{{ old('national_id_number') }}" required/>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">National ID (Front)</label>
                                <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-200 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <span class="material-symbols-outlined text-gray-400 mb-2">upload_file</span>
                                        <p class="text-xs text-gray-500">Upload Front Side</p>
                                    </div>
                                    <input name="national_id_front" class="hidden" type="file"/>
                                </label>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">National ID (Back)</label>
                                <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-200 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <span class="material-symbols-outlined text-gray-400 mb-2">upload_file</span>
                                        <p class="text-xs text-gray-500">Upload Back Side</p>
                                    </div>
                                    <input name="national_id_back" class="hidden" type="file"/>
                                </label>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Contact & Social --}}
                <section>
                    <h3 class="text-xs font-bold uppercase tracking-widest text-primary mb-6 flex items-center gap-2">
                        <span class="material-symbols-outlined text-lg">public</span> Contact & Social Presence
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Mobile Number</label>
                            <input name="mobile" class="w-full border-gray-200 rounded-lg p-3 focus:ring-primary focus:border-primary" placeholder="+20 123 456 7890" type="tel" value="{{ old('mobile') }}" required/>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">City</label>
                            <select name="city" class="w-full border-gray-200 rounded-lg p-3 focus:ring-primary focus:border-primary">
                                @foreach(['Cairo', 'Alexandria', 'Giza', 'Other'] as $city)
                                    <option value="{{ $city }}" @selected(old('city') == $city)>{{ $city }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mt-5 space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Instagram Profile</label>
                            <div class="flex">
                                <span class="inline-flex items-center px-3 rounded-l-lg border border-r-0 border-gray-200 bg-gray-50 text-gray-500 text-sm">@</span>
                                <input name="instagram" class="flex-1 border-gray-200 rounded-r-lg p-3 focus:ring-primary focus:border-primary" placeholder="username" type="text" value="{{ old('instagram') }}"/>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Facebook / Website URL</label>
                            <input name="website" class="w-full border-gray-200 rounded-lg p-3 focus:ring-primary focus:border-primary" placeholder="https://..." type="url" value="{{ old('website') }}"/>
                        </div>
                    </div>
                </section>

                {{-- Submit --}}
                <div class="pt-6">
                    <button class="w-full bg-primary hover:bg-primary-dark text-white font-bold py-4 px-6 rounded-lg shadow-lg shadow-primary/20 transition-all transform active:scale-[0.98]" type="submit">
                        Create Account
                    </button>
                    <p class="text-center text-sm text-gray-500 mt-6">
                        Already have an account? <a class="text-primary font-bold hover:underline" href="{{ route('login') }}">Log in</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
