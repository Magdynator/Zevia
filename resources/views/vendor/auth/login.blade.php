<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Zevia Vendor Portal - Login</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Noto+Serif:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#7F3C41",
                        "primary-dark": "#662f34",
                        "rose-accent": "#D4A373",
                        "cream-base": "#EFE1D6",
                        "background-light": "#FAF8F5",
                    },
                    fontFamily: {
                        sans: ["Inter", "sans-serif"],
                        serif: ["Noto Serif", "serif"]
                    }
                }
            }
        }
    </script>

    <style type="text/tailwindcss">
        @layer base {
            body {
                @apply font-sans antialiased text-[#161313];
            }
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .bg-overlay {
            background-color: rgba(127, 60, 65, 0.85);
        }
    </style>
</head>

<body class="bg-background-light">

<div class="flex min-h-screen">

    <!-- LEFT IMAGE / BRAND -->
    <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-primary">
        <div class="absolute inset-0 bg-cover bg-center"
             style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAIAYdaUKfZhD3R_wq8un3-rC7uH78u0kdpLhv22Cgan4U3GjosNtACgEKzzXFgA0Ikq33hB87ERkVBtoL7StFaBMO28sGlsfNS7KAuufDYuRA9fzLVsmTHynqf71rILnR1uj6VZxbNiZfB5cYtsZy3qxaAwPFY-SGfeRZPfTsGy1b-zcXlHwX_YEnN4FhMihZghJteCCPztgmY4KTxr7yHQFICEZkm22-5Jz0M_LtxsL6CAo3Gc_LA_rNX4kRs6vqVSWYMPgasYe4');">
        </div>
        <div class="absolute inset-0 bg-overlay"></div>

        <div class="relative z-10 flex flex-col items-center justify-center w-full h-full p-12 text-white text-center">
            <div class="mb-8">
                <h1 class="text-5xl font-serif font-bold">Zevia</h1>
                <div class="h-1 w-12 bg-rose-accent mx-auto mt-4 rounded-full"></div>
            </div>

            <p class="text-white/70 text-lg max-w-md">
                Join our exclusive network of wedding professionals and grow your business.
            </p>
        </div>
    </div>

    <!-- RIGHT LOGIN FORM -->
    <div class="w-full lg:w-1/2 flex items-center justify-center bg-white p-8 md:p-16 lg:p-24">

        <div class="w-full max-w-md">

            <div class="lg:hidden mb-12 flex flex-col items-center">
                <div class="w-12 h-12 rounded-full bg-primary flex items-center justify-center text-white font-bold text-xl mb-3">Z</div>
                <h1 class="text-3xl font-serif font-bold text-primary">Zafafak</h1>
                <p class="text-gray-500 mt-2">Vendor Portal Access</p>
            </div>
<div class="mb-10 text-center">
    <img
        src="{{ asset('images/logo.png') }}"
        class="w-24 h-24 md:w-28 md:h-28 lg:w-32 lg:h-32 object-contain mx-auto mb-4"
        alt="Zevia Logo"
    >
    <h2 class="text-3xl font-bold mb-2">Welcome Back</h2>
    <p class="text-gray-500">Please login to continue</p>
</div>




            <!-- ERROR MESSAGE -->
            @if ($errors->any())
                <div class="mb-6 bg-red-50 text-red-600 p-4 rounded-lg text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- LOGIN FORM -->
            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-sm font-semibold mb-2">Email Address</label>
                    <input
                        type="email"
                        name="email"
                        required
                        placeholder="vendor@test.com"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:ring-primary focus:border-primary"
                    />
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">Password</label>
                    <input
                        type="password"
                        name="password"
                        required
                        placeholder="password123"
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:ring-primary focus:border-primary"
                    />
                </div>
        <input type="hidden" name="idToken" id="idToken">


                <button type="submit"
                        class="w-full bg-primary hover:bg-primary-dark text-white font-bold py-4 rounded-lg shadow-lg transition">
                    Login to Portal
                </button>
            </form>

            <p class="text-xs text-gray-400 text-center mt-8">
                Test login: vendor@test.com / password123
            </p>

        </div>
    </div>
</div>
<script type="module">
import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
import { getAuth, signInWithEmailAndPassword } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-auth.js";

const firebaseConfig = {
    apiKey: "xxxx",
    authDomain: "xxxx.firebaseapp.com",
    projectId: "xxxx",
};

const app = initializeApp(firebaseConfig);
const auth = getAuth(app);

const form = document.getElementById('loginForm');

form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;

    try {
        const userCredential = await signInWithEmailAndPassword(auth, email, password);
        const idToken = await userCredential.user.getIdToken();

        // 🔥 حط التوكن في input hidden
        document.getElementById('idToken').value = idToken;

        // ابعت الفورم بعد ما التوكن يتحط
        form.submit();

    } catch (error) {
        alert('Firebase login failed');
        console.error(error);
    }
});
</script>

</body>
</html>
