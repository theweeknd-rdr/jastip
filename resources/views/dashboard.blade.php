<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Pemesan - Jastipin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700;800&family=Material+Symbols+Outlined&display=swap" rel="stylesheet">
    <style>
        :root {
            --blue: #175bd8;
            --navy: #10213a;
            --surface: #f6f8fc;
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { margin: 0; font-family: Inter, sans-serif; background: var(--surface); color: var(--navy); }
        h1, h2, h3, .brand { font-family: Montserrat, sans-serif; }
        .material-symbols-outlined { vertical-align: middle; }
        .soft-shadow { box-shadow: 0 18px 50px rgba(30, 64, 175, 0.08); }
        .card-transition { transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease; }
        .card-transition:hover { transform: translateY(-4px); box-shadow: 0 22px 50px rgba(30, 64, 175, 0.11); border-color: #bfdbfe; }
        .hide-scrollbar { scrollbar-width: none; }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
    </style>
</head>
<body class="min-h-screen overflow-x-hidden">
{{-- HEADER: Navigasi utama dashboard pemesan. --}}
<header class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/95 backdrop-blur-xl">
    <nav class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 md:px-8">
        <a href="{{ url('/dashboard') }}" class="brand text-xl font-extrabold tracking-tight text-blue-700">Jastipin</a>
        <div class="hidden items-center gap-8 md:flex">
            <a href="{{ url('/dashboard') }}" class="border-b-2 border-blue-600 py-5 text-sm font-semibold text-blue-700">Home</a>
            <a href="{{ url('/pesanan/riwayat') }}" class="py-5 text-sm font-medium text-slate-500 transition hover:text-blue-700">Riwayat Pesanan</a>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ url('/pesanan/pilih-jasa') }}" class="hidden items-center gap-2 rounded-full bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 md:inline-flex">
                <span class="material-symbols-outlined text-[18px]">add_circle</span>Mulai Titip
            </a>
            <a href="{{ url('/profile') }}" aria-label="Buka profil" class="grid h-10 w-10 place-items-center rounded-full border border-blue-100 bg-blue-50 text-blue-700 transition hover:bg-blue-100">
                <span class="material-symbols-outlined text-[21px]">account_circle</span>
            </a>
        </div>
    </nav>
</header>

