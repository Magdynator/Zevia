<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Admin Console Login - Zafafak Admin</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Manrope:wght@700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#7F3C41",
                        "secondary-rose": "#A7595B",
                        "background-cream": "#EFE1D6",
                        "dark-text": "#161313",
                        ivory: "#FCF8F6"
                    },
                    fontFamily: {
                        sans: ["Inter", "sans-serif"],
                        display: ["Manrope", "sans-serif"]
                    },
                    borderRadius: {
                        DEFAULT: "0.25rem",
                        lg: "0.5rem",
                        xl: "0.75rem",
                        "2xl": "1rem"
                    }
                }
            }
        }
    </script>

    <style type="text/tailwindcss">
        body {
            font-family: 'Inter', sans-serif;
        }
        .display-font {
            font-family: 'Manrope', sans-serif;
        }
        .login-card {
            box-shadow: 0 10px 25px -5px rgba(127, 60, 65, 0.1),
                        0 8px 10px -6px rgba(127, 60, 65, 0.1);
        }
    </style>
</head>

<body class="bg-background-cream min-h-screen flex items-center justify-center p-6 text-dark-text">

<div class="w-full max-w-[440px]">
    <div class="bg-white rounded-2xl p-8 md:p-12 login-card">

        <div class="flex flex-col items-center mb-10 text-center">
            <div class="size-16 bg-primary rounded-xl flex items-center justify-center text-white mb-6 shadow-lg shadow-primary/20">
                <span class="material-symbols-outlined text-4xl">favorite</span>
            </div>
            <h1 class="display-font text-2xl font-extrabold tracking-tight text-primary">Zafafak</h1>
            <p class="text-sm font-semibold text-primary/60 tracking-widest uppercase mt-1">
                Administrative Console
            </p>
        </div>

        <form method="POST" action="{{ route('admin.login') }}" class="space-y-6">
            @csrf

            <!-- Email -->
            <div class="space-y-2">
                <label for="email" class="text-xs font-bold text-primary/80 uppercase tracking-wider px-1">
                    Admin Email
                </label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-primary/40">
                        <span class="material-symbols-outlined text-[20px]">mail</span>
                    </div>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        placeholder="admin@zafafak.com"
                        required
                        class="block w-full pl-11 pr-4 py-3 bg-background-cream/30 border border-primary/10 rounded-xl
                               focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all
                               placeholder:text-primary/30 text-sm font-medium"
                    />
                </div>
            </div>

            <!-- Password -->
            <div class="space-y-2">
                <label for="password" class="text-xs font-bold text-primary/80 uppercase tracking-wider px-1">
                    Secure Password
                </label>
                <div class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-primary/40">
                        <span class="material-symbols-outlined text-[20px]">lock_person</span>
                    </div>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        placeholder="••••••••••••"
                        required
                        class="block w-full pl-11 pr-12 py-3 bg-background-cream/30 border border-primary/10 rounded-xl
                               focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all
                               placeholder:text-primary/30 text-sm font-medium"
                    />
                    <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center text-primary/40 hover:text-primary">
                        <span class="material-symbols-outlined text-[20px]">visibility</span>
                    </button>
                </div>
            </div>

            <!-- Submit -->
            <button
                type="submit"
                class="w-full bg-primary text-white font-bold py-3.5 rounded-xl shadow-lg shadow-primary/25
                       hover:bg-primary/90 hover:-translate-y-0.5 active:translate-y-0 transition-all
                       flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[20px]">verified_user</span>
                Authorize Access
            </button>

            <div class="flex flex-col items-center gap-4 pt-4">
                <a href="#" class="text-secondary-rose text-sm font-semibold hover:text-primary transition-colors">
                    Forgot Password?
                </a>
                <div class="flex items-center gap-2 py-2 px-4 bg-primary/5 rounded-full">
                    <span class="material-symbols-outlined text-[16px] text-primary">security</span>
                    <span class="text-[10px] font-bold text-primary/60 uppercase tracking-widest">
                        Secure Access Only
                    </span>
                </div>
            </div>
        </form>
    </div>

    <footer class="mt-8 text-center">
        <p class="text-[11px] font-bold text-primary/40 uppercase tracking-[0.15em]">
            © 2024 Zafafak Internal Systems • Authorization Required
        </p>
    </footer>
</div>

</body>
</html>
