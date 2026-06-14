<!DOCTYPE html>
<html class="light" lang="id">

<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar JasaTitip - Personal Shopper Terpercaya</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Inter:wght@400;500;600&display=swap"
        rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet">

    <script>
        tailwind.config = {
            darkMode: 'class',

            theme: {
                extend: {
                    colors: {
                        'secondary-container': '#fea619',
                        'outline-variant': '#c3c6d7',
                        'surface-container-lowest': '#ffffff',
                        'surface-container-high': '#dce9ff',
                        'on-surface': '#0b1c30',
                        'on-surface-variant': '#434655',
                        'on-background': '#0b1c30',
                        'primary-container': '#2563eb',
                        'primary': '#004ac6',
                        'surface': '#f8f9ff',
                        'background': '#f8f9ff',
                        'surface-container': '#e5eeff',
                        'surface-container-low': '#eff4ff',
                        'surface-tint': '#0053db',
                        'on-primary': '#ffffff',
                        'on-primary-container': '#eeefff',
                        'outline': '#737686'
                    },

                    fontFamily: {
                        montserrat: ['Montserrat', 'sans-serif'],
                        inter: ['Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>

    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        .material-symbols-outlined {
            font-variation-settings:
                'FILL' 0,
                'wght' 400,
                'GRAD' 0,
                'opsz' 24;
        }

        .custom-shadow {
            box-shadow:
                0 18px 45px -20px rgba(0, 74, 198, 0.22);
        }

        .promotion-card {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(10px);
        }

        .floating-card {
            background: rgba(255, 255, 255, 0.96);
            box-shadow:
                0 12px 30px rgba(8, 32, 80, 0.18);
        }

        .image-overlay {
            background:
                linear-gradient(180deg,
                    rgba(37, 99, 235, 0) 40%,
                    rgba(8, 35, 104, 0.42) 100%);
        }

        .form-scrollbar::-webkit-scrollbar {
            width: 8px;
        }

        .form-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .form-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }

        .form-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>

<body class="overflow-x-hidden bg-background text-on-background">

    <main class="flex min-h-screen flex-col overflow-x-hidden lg:h-screen lg:min-h-0 lg:flex-row lg:overflow-hidden">

        {{-- =========================================================
    PANEL KIRI
    Desain dibuat konsisten dengan halaman login
========================================================== --}}
        <section class="relative hidden overflow-hidden lg:flex lg:h-screen lg:w-[55%]">
            {{-- Background gambar --}}
            <div class="absolute inset-0">
                <img src="{{ asset('images/register-jastitip.png') }}" alt="Ilustrasi layanan JasaTitip"
                    class="h-full w-full object-cover object-center"
                    onerror="
                this.style.display='none';
                document
                    .getElementById('leftImageFallback')
                    .classList.remove('hidden');
            ">

                {{-- Fallback ketika gambar tidak ditemukan --}}
                <div id="leftImageFallback" class="hidden h-full w-full bg-gradient-to-br from-blue-500 to-blue-800">
                </div>

                {{-- Overlay biru seperti halaman login --}}
                <div class="absolute inset-0 bg-gradient-to-b from-blue-500/80 via-blue-600/88 to-blue-800/95"></div>
            </div>

            {{-- Dekorasi background --}}
            <div class="pointer-events-none absolute inset-0">
                <div class="absolute -left-32 -top-32 h-96 w-96 rounded-full bg-white/10 blur-3xl"></div>

                <div class="absolute -bottom-36 -right-32 h-[420px] w-[420px] rounded-full bg-blue-950/20 blur-3xl">
                </div>

                <div class="absolute right-10 top-10 h-56 w-56 rounded-full border border-white/10"></div>

                <div class="absolute right-20 top-20 h-36 w-36 rounded-full border border-white/10"></div>
            </div>

            {{-- Konten panel kiri --}}
            <div class="relative z-10 flex h-full w-full flex-col justify-center px-12 py-10 text-white xl:px-20">
                {{-- Logo --}}
                <a href="{{ url('/') }}" class="mb-9 inline-flex w-fit items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white text-primary shadow-lg">
                        <span class="material-symbols-outlined text-[26px]">
                            shopping_bag
                        </span>
                    </div>

                    <div>
                        <p class="font-montserrat text-2xl font-bold text-white">
                            JasaTitip
                        </p>

                        <p class="text-xs text-blue-100">
                            Titip mudah, sampai dengan aman
                        </p>
                    </div>
                </a>

                {{-- Judul --}}
                <h1 class="max-w-xl font-montserrat text-[42px] font-bold leading-[1.16] text-white xl:text-[52px]">
                    Titip apa saja,
                    <span class="block text-secondary-container">
                        dari mana saja.
                    </span>
                </h1>

                {{-- Deskripsi --}}
                <p class="mt-5 max-w-lg text-base leading-7 text-blue-50">
                    Bergabunglah untuk memesan kebutuhan Anda atau mulai membantu
                    pengguna lain dan mendapatkan penghasilan sebagai kurir JasaTitip.
                </p>

                {{-- Statistik --}}
                <div class="mt-10 flex items-center gap-12">
                    <div>
                        <p class="font-montserrat text-3xl font-bold text-white">
                            15k+
                        </p>

                        <p class="mt-1 text-sm text-blue-100">
                            Pengguna aktif
                        </p>
                    </div>

                    <div class="h-12 w-px bg-white/20"></div>

                    <div>
                        <p class="font-montserrat text-3xl font-bold text-white">
                            98%
                        </p>

                        <p class="mt-1 text-sm text-blue-100">
                            Kepuasan pengguna
                        </p>
                    </div>
                </div>

                {{-- Keunggulan --}}
                <div class="mt-10 grid max-w-xl grid-cols-3 gap-3">
                    <div class="rounded-xl border border-white/20 bg-white/10 p-4 backdrop-blur-sm">
                        <div
                            class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/15 text-secondary-container">
                            <span class="material-symbols-outlined text-[21px]">
                                verified_user
                            </span>
                        </div>

                        <p class="mt-3 text-sm font-semibold text-white">
                            Aman
                        </p>

                        <p class="mt-1 text-[11px] leading-4 text-blue-100">
                            Data dan pesanan pengguna terlindungi.
                        </p>
                    </div>

                    <div class="rounded-xl border border-white/20 bg-white/10 p-4 backdrop-blur-sm">
                        <div
                            class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/15 text-secondary-container">
                            <span class="material-symbols-outlined text-[21px]">
                                schedule
                            </span>
                        </div>

                        <p class="mt-3 text-sm font-semibold text-white">
                            Cepat
                        </p>

                        <p class="mt-1 text-[11px] leading-4 text-blue-100">
                            Proses pemesanan lebih praktis.
                        </p>
                    </div>

                    <div class="rounded-xl border border-white/20 bg-white/10 p-4 backdrop-blur-sm">
                        <div
                            class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/15 text-secondary-container">
                            <span class="material-symbols-outlined text-[21px]">
                                touch_app
                            </span>
                        </div>

                        <p class="mt-3 text-sm font-semibold text-white">
                            Mudah
                        </p>

                        <p class="mt-1 text-[11px] leading-4 text-blue-100">
                            Semua layanan dalam beberapa langkah.
                        </p>
                    </div>
                </div>

                {{-- Footer panel kiri --}}
                <div
                    class="absolute bottom-8 left-12 right-12 flex items-center justify-between text-[11px] text-blue-100 xl:left-20 xl:right-20">
                    <span>
                        © {{ date('Y') }} JasaTitip
                    </span>

                    <span>
                        Aman • Cepat • Mudah
                    </span>
                </div>
            </div>
        </section>

        {{-- =========================================================
        PANEL FORM
    ========================================================== --}}
        <section
            class="form-scrollbar flex flex-1 justify-center bg-surface px-5 py-6 lg:h-screen lg:items-start lg:overflow-y-auto lg:px-10">
            <div class="my-auto w-full max-w-[430px]">

                {{-- Logo mobile --}}
                <div class="mb-6 flex justify-center lg:hidden">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-2">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary text-white">
                            <span class="material-symbols-outlined">
                                shopping_bag
                            </span>
                        </div>

                        <span class="font-montserrat text-xl font-bold text-primary">
                            JasaTitip
                        </span>
                    </a>
                </div>

                {{-- Kartu form --}}
                <div class="custom-shadow rounded-2xl bg-white p-6">

                    {{-- Header --}}
                    <div class="mb-6 text-center lg:text-left">
                        <h2 class="font-montserrat text-[28px] font-bold leading-9 text-on-surface">
                            Buat Akun Baru
                        </h2>

                        <p class="mt-1.5 text-sm text-on-surface-variant">
                            Lengkapi detail di bawah ini untuk memulai.
                        </p>
                    </div>

                    {{-- Sukses --}}
                    @if (session('success'))
                        <div
                            class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Error --}}
                    @if ($errors->any())
                        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                            <p class="mb-2 font-semibold">
                                Terdapat kesalahan:
                            </p>

                            <ul class="list-disc space-y-1 pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="registrationForm" action="{{ url('/register') }}" method="POST"
                        enctype="multipart/form-data" class="space-y-4">
                        @csrf

                        <input type="hidden" name="role" id="role" value="{{ old('role', 'pemesan') }}">

                        {{-- Pilihan role --}}
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-on-surface-variant">
                                Daftar Sebagai
                            </label>

                            <div class="grid grid-cols-2 gap-2 rounded-lg bg-surface-container p-1">
                                <button id="rolePemesan" type="button" onclick="setRole('pemesan')"
                                    class="flex items-center justify-center gap-2 rounded-md py-2.5 text-sm font-medium transition-all duration-200">
                                    <span class="material-symbols-outlined text-[19px]">
                                        person
                                    </span>

                                    Pemesan
                                </button>

                                <button id="roleKurir" type="button" onclick="setRole('kurir')"
                                    class="flex items-center justify-center gap-2 rounded-md py-2.5 text-sm font-medium transition-all duration-200">
                                    <span class="material-symbols-outlined text-[19px]">
                                        local_shipping
                                    </span>

                                    Kurir
                                </button>
                            </div>
                        </div>

                        {{-- Nama --}}
                        <div class="space-y-1.5">
                            <label for="nama" class="block text-sm font-medium text-on-surface-variant">
                                Nama Lengkap
                            </label>

                            <div class="relative">
                                <span
                                    class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[19px] text-outline">
                                    badge
                                </span>

                                <input id="nama" name="nama" type="text" value="{{ old('nama') }}"
                                    placeholder="Masukkan nama lengkap Anda" required autocomplete="name"
                                    class="w-full rounded-lg border border-outline-variant bg-white py-2.5 pl-10 pr-4 text-sm outline-none transition focus:border-primary focus:ring-2 focus:ring-blue-100">
                            </div>

                            @error('nama')
                                <p class="text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="space-y-1.5">
                            <label for="email" class="block text-sm font-medium text-on-surface-variant">
                                Email
                            </label>

                            <div class="relative">
                                <span
                                    class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[19px] text-outline">
                                    mail
                                </span>

                                <input id="email" name="email" type="email" value="{{ old('email') }}"
                                    placeholder="nama@email.com" required autocomplete="email"
                                    class="w-full rounded-lg border border-outline-variant bg-white py-2.5 pl-10 pr-4 text-sm outline-none transition focus:border-primary focus:ring-2 focus:ring-blue-100">
                            </div>

                            @error('email')
                                <p class="text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Nomor HP --}}
                        <div class="space-y-1.5">
                            <label for="no_hp" class="block text-sm font-medium text-on-surface-variant">
                                Nomor HP
                            </label>

                            <div class="relative">
                                <span
                                    class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[19px] text-outline">
                                    call
                                </span>

                                <input id="no_hp" name="no_hp" type="tel" value="{{ old('no_hp') }}"
                                    placeholder="081234567890" required autocomplete="tel" inputmode="numeric"
                                    class="w-full rounded-lg border border-outline-variant bg-white py-2.5 pl-10 pr-4 text-sm outline-none transition focus:border-primary focus:ring-2 focus:ring-blue-100">
                            </div>

                            @error('no_hp')
                                <p class="text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Field kurir --}}
                        <div id="courierFields" class="hidden space-y-4">

                            {{-- Alamat --}}
                            <div class="space-y-1.5">
                                <label for="alamat" class="block text-sm font-medium text-on-surface-variant">
                                    Alamat Lengkap Kurir
                                </label>

                                <textarea id="alamat" name="alamat" rows="2" placeholder="Masukkan alamat lengkap sesuai domisili"
                                    class="w-full resize-none rounded-lg border border-outline-variant bg-white px-4 py-2.5 text-sm outline-none transition focus:border-primary focus:ring-2 focus:ring-blue-100">{{ old('alamat') }}</textarea>

                                @error('alamat')
                                    <p class="text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- Foto KTP --}}
                            <div class="space-y-1.5">
                                <label for="foto_ktp" class="block text-sm font-medium text-on-surface-variant">
                                    Foto KTP
                                </label>

                                <input id="foto_ktp" name="foto_ktp" type="file"
                                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                    class="w-full rounded-lg border border-outline-variant bg-white px-3 py-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-primary file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-blue-700">

                                <p class="text-[11px] leading-4 text-on-surface-variant">
                                    Foto KTP disimpan secara privat dan hanya
                                    digunakan admin untuk verifikasi.
                                </p>

                                @error('foto_ktp')
                                    <p class="text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- Informasi --}}
                            <div
                                class="flex items-start gap-2 rounded-lg border border-yellow-200 bg-yellow-50 px-3 py-2.5 text-xs text-yellow-800">
                                <span class="material-symbols-outlined mt-0.5 text-[17px]">
                                    verified_user
                                </span>

                                <p>
                                    Akun kurir baru dapat digunakan setelah
                                    disetujui admin.
                                </p>
                            </div>
                        </div>

                        {{-- Password --}}
                        <div class="space-y-1.5">
                            <label for="password" class="block text-sm font-medium text-on-surface-variant">
                                Kata Sandi
                            </label>

                            <div class="relative">
                                <span
                                    class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[19px] text-outline">
                                    lock
                                </span>

                                <input id="password" name="password" type="password"
                                    placeholder="Minimal 6 karakter" required autocomplete="new-password"
                                    class="w-full rounded-lg border border-outline-variant bg-white py-2.5 pl-10 pr-11 text-sm outline-none transition focus:border-primary focus:ring-2 focus:ring-blue-100">

                                <button type="button" onclick="togglePassword()"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-outline transition hover:text-primary"
                                    aria-label="Tampilkan kata sandi">
                                    <span id="passwordIcon" class="material-symbols-outlined text-[20px]">
                                        visibility
                                    </span>
                                </button>
                            </div>

                            @error('password')
                                <p class="text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Persetujuan --}}
                        <div class="flex items-start gap-3 pt-1">
                            <input id="terms" name="terms" type="checkbox" value="1" required
                                {{ old('terms') ? 'checked' : '' }}
                                class="mt-0.5 h-4 w-4 rounded border-outline-variant text-primary focus:ring-primary">

                            <label for="terms" class="text-[11px] leading-4 text-on-surface-variant">
                                Saya menyetujui

                                <a href="#" class="font-semibold text-primary hover:underline">
                                    Syarat &amp; Ketentuan
                                </a>

                                serta

                                <a href="#" class="font-semibold text-primary hover:underline">
                                    Kebijakan Privasi
                                </a>

                                JasaTitip.
                            </label>
                        </div>

                        {{-- Submit --}}
                        <button type="submit"
                            class="w-full rounded-lg bg-primary py-3 text-sm font-semibold text-white shadow-lg shadow-blue-200 transition hover:bg-surface-tint active:scale-[0.98]">
                            Daftar Sekarang
                        </button>
                    </form>

                    {{-- Login --}}
                    <div class="mt-5 text-center">
                        <p class="text-sm text-on-surface-variant">
                            Sudah punya akun?

                            <a href="{{ url('/login') }}" class="font-bold text-primary hover:underline">
                                Masuk
                            </a>
                        </p>
                    </div>
                </div>

                {{-- Footer kanan --}}
                <div class="mt-4 text-center">
                    <p class="text-[11px] text-outline">
                        © {{ date('Y') }} JasaTitip. Semua hak dilindungi.
                    </p>
                </div>
            </div>
        </section>
    </main>

    <script>
        function setRole(role) {
            const btnPemesan = document.getElementById('rolePemesan');
            const btnKurir = document.getElementById('roleKurir');
            const hiddenRole = document.getElementById('role');
            const courierFields = document.getElementById('courierFields');
            const addressInput = document.getElementById('alamat');
            const ktpInput = document.getElementById('foto_ktp');

            const activeClasses = [
                'bg-primary-container',
                'text-white',
                'shadow-sm'
            ];

            const inactiveClasses = [
                'text-on-surface-variant',
                'hover:bg-surface-container-high'
            ];

            hiddenRole.value = role;

            const isCourier = role === 'kurir';

            courierFields.classList.toggle('hidden', !isCourier);

            addressInput.required = isCourier;
            ktpInput.required = isCourier;

            if (role === 'pemesan') {
                btnPemesan.classList.add(...activeClasses);
                btnPemesan.classList.remove(...inactiveClasses);

                btnKurir.classList.add(...inactiveClasses);
                btnKurir.classList.remove(...activeClasses);
            } else {
                btnKurir.classList.add(...activeClasses);
                btnKurir.classList.remove(...inactiveClasses);

                btnPemesan.classList.add(...inactiveClasses);
                btnPemesan.classList.remove(...activeClasses);
            }
        }

        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const passwordIcon = document.getElementById('passwordIcon');

            const isHidden = passwordInput.type === 'password';

            passwordInput.type = isHidden ? 'text' : 'password';

            passwordIcon.textContent = isHidden ?
                'visibility_off' :
                'visibility';
        }

        document.addEventListener('DOMContentLoaded', function() {
            const selectedRole =
                document.getElementById('role').value || 'pemesan';

            setRole(selectedRole);
        });
    </script>

</body>

</html>
