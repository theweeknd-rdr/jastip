<!DOCTYPE html>
<html class="light" lang="id">
<head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Riwayat Pesanan - Jastipin</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<script id="tailwind-config">
	  tailwind.config = {
		darkMode: "class",
		theme: {
		  extend: {
			colors: {
					"on-error": "#ffffff",
					"on-tertiary-fixed-variant": "#005236",
					"tertiary-fixed": "#6ffbbe",
					"surface-bright": "#f8f9ff",
					"primary-container": "#2563eb",
					"surface": "#f8f9ff",
					"surface-container-highest": "#d3e4fe",
					"surface-variant": "#d3e4fe",
					"tertiary": "#006242",
					"primary-fixed": "#dbe1ff",
					"on-background": "#0b1c30",
					"inverse-surface": "#213145",
					"secondary": "#855300",
					"on-secondary-fixed-variant": "#653e00",
					"surface-container-high": "#dce9ff",
					"surface-tint": "#0053db",
					"on-tertiary": "#ffffff",
					"on-secondary": "#ffffff",
					"on-primary-fixed": "#00174b",
					"tertiary-fixed-dim": "#4edea3",
					"surface-container-low": "#eff4ff",
					"secondary-fixed": "#ffddb8",
					"on-tertiary-fixed": "#002113",
					"on-primary-container": "#eeefff",
					"background": "#f8f9ff",
					"outline-variant": "#c3c6d7",
					"inverse-on-surface": "#eaf1ff",
					"surface-container": "#e5eeff",
					"tertiary-container": "#007d55",
					"on-surface": "#0b1c30",
					"on-primary-fixed-variant": "#003ea8",
					"inverse-primary": "#b4c5ff",
					"primary": "#004ac6",
					"surface-dim": "#cbdbf5",
					"on-surface-variant": "#434655",
					"on-tertiary-container": "#bdffdb",
					"on-secondary-fixed": "#2a1700",
					"error-container": "#ffdad6",
					"surface-container-lowest": "#ffffff",
					"on-error-container": "#93000a",
					"on-primary": "#ffffff",
					"error": "#ba1a1a",
					"secondary-container": "#fea619",
					"outline": "#737686",
					"on-secondary-container": "#684000",
					"secondary-fixed-dim": "#ffb95f",
					"primary-fixed-dim": "#b4c5ff"
			},
			borderRadius: {
					"DEFAULT": "0.25rem",
					"lg": "0.5rem",
					"xl": "0.75rem",
					"full": "9999px"
			},
			spacing: {
					"stack-md": "24px",
					"base": "8px",
					"margin-mobile": "16px",
					"stack-sm": "12px",
					"stack-lg": "48px",
					"margin-desktop": "40px",
					"gutter": "24px",
					"container-max": "1280px"
			},
			fontFamily: {
					"label-md": ["Inter"],
					"label-sm": ["Inter"],
					"body-lg": ["Inter"],
					"headline-lg-mobile": ["Montserrat"],
					"headline-lg": ["Montserrat"],
					"display-lg": ["Montserrat"],
					"headline-md": ["Montserrat"],
					"body-md": ["Inter"]
			},
			fontSize: {
					"label-md": ["14px", {"lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "500"}],
					"label-sm": ["12px", {"lineHeight": "16px", "fontWeight": "600"}],
					"body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
					"headline-lg-mobile": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
					"headline-lg": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "600"}],
					"display-lg": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
					"headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
					"body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}]
			}
		  },
		},
	  }
	</script>
<style>
		.material-symbols-outlined {
			font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
		}
		body {
			background-color: #f8f9ff;
			-webkit-font-smoothing: antialiased;
		}
		.order-card-hover {
			transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
		}
		.order-card-hover:hover {
			transform: translateY(-4px);
			box-shadow: 0px 20px 40px rgba(0, 83, 219, 0.08);
		}
	</style>
