<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard JasRanger - Jastipin</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700&family=Material+Symbols+Outlined&display=swap" rel="stylesheet">
    <style>
        body { font-family: Inter, sans-serif; background: #fafaff; color: #172033; }
        h1, h2, h3, .brand { font-family: Montserrat, sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; vertical-align: middle; }
        details > summary { list-style: none; }
        details > summary::-webkit-details-marker { display: none; }
    </style>
</head>
<body class="min-h-screen">
{{-- HEADER: Navigasi utama dashboard JasRanger. --}}
<header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur">
    <nav class="mx-auto flex h-16 max-w-[1440px] items-center justify-between px-5 md:px-10">
        <div class="flex items-center gap-8">
            <a href="{{ url('/kurir/dashboard') }}" class="brand text-xl font-bold text-blue-700">JasRanger</a>
            <div class="hidden items-center gap-7 text-xs font-medium text-slate-500 md:flex">
                <a href="#home" class="border-b-2 border-blue-600 py-[22px] text-blue-700">Home</a>
                <a href="#available" class="transition hover:text-blue-700">Available Tasks</a>
                <a href="#orders" class="transition hover:text-blue-700">My Orders</a>
                <a href="{{ url('/profile') }}" class="transition hover:text-blue-700">Profile</a>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <button class="grid h-9 w-9 place-items-center rounded-full text-slate-500 transition hover:bg-slate-100" type="button" aria-label="Notifikasi">
                <span class="material-symbols-outlined text-[19px]">notifications</span>
            </button>
            <a href="{{ url('/profile') }}" class="grid h-9 w-9 place-items-center rounded-full border border-slate-200 text-slate-600" aria-label="Profile">
                <span class="material-symbols-outlined text-[20px]">account_circle</span>
            </a>
        </div>
    </nav>
</header>

<main id="home" class="mx-auto max-w-[1440px] px-5 py-8 md:px-10">
    {{-- RINGKASAN PEMASUKAN: Menampilkan total ongkos jasa dari pesanan selesai. --}}
    <section class="rounded-xl bg-gradient-to-r from-blue-700 to-blue-500 px-6 py-7 text-white shadow-[0_16px_36px_rgba(37,99,235,0.20)] md:px-9">
        <div class="flex flex-col justify-between gap-6 md:flex-row md:items-center">
            <div>
                <p class="text-xs font-semibold text-blue-100">Total Pemasukan</p>
                <h1 class="mt-2 text-3xl font-bold md:text-4xl">Rp {{ number_format((int) $totalIncome, 0, ',', '.') }}</h1>
                <p class="mt-2 flex items-center gap-1 text-[11px] font-medium text-blue-100">
                    <span class="material-symbols-outlined text-[15px]">trending_up</span>
                    Ongkos jasa dari pesanan selesai
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <button class="rounded-lg bg-white px-6 py-3 text-xs font-semibold text-blue-700 shadow-sm transition hover:bg-blue-50" type="button">Tarik Saldo</button>
                <a href="#history" class="rounded-lg border border-white/30 bg-white/10 px-6 py-3 text-xs font-semibold text-white transition hover:bg-white/20">Lihat Riwayat</a>
            </div>
        </div>
    </section>

    {{-- NOTIFIKASI: Menampilkan hasil aksi atau kesalahan validasi. --}}
    @if(session('success'))<div class="mt-6 rounded-lg border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-800">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="mt-6 rounded-lg border border-red-200 bg-red-50 px-5 py-4 text-sm font-medium text-red-800">{{ session('error') }}</div>@endif
    @if($errors->any())<div class="mt-6 rounded-lg border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800">{{ $errors->first() }}</div>@endif

    {{-- DAFTAR UTAMA: Memisahkan pesanan tersedia dan pesanan yang sudah diambil. --}}
    <div class="mt-8 grid items-start gap-8 lg:grid-cols-2">
        <section id="available">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-lg font-bold">Pesanan Tersedia</h2>
                <span class="rounded-full bg-amber-100 px-3 py-1 text-[10px] font-bold text-amber-700">{{ $availableOrders->count() }} Baru</span>
            </div>
            <div class="space-y-5">
                @forelse($availableOrders as $order)
                    @include('kurir.partials.order_card', ['order' => $order, 'mode' => 'available'])
                @empty
                    <div class="rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">Belum ada pesanan baru yang menunggu JasRanger.</div>
                @endforelse
            </div>
        </section>

        <section id="orders">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-lg font-bold">Pesanan Diambil</h2>
                <span class="text-xs font-medium text-slate-500">{{ $activeOrders->count() }} Aktif</span>
            </div>
            <div class="space-y-4">
                @forelse($activeOrders as $order)
                    @include('kurir.partials.order_card', ['order' => $order, 'mode' => 'active'])
                @empty
                    <div class="rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">Belum ada pesanan aktif.</div>
                @endforelse
            </div>
        </section>
    </div>

    {{-- RIWAYAT KURIR: Menampilkan pesanan selesai terbaru jika tersedia. --}}
    @if($completedOrders->isNotEmpty())
        <section id="history" class="mt-10">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-lg font-bold">Riwayat Pesanan Selesai</h2>
                <span class="text-xs font-medium text-slate-500">{{ $completedOrders->count() }} Terakhir</span>
            </div>
            <div class="grid gap-4 lg:grid-cols-2">
                @foreach($completedOrders as $order)
                    @include('kurir.partials.order_card', ['order' => $order, 'mode' => 'completed'])
                @endforeach
            </div>
        </section>
    @endif
</main>

{{-- FOOTER: Informasi singkat dan tautan bantuan JasRanger. --}}
<footer class="mt-20 border-t border-slate-100 bg-[#f5f7ff]">
    <div class="mx-auto flex max-w-[1440px] flex-col gap-5 px-5 py-10 md:flex-row md:items-end md:justify-between md:px-10">
        <div><p class="brand text-lg font-bold">JasRanger</p><p class="mt-3 text-xs text-slate-500">© 2026 JasRanger by Jastipin. All rights reserved.</p></div>
        <div class="flex flex-wrap gap-6 text-xs text-slate-500"><a href="#">Terms of Service</a><a href="#">Privacy Policy</a><a href="#">Help Center</a></div>
    </div>
</footer>
</body>
</html>
