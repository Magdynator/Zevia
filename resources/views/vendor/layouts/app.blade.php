<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>@yield('title', 'Zevia Vendor Dashboard')</title>

    {{-- Tailwind --}}
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Sharp" rel="stylesheet" />

    {{-- Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&family=Noto+Serif:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

    {{-- Tailwind Config --}}
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#803c42",
                        "primary-dark": "#662f34",
                        "accent-brass": "#A89060",
                        "accent-sage": "#6D876F",
                        "cream-base": "#EFE1D6",
                        "background-light": "#FAF8F5",
                        "background-dark": "#1d1516",
                    },
                    fontFamily: {
                        display: ["Manrope", "sans-serif"],
                        serif: ["Noto Serif", "serif"]
                    },
                    borderRadius: {
                        DEFAULT: "0.25rem",
                        lg: "0.5rem",
                        xl: "0.75rem",
                        full: "9999px"
                    },
                },
            },
        }
    </script>

    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24;
        }
        body { font-family: 'Manrope', sans-serif; }
        .serif-heading { font-family: 'Noto Serif', serif; }
    </style>

    @stack('styles')
</head>

<body class="bg-background-light dark:bg-background-dark text-[#161313] dark:text-[#FAF8F5]">

<div class="flex h-screen overflow-hidden">
    {{-- GLOBAL SIDEBAR --}}
    @include('vendor.layouts.partials.sidebar')

    {{-- PAGE CONTENT --}}
    <main class="flex-1 flex flex-col overflow-y-auto">
        @yield('content')
    </main>
</div>

{{-- Alpine.js - Load ONCE at the end --}}
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

{{-- Page Scripts --}}
@stack('scripts')

</body>

</html>