</head>
<body class="font-body-md text-on-surface">
{{-- HEADER: Navigasi halaman riwayat pesanan pemesan. --}}
<nav class="bg-surface dark:bg-on-background shadow-[0px_10px_20px_rgba(0,83,219,0.05)] flex justify-between items-center px-4 md:px-margin-desktop w-full h-16 fixed top-0 z-100">
<div class="flex items-center gap-8">
<span class="text-headline-md font-headline-md font-bold text-primary dark:text-primary-fixed-dim">Jastipin</span>
<div class="hidden md:flex gap-6">
<a class="font-label-md text-label-md text-on-surface-variant dark:text-outline-variant hover:text-primary transition-colors" href="{{ url('/dashboard') }}">Home</a>
<a class="font-label-md text-label-md text-primary dark:text-primary-fixed-dim border-b-2 border-primary" href="{{ url('/pesanan/riwayat') }}">Orders</a>
<a class="font-label-md text-label-md text-on-surface-variant dark:text-outline-variant hover:text-primary transition-colors" href="{{ url('/profile') }}">Profile</a>
</div>
</div>
<div class="flex items-center gap-4">
<a class="material-symbols-outlined text-primary p-2 rounded-full hover:bg-surface-container-high transition-colors" href="{{ url('/pesanan/pilih-jasa') }}" aria-label="Buat titipan">notifications</a>
<a class="material-symbols-outlined text-primary p-2 rounded-full hover:bg-surface-container-high transition-colors" href="{{ url('/profile') }}" aria-label="Bantuan">help_outline</a>
</div>
</nav>

<main class="pt-24 pb-32 px-4 md:px-margin-desktop max-w-container-max mx-auto min-h-screen">
{{-- JUDUL HALAMAN: Menjelaskan fungsi halaman riwayat. --}}
<header class="mb-stack-lg">
<h1 class="font-headline-lg text-headline-lg text-on-background mb-2">Riwayat Pesanan</h1>
<p class="font-body-md text-on-surface-variant">Pantau status titipan Anda yang anda pesan.</p>
</header>

{{-- FILTER STATUS: Tampilan filter awal, seluruh pesanan masih ditampilkan. --}}
<div class="flex gap-3 mb-stack-md overflow-x-auto pb-2">
<span class="px-6 py-2 rounded-full bg-primary text-on-primary font-label-md text-label-md shadow-md">Semua Status</span>
</div>

{{-- DAFTAR RIWAYAT: Menampilkan ringkasan setiap pesanan milik pengguna. --}}
<div class="grid grid-cols-1 gap-stack-md">
@forelse ($pesanan as $item)
@php
	$orderItems = collect($item->items ?? []);
	$hasMultipleItems = $orderItems->count() > 1;
	$totalJumlah = $orderItems->isNotEmpty() ? $orderItems->sum('jumlah') : ($item->jumlah ?? 0);
	$firstOrderItem = $orderItems->first();
	$displayItemName = $firstOrderItem['nama_barang'] ?? $item->nama_barang;
	$lampiran = collect($item->lampiran ?? []);
@endphp
<div class="order-card-hover bg-surface-container-lowest rounded-xl p-6 flex flex-col md:flex-row md:items-center justify-between gap-6">
<div class="flex gap-6 items-center">
<div class="flex flex-col gap-1">
<div class="flex items-center gap-2 mb-1">
<span class="font-label-sm text-label-sm text-outline px-2 py-0.5 bg-surface-container rounded-md">#{{ $item->order_code }}</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">{{ optional($item->tanggal_pesan)->format('d M Y') ?? 'Tanggal belum ada' }}</span>
</div>
<h3 class="font-headline-md text-body-lg font-semibold text-on-background">
{{ $displayItemName }}
@if($hasMultipleItems)
<span class="ml-2 rounded-full bg-surface-container-high px-3 py-1 text-xs font-semibold text-primary">+{{ $orderItems->count() - 1 }} barang</span>
@endif
</h3>
<p class="font-body-md text-on-surface-variant">{{ $totalJumlah }} Pcs - {{ $item->tempat_pesanan }}</p>
@if($hasMultipleItems)
<div class="mt-2 flex flex-wrap gap-2">
@foreach($orderItems as $orderItem)
<span class="rounded-md bg-surface-container px-2 py-1 text-xs font-medium text-on-surface-variant">{{ $orderItem['nama_barang'] ?? '-' }} x{{ $orderItem['jumlah'] ?? 1 }}</span>
@endforeach
</div>
@endif
@if($lampiran->isNotEmpty())
<p class="mt-2 inline-flex items-center gap-1 text-sm text-primary">
<span class="material-symbols-outlined text-[18px]">attach_file</span>
{{ $lampiran->count() }} file terlampir
</p>
@endif
</div>
</div>
<div class="flex flex-col md:items-end gap-3">
<div class="flex items-center gap-3">
<div class="flex flex-col md:items-end">
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Total</span>
<span class="font-headline-md text-primary">Rp {{ number_format((int) $item->total_bayar, 0, ',', '.') }}</span>
</div>
<div class="h-10 w-px bg-outline-variant hidden md:block mx-2"></div>
@php
	$status = $item->status ?? 'menunggu_courier';
	$statusLabel = \App\Support\PesananStatus::HISTORY_LABELS[$status] ?? 'Menunggu';
	$statusClass = \App\Support\PesananStatus::historyBadgeClass($status);
	$statusIcon = \App\Support\PesananStatus::historyIcon($status);