<main>
    {{-- HERO: Sapaan pengguna dan tombol untuk membuat titipan baru. --}}
    <section class="mx-auto max-w-6xl px-4 pb-8 pt-8 md:px-8 md:pb-10 md:pt-10">
        <div class="soft-shadow relative isolate overflow-hidden rounded-[28px] bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-600 px-6 py-10 text-white md:px-12 md:py-14">
            <div class="absolute -right-16 -top-24 h-72 w-72 rounded-full bg-white/10 blur-2xl"></div>
            <div class="absolute -bottom-32 right-36 h-72 w-72 rounded-full bg-cyan-300/10 blur-3xl"></div>
            <div class="relative z-10 max-w-xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-semibold text-blue-50 backdrop-blur">
                    <span class="material-symbols-outlined text-[16px]">waving_hand</span>Selamat datang kembali
                </span>
                <h1 class="mt-5 text-3xl font-extrabold leading-tight tracking-tight md:text-5xl">Halo, {{ session('nama', 'Selamat Datang') }}</h1>
                <p class="mt-4 max-w-lg text-sm leading-7 text-blue-100 md:text-base">Titip kebutuhan Anda dengan mudah. JasRanger akan membantu mengambil dan mengantarkannya sampai tujuan.</p>
                <a href="{{ url('/pesanan/pilih-jasa') }}" class="mt-7 inline-flex items-center gap-2 rounded-xl bg-white px-6 py-3.5 text-sm font-bold text-blue-700 shadow-lg shadow-blue-950/15 transition hover:bg-blue-50">
                    Titip ke JasRanger<span class="material-symbols-outlined text-[19px]">arrow_forward</span>
                </a>
            </div>
            <div class="pointer-events-none absolute inset-y-0 right-0 hidden w-[42%] md:block">
                <div class="absolute inset-0 bg-gradient-to-r from-transparent to-blue-900/10"></div>
                <img alt="Ilustrasi belanja dan titipan" class="h-full w-full object-cover opacity-25 mix-blend-screen" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDwYFeYAes9vMr0tZcjd4JQZXcYXn5ABVm-z7JpcclzFNyEV7nQVDRX6Eihswca8L72kRj3_daonsEml8t2Mmei7GRwFt-RXEMp30F8Wy9egRfNiZNhRI4o5x7fjR2yLQDjyTzg6wFSCEDuYxu_AOhIhoL6s6nJHROatEw2EmSS9T6IitbSe34aRYa6kEwKWFYpf51qAl3pmI6dBxYv5M7d49NkiTfmY0yx-mK8URIK0m2Ah98VHyKqO4mbvB10gSdtVg3lszJn_o_j">
            </div>
        </div>
    </section>

    {{-- DATA PELACAKAN: Menentukan urutan, label, dan ikon status pesanan. --}}
    @php
        $trackingLabels = \App\Support\PesananStatus::SHORT_LABELS;
        $trackingIcons = \App\Support\PesananStatus::ICONS;
        $trackingStatusLabels = \App\Support\PesananStatus::TRACKING_LABELS;
    @endphp

    {{-- LACAK PESANAN: Menampilkan pesanan terbaru dalam bentuk carousel. --}}
    <section id="shipment-tracking" data-testid="shipment-tracking" class="mx-auto max-w-6xl px-4 py-5 md:px-8 md:py-8">
        @if($trackingOrders->isNotEmpty())
            <div class="relative">
                <div id="shipment-carousel" data-testid="shipment-carousel" class="hide-scrollbar flex snap-x snap-mandatory overflow-x-auto scroll-smooth" aria-label="Daftar pelacakan pesanan">
                    @foreach($trackingOrders as $order)
                        @php
                            $trackingIndex = \App\Support\PesananStatus::position($order->status, $statusFlow);
                        @endphp
                        <article data-testid="shipment-slide" data-order-id="{{ $order->_id }}" class="min-w-full snap-start overflow-hidden rounded-[26px] border border-blue-100 bg-white soft-shadow">
                            <div class="border-b border-blue-100 bg-blue-50 px-6 py-6 md:px-9">
                                <div class="flex flex-col justify-between gap-5 md:flex-row md:items-center">
                                    <div>
                                        <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.18em] text-blue-700">
                                            <span class="material-symbols-outlined text-[18px]">local_shipping</span>
                                            Lacak Pengiriman
                                        </span>
                                        <h2 class="mt-2 text-2xl font-bold md:text-3xl">Lacak Pesanan Anda</h2>
                                        <p class="mt-2 text-sm leading-7 text-slate-500">Status diperbarui mengikuti proses pengantaran JasRanger.</p>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-3">
                                        <span data-testid="shipment-status" class="rounded-full bg-blue-700 px-4 py-2 text-xs font-bold text-white">
                                            {{ $trackingStatusLabels[$order->status] ?? $order->status }}
                                        </span>
                                        <a href="{{ url('/dashboard#shipment-tracking') }}" aria-label="Perbarui status pengiriman" title="Perbarui status"
                                           class="grid h-10 w-10 place-items-center rounded-full border border-blue-200 bg-white text-blue-700 transition hover:bg-blue-100">
                                            <span class="material-symbols-outlined text-[20px]">refresh</span>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="px-6 py-7 md:px-9 md:py-8">
                                <div class="grid gap-x-6 gap-y-5 border-b border-slate-100 pb-7 sm:grid-cols-2 lg:grid-cols-[1.15fr_1.45fr_1fr_1.4fr] lg:gap-x-8">
                                    <div class="min-w-0">
                                        <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Nomor Pesanan</p>
                                        <p data-testid="shipment-order-code" class="mt-1 break-all font-bold leading-6 text-slate-800">#{{ $order->order_code }}</p>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Layanan</p>
                                        <p class="mt-1 break-words font-semibold leading-6 text-slate-700">{{ $order->tempat_pesanan }}</p>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">JasRanger</p>
                                        <p class="mt-1 break-words font-semibold leading-6 text-slate-700">{{ data_get($order, 'courier.nama', 'Belum ditentukan') }}</p>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Tujuan</p>
                                        <p class="mt-1 line-clamp-2 break-words font-semibold leading-6 text-slate-700">{{ $order->alamat_penerima }}</p>
                                    </div>
                                </div>

                                <div class="mt-8 overflow-x-auto pb-2" aria-label="Progres pengiriman">
                                    <div class="flex min-w-[620px] items-start">
                                        @foreach($statusFlow as $index => $status)
                                            @php
                                                $passed = $trackingIndex !== false && $index <= $trackingIndex;
                                                $linePassed = $trackingIndex !== false && $index < $trackingIndex;
                                            @endphp
                                            <div class="relative flex flex-1 flex-col items-center text-center" data-status="{{ $status }}">
                                                @if($index < count($statusFlow) - 1)
                                                    <span class="absolute left-1/2 top-[17px] h-0.5 w-full {{ $linePassed ? 'bg-blue-600' : 'bg-slate-200' }}"></span>
                                                @endif
                                                <span class="relative z-10 grid h-9 w-9 place-items-center rounded-full border-2 {{ $passed ? 'border-blue-600 bg-blue-600 text-white' : 'border-slate-200 bg-white text-slate-300' }}">
                                                    <span class="material-symbols-outlined text-[17px]">{{ $trackingIcons[$status] }}</span>
                                                </span>
                                                <span class="mt-3 text-[11px] font-semibold {{ $passed ? 'text-blue-700' : 'text-slate-400' }}">{{ $trackingLabels[$status] }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="mt-7 flex flex-col justify-between gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center">
                                    <p class="text-xs text-slate-500">Status terakhir diperbarui {{ $order->updated_at?->format('d M Y, H:i') ?? '-' }}</p>
                                    <a href="{{ url('/pesanan/'.$order->_id) }}" class="inline-flex items-center gap-2 text-sm font-bold text-blue-700 transition hover:text-blue-900">
                                        Lihat Detail Pesanan<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if($trackingOrders->count() > 1)
                    <button id="shipment-previous" data-testid="shipment-previous" type="button" aria-label="Pesanan sebelumnya" class="absolute -left-5 top-1/2 z-10 hidden h-11 w-11 -translate-y-1/2 place-items-center rounded-full border border-blue-200 bg-white/95 text-blue-700 shadow-lg transition hover:bg-blue-50 disabled:cursor-not-allowed disabled:opacity-30 md:grid">
                        <span class="material-symbols-outlined">chevron_left</span>
                    </button>
                    <button id="shipment-next" data-testid="shipment-next" type="button" aria-label="Pesanan berikutnya" class="absolute -right-5 top-1/2 z-10 hidden h-11 w-11 -translate-y-1/2 place-items-center rounded-full border border-blue-200 bg-white/95 text-blue-700 shadow-lg transition hover:bg-blue-50 disabled:cursor-not-allowed disabled:opacity-30 md:grid">
                        <span class="material-symbols-outlined">chevron_right</span>
                    </button>
                    <div id="shipment-indicators" class="mt-4 flex justify-center gap-2" aria-label="Posisi pesanan">
                        @foreach($trackingOrders as $index => $order)
                            <button type="button" data-slide-index="{{ $index }}" aria-label="Tampilkan pesanan {{ $index + 1 }}" class="h-2.5 w-2.5 rounded-full {{ $index === 0 ? 'bg-blue-600' : 'bg-blue-200' }}"></button>
                        @endforeach
                    </div>
                    <p class="mt-2 text-center text-[11px] text-slate-400 md:hidden">Geser ke kanan atau kiri untuk melihat pesanan lain.</p>
                @endif
            </div>
        @else
            <div class="overflow-hidden rounded-[26px] border border-blue-100 bg-white soft-shadow">
                <div class="border-b border-blue-100 bg-blue-50 px-6 py-6 md:px-9">
                    <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.18em] text-blue-700">
                        <span class="material-symbols-outlined text-[18px]">local_shipping</span>Lacak Pengiriman
                    </span>
                    <h2 class="mt-2 text-2xl font-bold md:text-3xl">Lacak Pesanan Anda</h2>
                    <p class="mt-2 text-sm leading-7 text-slate-500">Belum ada pesanan yang dapat dilacak.</p>
                </div>
                <div class="px-6 py-12 text-center md:px-9">
                    <span class="material-symbols-outlined text-5xl text-blue-300">local_shipping</span>
                    <p class="mt-4 text-sm text-slate-500">Buat pesanan pertama Anda untuk mulai melacak proses pengantaran.</p>
                    <a href="{{ url('/pesanan/pilih-jasa') }}" class="mt-6 inline-flex items-center gap-2 rounded-xl bg-blue-700 px-5 py-3 text-sm font-bold text-white transition hover:bg-blue-800">
                        Mulai Titip<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </a>
                </div>
            </div>
        @endif
    </section>

    {{-- ALUR LAYANAN: Menjelaskan tiga tahap utama penggunaan Jastipin. --}}
    <section class="mx-auto max-w-6xl px-4 py-14 md:px-8 md:py-20">
        <div class="mx-auto max-w-2xl text-center">
            <span class="text-xs font-bold uppercase tracking-[0.22em] text-blue-600">Proses Kami</span>
            <h2 class="mt-3 text-2xl font-bold tracking-tight md:text-3xl">Bagaimana Jastipin bekerja?</h2>
            <p class="mt-3 text-sm leading-7 text-slate-500">Tiga langkah sederhana dari membuat permintaan hingga barang tiba di tangan Anda.</p>
        </div>
        <div class="relative mt-10 grid gap-5 md:grid-cols-3">
            <div class="pointer-events-none absolute left-[17%] right-[17%] top-10 hidden border-t border-dashed border-blue-200 md:block"></div>
            @php
                $steps = [
                    ['icon' => 'edit_document', 'number' => '01', 'title' => 'Request Titipan', 'description' => 'Tentukan barang yang Anda inginkan dan lengkapi detail pesanan.'],
                    ['icon' => 'handshake', 'number' => '02', 'title' => 'Match Kurir', 'description' => 'JasRanger yang tersedia akan mengambil dan memproses pesanan Anda.'],
                    ['icon' => 'package_2', 'number' => '03', 'title' => 'Terima Barang', 'description' => 'Pantau proses pengantaran hingga barang tiba di tujuan.'],
                ];
            @endphp
            @foreach($steps as $step)
                <article class="card-transition relative rounded-2xl border border-slate-200 bg-white p-6 text-center soft-shadow">
                    <div class="relative z-10 mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-blue-50 text-blue-700 ring-8 ring-white">
                        <span class="material-symbols-outlined text-[30px]">{{ $step['icon'] }}</span>
                    </div>
                    <p class="mt-6 text-xs font-bold tracking-[0.18em] text-blue-500">{{ $step['number'] }}</p>
                    <h3 class="mt-2 text-lg font-bold">{{ $step['title'] }}</h3>
                    <p class="mt-3 text-sm leading-6 text-slate-500">{{ $step['description'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

</main>

{{-- FOOTER: Tautan navigasi tambahan pada layar desktop. --}}
<footer class="border-t border-slate-200 bg-white">
    <div class="mx-auto flex max-w-6xl flex-col gap-5 px-4 py-8 md:flex-row md:items-center md:justify-between md:px-8">
        <div>
            <p class="brand text-lg font-extrabold text-blue-700">Jastipin</p>
            <p class="mt-1 text-xs text-slate-400">Layanan titip yang mudah dan nyaman.</p>
        </div>
        <div class="flex flex-wrap items-center gap-5 text-xs font-medium text-slate-500">
            <a href="{{ url('/dashboard') }}" class="transition hover:text-blue-700">Home</a>
            <a href="{{ url('/pesanan/riwayat') }}" class="transition hover:text-blue-700">Riwayat Pesanan</a>
            <a href="{{ url('/profile') }}" class="transition hover:text-blue-700">Profil</a>
        </div>
    </div>
</footer>

{{-- NAVIGASI MOBILE: Navigasi tetap di bagian bawah layar kecil. --}}
<nav class="fixed inset-x-4 bottom-4 z-40 flex items-center justify-around rounded-2xl border border-slate-200 bg-white/95 px-3 py-2 shadow-xl backdrop-blur md:hidden">
    <a href="{{ url('/dashboard') }}" class="flex flex-col items-center gap-1 rounded-xl px-4 py-1 text-[10px] font-semibold text-blue-700"><span class="material-symbols-outlined text-[21px]">home</span>Home</a>
    <a href="{{ url('/pesanan/pilih-jasa') }}" class="flex flex-col items-center gap-1 rounded-xl bg-blue-700 px-5 py-2 text-[10px] font-semibold text-white"><span class="material-symbols-outlined text-[21px]">add</span>Mulai Titip</a>
    <a href="{{ url('/pesanan/riwayat') }}" class="flex flex-col items-center gap-1 rounded-xl px-4 py-1 text-[10px] font-semibold text-slate-500"><span class="material-symbols-outlined text-[21px]">receipt_long</span>Riwayat</a>
</nav>

@if($trackingOrders->count() > 1)
{{-- SCRIPT CAROUSEL: Mengatur tombol, indikator, dan posisi slide pelacakan. --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Mengambil elemen carousel, tombol navigasi, dan indikator slide.
        const carousel = document.getElementById('shipment-carousel');
        const previousButton = document.getElementById('shipment-previous');
        const nextButton = document.getElementById('shipment-next');
        const indicators = [...document.querySelectorAll('#shipment-indicators [data-slide-index]')];

        // Menghitung slide aktif berdasarkan posisi scroll.
        const currentIndex = () => Math.round(carousel.scrollLeft / carousel.clientWidth);
        const showSlide = (index) => carousel.scrollTo({ left: carousel.clientWidth * index, behavior: 'smooth' });
        // Menyesuaikan status tombol dan warna indikator dengan slide aktif.
        const updateNavigation = () => {
            const index = currentIndex();
            previousButton.disabled = index === 0;
            nextButton.disabled = index === indicators.length - 1;
            indicators.forEach((indicator, indicatorIndex) => {
                indicator.classList.toggle('bg-blue-600', indicatorIndex === index);
                indicator.classList.toggle('bg-blue-200', indicatorIndex !== index);
            });
        };

        // Mendaftarkan seluruh interaksi tombol, indikator, scroll, dan resize.
        previousButton.addEventListener('click', () => showSlide(Math.max(currentIndex() - 1, 0)));
        nextButton.addEventListener('click', () => showSlide(Math.min(currentIndex() + 1, indicators.length - 1)));
        indicators.forEach((indicator) => indicator.addEventListener('click', () => showSlide(Number(indicator.dataset.slideIndex))));
        carousel.addEventListener('scroll', updateNavigation, { passive: true });
        window.addEventListener('resize', updateNavigation);
        updateNavigation();
    });
</script>
@endif
</body>
</html>
