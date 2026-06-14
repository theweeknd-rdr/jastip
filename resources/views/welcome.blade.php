<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jastipin Bojongsoang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(circle at top, rgba(37, 99, 235, 0.12), transparent 32%),
                linear-gradient(180deg, #f8fbff 0%, #eef4ff 100%);
            color: #0f172a;
        }
        .display-font {
            font-family: 'Montserrat', sans-serif;
        }
        .glass {
            background: rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.45);
        }
    </style>
</head>
<body class="min-h-screen">
    {{-- HEADER: Navigasi landing page dan akses menuju autentikasi. --}}
    <header class="sticky top-0 z-50 border-b border-white/60 bg-white/75 backdrop-blur-xl">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 lg:px-10">
            <div>
                <p class="display-font text-2xl font-extrabold text-blue-700">Jastipin</p>
                <p class="text-xs font-medium uppercase tracking-[0.28em] text-slate-500">Bojongsoang</p>
            </div>
            <nav class="hidden items-center gap-8 md:flex">
                <a class="font-medium text-slate-600 transition hover:text-blue-700" href="#hero">Beranda</a>
                <a class="font-medium text-slate-600 transition hover:text-blue-700" href="#layanan">Layanan</a>
                <a class="font-medium text-slate-600 transition hover:text-blue-700" href="#alur">Alur</a>
                <a class="font-medium text-slate-600 transition hover:text-blue-700" href="#kontak">Kontak</a>
            </nav>
            <div class="flex items-center gap-3">
                <a href="{{ url('/login') }}" class="rounded-full border border-blue-700 px-5 py-2 text-sm font-semibold text-blue-700 transition hover:bg-blue-50">Login</a>
                <a href="{{ url('/register') }}" class="rounded-full bg-blue-700 px-5 py-2 text-sm font-semibold text-white shadow-lg shadow-blue-700/20 transition hover:bg-blue-800">Daftar</a>
            </div>
        </div>
    </header>

    <main id="hero">
        {{-- HERO: Memperkenalkan layanan utama dan area operasional. --}}
        <section class="mx-auto grid max-w-7xl gap-10 px-6 py-16 lg:grid-cols-[1.15fr_0.85fr] lg:px-10 lg:py-24">
            <div class="flex flex-col justify-center">
                <span class="inline-flex w-fit rounded-full bg-blue-100 px-4 py-2 text-sm font-semibold text-blue-700">Layanan titip lokal khusus Bojongsoang</span>
                <h1 class="display-font mt-6 max-w-2xl text-4xl font-extrabold leading-tight text-slate-900 md:text-5xl">
                    Titip beli barang lebih mudah untuk warga <span class="text-blue-700">Bojongsoang</span>
                </h1>
                <p class="mt-5 max-w-xl text-lg leading-8 text-slate-600">
                    Jastipin fokus membantu kebutuhan belanja, titip ambil, dan pengantaran dalam lingkungan Bojongsoang. Cocok untuk warga, mahasiswa, dan pelaku usaha lokal yang butuh layanan cepat dan jelas.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ url('/register') }}" class="rounded-full bg-slate-900 px-7 py-3.5 text-center text-sm font-semibold text-white shadow-lg shadow-slate-900/15 transition hover:-translate-y-0.5 hover:bg-slate-800">Mulai Daftar</a>
                    <a href="#layanan" class="rounded-full border border-slate-300 bg-white px-7 py-3.5 text-center text-sm font-semibold text-slate-700 transition hover:border-blue-300 hover:text-blue-700">Lihat Layanan</a>
                </div>
                <div class="mt-8 flex flex-wrap gap-3 text-sm text-slate-500">
                    <span class="rounded-full bg-white px-4 py-2 shadow-sm">Antar-jemput sekitar Bojongsoang</span>
                    <span class="rounded-full bg-white px-4 py-2 shadow-sm">Belanja titipan harian</span>
                    <span class="rounded-full bg-white px-4 py-2 shadow-sm">Untuk warga dan mahasiswa</span>
                </div>
            </div>

            <div class="relative">
                <div class="glass relative overflow-hidden rounded-[28px] p-5 shadow-2xl shadow-blue-900/10">
                    <div class="rounded-3xl bg-linear-to-br from-blue-600 to-sky-400 p-6 text-white">
                        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-black/80">Area Layanan</p>
                        <h2 class="display-font mt-2 text-3xl font-bold text-black">Bojongsoang dan sekitarnya</h2>
                        <p class="mt-4 max-w-sm text-sm leading-7 text-black/90">
                            Fokus layanan dipusatkan untuk lingkungan Bojongsoang agar proses titip, ambil, dan antar tetap cepat, dekat, dan efisien.
                        </p>

                        <div class="mt-6 grid grid-cols-2 gap-3 text-slate-900">
                            <div class="rounded-2xl bg-white/95 p-4 shadow-sm">
                                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Respon</p>
                                <p class="mt-1 text-lg font-bold">Cepat</p>
                            </div>
                            <div class="rounded-2xl bg-white/95 p-4 shadow-sm">
                                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Jangkauan</p>
                                <p class="mt-1 text-lg font-bold">Lokal</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 grid gap-4 sm:grid-cols-3">
                        <div class="rounded-2xl bg-slate-50 p-4">
                            <p class="text-sm font-semibold text-slate-900">Titip Belanja</p>
                            <p class="mt-1 text-sm text-slate-600">Kebutuhan harian dan dadakan.</p>
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-4">
                            <p class="text-sm font-semibold text-slate-900">Antar Barang</p>
                            <p class="mt-1 text-sm text-slate-600">Pengantaran dalam lingkungan Bojongsoang.</p>
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-4">
                            <p class="text-sm font-semibold text-slate-900">Koordinasi</p>
                            <p class="mt-1 text-sm text-slate-600">Chat langsung dengan admin.</p>
                        </div>
                    </div>
                </div>
                <div class="absolute -bottom-6 -right-6 h-28 w-28 rounded-full bg-blue-300/30 blur-2xl"></div>
            </div>
        </section>

        {{-- LAYANAN: Menjelaskan jenis bantuan yang tersedia. --}}
        <section id="layanan" class="mx-auto max-w-7xl px-6 py-8 lg:px-10">
            <div class="mb-8 max-w-2xl">
                <h2 class="display-font text-3xl font-bold text-slate-900">Layanan untuk lingkungan Bojongsoang</h2>
                <p class="mt-3 text-slate-600">Semua layanan diarahkan untuk kebutuhan lokal supaya lebih relevan dengan pengguna di area Bojongsoang.</p>
            </div>
            <div class="grid gap-5 md:grid-cols-3">
                <article class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/70">
                    <h3 class="text-lg font-semibold text-slate-900">Titip Beli</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-600">Bantu beli kebutuhan harian, makanan, perlengkapan, atau barang titipan lainnya di sekitar Bojongsoang.</p>
                </article>
                <article class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/70">
                    <h3 class="text-lg font-semibold text-slate-900">Antar-Jemput</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-600">Cocok untuk pengambilan barang yang perlu dijemput dan diantar dalam area terdekat.</p>
                </article>
                <article class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/70">
                    <h3 class="text-lg font-semibold text-slate-900">Koordinasi Cepat</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-600">Pemesanan dan komunikasi dibuat sederhana supaya pengguna Bojongsoang lebih mudah mengatur kebutuhan titip.</p>
                </article>
            </div>
        </section>

        {{-- ALUR: Menjelaskan tahapan penggunaan aplikasi. --}}
        <section id="alur" class="mx-auto max-w-7xl px-6 py-16 lg:px-10">
            <div class="mb-8 max-w-2xl">
                <h2 class="display-font text-3xl font-bold text-slate-900">Alur layanan</h2>
                <p class="mt-3 text-slate-600">Proses dibuat singkat agar cocok untuk penggunaan di lingkungan Bojongsoang.</p>
            </div>
            <div class="grid gap-5 md:grid-cols-3">
                <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/70">
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-blue-100 text-lg font-bold text-blue-700">1</span>
                    <h3 class="mt-4 text-lg font-semibold text-slate-900">Daftar atau login</h3>
                    <p class="mt-2 text-sm leading-7 text-slate-600">Masuk ke sistem untuk mulai memakai layanan lokal Bojongsoang.</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/70">
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-blue-100 text-lg font-bold text-blue-700">2</span>
                    <h3 class="mt-4 text-lg font-semibold text-slate-900">Sampaikan kebutuhan</h3>
                    <p class="mt-2 text-sm leading-7 text-slate-600">Tulis barang atau layanan titip yang dibutuhkan di area Bojongsoang.</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/70">
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-blue-100 text-lg font-bold text-blue-700">3</span>
                    <h3 class="mt-4 text-lg font-semibold text-slate-900">Terima barang</h3>
                    <p class="mt-2 text-sm leading-7 text-slate-600">Barang diproses dan diselesaikan sesuai area layanan lokal.</p>
                </div>
            </div>
        </section>

        {{-- AJAKAN AKHIR: Mengarahkan pengunjung menuju login atau pendaftaran. --}}
        <section id="kontak" class="mx-auto max-w-7xl px-6 pb-20 lg:px-10">
            <div class="rounded-[28px] bg-slate-900 px-8 py-10 text-white shadow-2xl shadow-slate-900/20 lg:px-12">
                <div class="grid gap-8 lg:grid-cols-[1fr_auto] lg:items-end">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.24em] text-blue-300">Jastipin Bojongsoang</p>
                        <h2 class="display-font mt-3 text-3xl font-bold">Siap dipakai untuk lingkungan Bojongsoang.</h2>
                        <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-300">
                            Jika kamu ingin scope-nya benar-benar lokal, halaman ini sudah dipusatkan ke Bojongsoang saja. Tinggal lanjut login atau daftar untuk mulai.
                        </p>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ url('/login') }}" class="rounded-full border border-white/20 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10">Login</a>
                        <a href="{{ url('/register') }}" class="rounded-full bg-white px-6 py-3 text-sm font-semibold text-slate-900 transition hover:bg-blue-50">Daftar</a>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
