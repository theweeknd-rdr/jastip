<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Masuk | Global Linkage Jasa Titip</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .glass-panel {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
    </style>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'inverse-primary': '#b4c5ff',
                        'surface-bright': '#f8f9ff',
                        'error-container': '#ffdad6',
                        'background': '#f8f9ff',
                        'on-primary-fixed': '#00174b',
                        'surface-variant': '#d3e4fe',
                        'secondary-fixed': '#ffddb8',
                        'surface-container': '#e5eeff',
                        'tertiary-container': '#007d55',
                        'on-tertiary-container': '#bdffdb',
                        'on-secondary-fixed': '#2a1700',
                        'on-surface': '#0b1c30',
                        'tertiary': '#006242',
                        'primary': '#004ac6',
                        'on-error-container': '#93000a',
                        'on-error': '#ffffff',
                        'surface-container-high': '#dce9ff',
                        'secondary-fixed-dim': '#ffb95f',
                        'surface-container-highest': '#d3e4fe',
                        'on-secondary': '#ffffff',
                        'on-secondary-fixed-variant': '#653e00',
                        'on-primary-fixed-variant': '#003ea8',
                        'inverse-on-surface': '#eaf1ff',
                        'tertiary-fixed': '#6ffbbe',
                        'on-secondary-container': '#684000',
                        'secondary': '#855300',
                        'on-primary': '#ffffff',
                        'on-tertiary-fixed-variant': '#005236',
                        'surface-tint': '#0053db',
                        'surface-container-low': '#eff4ff',
                        'on-tertiary': '#ffffff',
                        'primary-fixed': '#dbe1ff',
                        'outline': '#737686',
                        'outline-variant': '#c3c6d7',
                        'surface-container-lowest': '#ffffff',
                        'secondary-container': '#fea619',
                        'on-surface-variant': '#434655',
                        'primary-fixed-dim': '#b4c5ff',
                        'tertiary-fixed-dim': '#4edea3',
                        'surface-dim': '#cbdbf5',
                        'on-tertiary-fixed': '#002113',
                        'on-primary-container': '#eeefff',
                        'on-background': '#0b1c30',
                        'error': '#ba1a1a',
                        'inverse-surface': '#213145',
                        'surface': '#f8f9ff',
                        'primary-container': '#2563eb'
                    },
                    borderRadius: {
                        DEFAULT: '0.25rem',
                        lg: '0.5rem',
                        xl: '0.75rem',
                        full: '9999px'
                    },
                    spacing: {
                        base: '8px',
                        'margin-mobile': '16px',
                        'container-max': '1280px',
                        'stack-lg': '48px',
                        'margin-desktop': '40px',
                        'stack-sm': '12px',
                        'stack-md': '24px',
                        gutter: '24px'
                    },
                    fontFamily: {
                        'headline-md': ['Montserrat'],
                        'headline-lg-mobile': ['Montserrat'],
                        'body-lg': ['Inter'],
                        'body-md': ['Inter'],
                        'label-sm': ['Inter'],
                        'headline-lg': ['Montserrat'],
                        'label-md': ['Inter'],
                        'display-lg': ['Montserrat']
                    },
                    fontSize: {
                        'headline-md': ['24px', {'lineHeight': '32px', 'fontWeight': '600'}],
                        'headline-lg-mobile': ['24px', {'lineHeight': '32px', 'fontWeight': '600'}],
                        'body-lg': ['18px', {'lineHeight': '28px', 'fontWeight': '400'}],
                        'body-md': ['16px', {'lineHeight': '24px', 'fontWeight': '400'}],
                        'label-sm': ['12px', {'lineHeight': '16px', 'fontWeight': '600'}],
                        'headline-lg': ['32px', {'lineHeight': '40px', 'letterSpacing': '-0.01em', 'fontWeight': '600'}],
                        'label-md': ['14px', {'lineHeight': '20px', 'letterSpacing': '0.01em', 'fontWeight': '500'}],
                        'display-lg': ['48px', {'lineHeight': '56px', 'letterSpacing': '-0.02em', 'fontWeight': '700'}]
                    }
                },
            },
        }
    </script>
