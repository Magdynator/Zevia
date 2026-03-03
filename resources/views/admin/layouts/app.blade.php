<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard Overview - Zafafak Admin')</title>

    <!-- TailwindCSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    <!-- Alpine.js for dropdowns/modals -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <!-- Tailwind Config -->
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#7F3C41",
                        "background-light": "#EFE1D6",
                        "background-dark": "#1c1718",
                        "rose-deep": "#DCADB6",
                        "rose-pale": "#F6D9DF",
                        "ivory": "#FCF8F6"
                    },
                    fontFamily: { "display": ["Manrope", "sans-serif"] },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>

    <!-- Custom Styles -->
    <style>
        body { font-family: 'Manrope', sans-serif; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #7F3C4144; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #7F3C41; }
        .chart-gradient { background: linear-gradient(180deg, rgba(127, 60, 65, 0.1) 0%, rgba(246, 217, 223, 0) 100%); }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark min-h-screen text-[#161313] dark:text-[#f3f1f2]">

<div class="flex flex-col min-h-screen">
    <!-- Navbar -->
    @include('admin.partials.navbar')

    <!-- Page content -->
    <main class="flex-1 px-4 md:px-10 lg:px-20 py-8 max-w-[1600px] mx-auto w-full">
        @yield(section: 'content')
    </main>

    <!-- Footer -->
    @include('admin.partials.footer')
</div>
</body>
</html>