@endphp
<span class="px-4 py-1.5 rounded-full {{ $statusClass }} font-label-md text-label-md flex items-center gap-1">
<span class="material-symbols-outlined text-[18px]">{{ $statusIcon }}</span>
{{ $statusLabel }}
</span>
</div>
<a class="md:w-fit w-full px-6 py-2.5 bg-primary text-on-primary rounded-lg font-label-md text-label-md active:scale-95 duration-100 shadow-sm hover:shadow-md transition-all text-center" href="{{ url('/pesanan/'.$item->_id) }}">Lihat Detail</a>
</div>
</div>
@empty
<div class="order-card-hover bg-surface-container-lowest rounded-xl p-8 text-center border border-outline-variant/30">
<h3 class="font-headline-md text-headline-md text-on-background mb-2">Belum ada pesanan</h3>
<p class="text-on-surface-variant mb-6">Mulai buat titipan pertama Anda untuk melihat riwayat di sini.</p>
<a class="inline-flex px-6 py-3 bg-primary text-on-primary rounded-lg font-label-md text-label-md shadow-sm hover:shadow-md transition-all" href="{{ url('/pesanan/pilih-jasa') }}">Buat Pesanan</a>
</div>
@endforelse
</div>
</main>

{{-- NAVIGASI MOBILE: Menu cepat pada perangkat layar kecil. --}}
<div class="md:hidden fixed bottom-0 w-full z-50 bg-surface dark:bg-on-background shadow-[0_-4px_10px_rgba(0,83,219,0.05)] flex justify-around items-center px-4 py-2 rounded-t-xl">
<a class="flex flex-col items-center justify-center text-on-surface-variant dark:text-outline-variant px-4 py-1 hover:bg-surface-container-high transition-all active:scale-95 duration-150" href="{{ url('/dashboard') }}">
<span class="material-symbols-outlined">home</span>
<span class="font-label-sm text-label-sm">Home</span>
</a>
<a class="flex flex-col items-center justify-center bg-primary-container dark:bg-primary text-on-primary-container dark:text-on-primary rounded-xl px-4 py-1 active:scale-95 duration-150" href="{{ url('/pesanan/riwayat') }}">
<span class="material-symbols-outlined">receipt_long</span>
<span class="font-label-sm text-label-sm">Orders</span>
</a>
<a class="flex flex-col items-center justify-center text-on-surface-variant dark:text-outline-variant px-4 py-1 hover:bg-surface-container-high transition-all active:scale-95 duration-150" href="{{ url('/profile') }}">
<span class="material-symbols-outlined">person</span>
<span class="font-label-sm text-label-sm">Profile</span>
</a>
</div>

{{-- SCRIPT INTERAKSI: Memberi efek visual saat tautan ditekan. --}}
<script>
		document.querySelectorAll('a').forEach(link => {
			link.addEventListener('click', function() {
				this.style.transform = 'scale(0.98)';
				setTimeout(() => {
					this.style.transform = '';
				}, 120);
			});
		});
	</script>
</body></html>