</head>
<body class="bg-background text-on-surface font-body-md">
{{-- LAYOUT LOGIN: Membagi panel promosi dan form autentikasi. --}}
<main class="min-h-screen flex items-stretch overflow-hidden">
    {{-- PANEL PROMOSI: Informasi layanan pada layar desktop. --}}
    <div class="hidden lg:flex lg:w-1/2 relative bg-primary-container overflow-hidden items-center justify-center">
        <img alt="Personal Shopper Experience" class="absolute inset-0 w-full h-full object-cover opacity-60 mix-blend-overlay" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDonTL6c-JH7BLfIot64FKwarTMrdO8f1VJyZHy7Q2Fppr3YwnNqKtG-CFSQO5JzYt9e_DHwYGy84-7nFWVsuI-AyrCEX9iBQaSVp5_6VaxwxdHdWHLLoXqlbHqzbYn4sWybc0Q0zIXy5TNsaPpQ8fDbVSnRg75ad7lvYCuTM7E1795FbtENxd8Cn10QazCdtND2cjGsmcNbQqAbLATkucaElG-mx4OsduclFk6ufJfkRbsVx2On8ne0K0MwvPI3gpereJ95kHDVEjH" />
        <div class="absolute inset-0 bg-linear-to-t from-primary/80 to-transparent"></div>
        <div class="relative z-10 px-margin-desktop text-white max-w-xl">
            <div class="mb-stack-md flex items-center gap-base">
                <div class="w-12 h-12 rounded-xl bg-white flex items-center justify-center text-primary shadow-lg animate-float">
                    <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">shopping_bag</span>
                </div>
                <span class="font-headline-md text-headline-md tracking-tight font-bold">Global Linkage</span>
            </div>
            <h1 class="font-display-lg text-display-lg mb-stack-sm leading-tight">Titip apa saja, dari mana saja.</h1>
            <p class="font-body-lg text-body-lg opacity-90">Masuk ke akun Anda untuk memantau status belanjaan atau mulai membantu orang lain mendapatkan barang impian mereka.</p>
            <div class="mt-stack-lg flex gap-gutter">
                <div class="flex flex-col">
                    <span class="font-headline-md text-headline-md">15k+</span>
                    <span class="font-label-md text-label-md opacity-70">Shoppers Aktif</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-headline-md text-headline-md">98%</span>
                    <span class="font-label-md text-label-md opacity-70">Kepuasan Pelanggan</span>
                </div>
            </div>
        </div>
        <div class="absolute top-20 right-20 w-32 h-32 bg-secondary-container/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-40 left-10 w-48 h-48 bg-tertiary-fixed/10 rounded-full blur-3xl"></div>
    </div>

    {{-- PANEL LOGIN: Form masuk untuk admin, pemesan, dan kurir. --}}
    <div class="w-full lg:w-1/2 flex flex-col justify-center items-center p-margin-mobile md:p-margin-desktop bg-surface-container-lowest">
        <div class="w-full max-w-md">
            <div class="lg:hidden mb-stack-lg flex items-center justify-center gap-base">
                <span class="material-symbols-outlined text-primary text-4xl" style="font-variation-settings: 'FILL' 1;">shopping_bag</span>
                <span class="font-headline-md text-headline-md text-primary font-bold">Global Linkage</span>
            </div>

            <div class="mb-stack-lg">
                <h2 class="font-headline-lg text-headline-lg text-on-surface mb-2">Selamat Datang Kembali</h2>
                <p class="font-body-md text-on-surface-variant">Silakan masukkan detail akun Anda untuk melanjutkan.</p>
            </div>

            {{-- NOTIFIKASI: Menampilkan pesan sukses atau kesalahan autentikasi. --}}
            @if (session('success'))
                <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            {{-- FORM LOGIN: Mengirim email dan password ke AuthController. --}}
            <form action="{{ url('/login') }}" class="space-y-stack-md" method="POST">
                @csrf

                <div class="space-y-2">
                    <label class="font-label-md text-label-md text-on-surface" for="email">Alamat Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-outline">
                            <span class="material-symbols-outlined text-xl">mail</span>
                        </div>
                        <input class="w-full pl-10 pr-4 py-3 bg-surface-container-low border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary focus:border-primary transition-all font-body-md outline-none" id="email" name="email" placeholder="nama@email.com" required type="email" value="{{ old('email') }}" />
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="flex justify-between items-center">
                        <label class="font-label-md text-label-md text-on-surface" for="password">Kata Sandi</label>
                        <a class="font-label-md text-label-md text-primary hover:underline transition-all" href="#">Lupa Kata Sandi?</a>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-outline">
                            <span class="material-symbols-outlined text-xl">lock</span>
                        </div>
                        <input class="w-full pl-10 pr-12 py-3 bg-surface-container-low border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary focus:border-primary transition-all font-body-md outline-none" id="password" name="password" placeholder="••••••••" required type="password" />
                        <button class="absolute inset-y-0 right-0 pr-3 flex items-center text-outline-variant hover:text-outline transition-colors" id="toggle-password" type="button">
                            <span class="material-symbols-outlined text-xl" id="password-toggle">visibility</span>
                        </button>
                    </div>
                </div>

                <div class="flex items-center">
                    <input class="w-4 h-4 text-primary border-outline-variant rounded focus:ring-primary" id="remember" name="remember" type="checkbox" />
                    <label class="ml-2 font-label-md text-label-md text-on-surface-variant cursor-pointer" for="remember">Ingat Saya</label>
                </div>

                <button class="w-full py-4 bg-primary text-on-primary font-label-md text-label-md rounded-lg shadow-[0px_10px_20px_rgba(0,74,198,0.15)] hover:bg-primary/90 hover:scale-[1.01] active:scale-[0.99] transition-all flex items-center justify-center gap-2" type="submit">
                    Masuk ke Akun
                    <span class="material-symbols-outlined text-lg">arrow_forward</span>
                </button>
            </form>

            <div class="relative my-stack-lg">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-outline-variant"></div>
                </div>
                <div class="relative flex justify-center">
                    <span class="px-4 bg-surface-container-lowest text-label-sm text-outline font-label-sm">Atau masuk dengan</span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-gutter">
                <button class="flex items-center justify-center py-3 border border-outline-variant rounded-lg hover:bg-surface-container-low transition-all" type="button">
                    <img alt="Google" class="w-5 h-5 mr-2" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCYuSQ9iEpqqN2PnXLfnqnzvKm83CS1usD4TDGyJnqNDSSUghkPNPi6aNDJ8mLL8NPVQ69kdfvQojf4AMLTglte_uwOBVJ4qzme1L5Kq_F9jly0DKWZM86ToV7GbSufPdmwU3v5i3LyEoU0PdotJQywQJVQ4MSwVd6tRy0LN6zpghjsMaLGVz3v0Pz8S5_LuYZWBP58aCjAQmcwDEQ8zua8M7JfLJZrTqpP3F0HYvAT55GgHuBrqxz8C2QMGbC8qjbxgxoMOnUnBBJk" />
                    <span class="font-label-md text-label-md text-on-surface">Google</span>
                </button>
                <button class="flex items-center justify-center py-3 border border-outline-variant rounded-lg hover:bg-surface-container-low transition-all" type="button">
                    <span class="material-symbols-outlined text-xl text-blue-600 mr-2" style="font-variation-settings: 'FILL' 1;">social_leaderboard</span>
                    <span class="font-label-md text-label-md text-on-surface">Facebook</span>
                </button>
            </div>

            <p class="mt-stack-lg text-center font-body-md text-on-surface-variant">
                Belum punya akun?
                <a class="text-primary font-bold hover:underline" href="{{ url('/register') }}">Daftar Sekarang</a>
            </p>

            <div class="mt-stack-lg pt-stack-md border-t border-outline-variant flex flex-wrap justify-center gap-gutter text-label-sm text-outline">
                <a class="hover:text-primary transition-colors" href="#">Bantuan</a>
                <a class="hover:text-primary transition-colors" href="#">Privasi</a>
                <a class="hover:text-primary transition-colors" href="#">Ketentuan</a>
            </div>
        </div>
    </div>
</main>

{{-- SCRIPT LOGIN: Mengatur visibilitas password dan efek fokus input. --}}
<script>
    // Mendaftarkan interaksi password dan penanda fokus setelah halaman siap.
    document.addEventListener('DOMContentLoaded', () => {
        const passwordInput = document.getElementById('password');
        const passwordIcon = document.getElementById('password-toggle');
        const togglePasswordButton = document.getElementById('toggle-password');
        const inputs = document.querySelectorAll('input');

        togglePasswordButton.addEventListener('click', () => {
            const showPassword = passwordInput.type === 'password';
            passwordInput.type = showPassword ? 'text' : 'password';
            passwordIcon.innerText = showPassword ? 'visibility_off' : 'visibility';
        });

        inputs.forEach(input => {
            input.addEventListener('focus', () => {
                input.parentElement.classList.add('shadow-md');
            });
            input.addEventListener('blur', () => {
                input.parentElement.classList.remove('shadow-md');
            });
        });
    });
</script>
</body>
</html>
