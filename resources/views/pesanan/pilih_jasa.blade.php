<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Pilih Jasa Titip - Jastipin</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              "primary": "#004ac6",
              "primary-container": "#2563eb",
              "on-primary-container": "#eeefff",
              "on-primary": "#ffffff",
              "surface": "#f8f9ff",
              "surface-container": "#e5eeff",
              "surface-container-low": "#eff4ff",
              "surface-container-lowest": "#ffffff",
              "surface-container-high": "#dce9ff",
              "on-surface": "#0b1c30",
              "on-surface-variant": "#434655",
              "outline-variant": "#c3c6d7",
              "tertiary": "#006242",
              "secondary-container": "#fea619",
              "error-container": "#ffdad6",
              "on-error-container": "#93000a"
            },
            borderRadius: {
              DEFAULT: "0.25rem",
              lg: "0.5rem",
              xl: "0.75rem",
              full: "9999px"
            },
            spacing: {
              "stack-lg": "48px",
              "stack-md": "24px",
              "stack-sm": "12px",
              "margin-mobile": "16px",
              "margin-desktop": "40px",
              "container-max": "1280px"
            },
            fontFamily: {
              "label-md": ["Inter"],
              "headline-md": ["Montserrat"],
              "headline-lg": ["Montserrat"],
              "body-md": ["Inter"]
            },
            fontSize: {
              "label-md": ["14px", { lineHeight: "20px", fontWeight: "500" }],
              "headline-md": ["24px", { lineHeight: "32px", fontWeight: "600" }],
              "headline-lg": ["32px", { lineHeight: "40px", fontWeight: "600" }],
              "body-md": ["16px", { lineHeight: "24px", fontWeight: "400" }]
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
            color: #0b1c30;
        }
    </style>
</head>
<body class="font-body-md text-body-md min-h-screen bg-surface">
{{-- HEADER: Navigasi halaman pemilihan jasa. --}}
<header class="w-full sticky top-0 z-50 bg-surface/90 backdrop-blur-md shadow-[0px_10px_20px_0px_rgba(0,83,219,0.05)]">
    <nav class="flex justify-between items-center px-margin-mobile md:px-margin-desktop py-4 max-w-container-max mx-auto">
        <a class="font-headline-md text-headline-md text-primary font-bold tracking-tight" href="{{ url('/dashboard') }}">Jastipin</a>
        <div class="hidden md:flex items-center gap-8">
            <a class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors" href="{{ url('/dashboard') }}">Home</a>
            <a class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors" href="{{ url('/pesanan/riwayat') }}">Riwayat Pesanan</a>
            <a class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors" href="{{ url('/profile') }}">Profile</a>
        </div>
        <a class="inline-flex items-center justify-center gap-2 bg-primary-container text-on-primary-container px-5 py-2 rounded-full font-label-md text-label-md hover:bg-primary transition-all active:scale-95 duration-150" href="{{ url('/pesanan/pilih-jasa') }}">
            <span class="material-symbols-outlined text-[20px]">add_circle</span>
            Mulai Titip
        </a>
    </nav>
</header>

<main class="px-margin-mobile md:px-margin-desktop py-stack-lg">
    {{-- PILIH JASA: Menampilkan layanan yang dikirim oleh PesananController. --}}
    <section class="max-w-container-max mx-auto">
        <div class="mb-stack-md max-w-3xl">
            <span class="inline-flex items-center gap-2 rounded-full bg-surface-container-high px-4 py-2 text-sm font-semibold text-primary">
                <span class="material-symbols-outlined text-[18px]">storefront</span>
                Menu Jasa Tersedia
            </span>
            <h1 class="mt-4 font-headline-lg text-headline-lg text-on-surface">Pilih Jasa Titip</h1>
            <p class="mt-3 text-on-surface-variant">Pilih layanan titip yang tersedia sebelum mengisi detail pesanan.</p>
        </div>

        {{-- NOTIFIKASI: Muncul ketika jasa yang dipilih tidak tersedia. --}}
        @if(session('error'))
            <div class="mb-stack-md rounded-lg bg-error-container px-4 py-3 text-sm font-medium text-on-error-container">
                {{ session('error') }}
            </div>
        @endif

        {{-- DAFTAR LAYANAN: Setiap kartu menuju form pesanan dengan slug jasa. --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ($jasaOptions as $jasa)
                <article class="bg-surface-container-lowest border border-outline-variant/40 rounded-xl p-6 shadow-[0px_16px_32px_rgba(0,83,219,0.07)] flex flex-col min-h-[280px] transition-all duration-200 hover:-translate-y-1 hover:shadow-[0px_20px_40px_rgba(0,83,219,0.1)]">
                    <div class="flex items-start justify-between gap-4">
                        <div class="w-12 h-12 rounded-xl bg-surface-container flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-[28px]">{{ $jasa['ikon'] }}</span>
                        </div>
                        <span class="rounded-full bg-surface-container-high px-3 py-1 text-xs font-semibold text-on-surface-variant">{{ $jasa['area'] }}</span>
                    </div>
                    <div class="mt-6 grow">
                        <h2 class="font-headline-md text-headline-md text-on-surface">{{ $jasa['nama'] }}</h2>
                        <p class="mt-3 text-on-surface-variant leading-7">{{ $jasa['deskripsi'] }}</p>
                    </div>
                    <a class="mt-6 inline-flex items-center justify-center gap-2 rounded-lg bg-primary-container px-5 py-3 font-semibold text-on-primary-container transition-all hover:bg-primary active:scale-95" href="{{ url('/pesanan/create') }}?jasa={{ $jasa['slug'] }}">
                        Pilih Jasa
                        <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                    </a>
                </article>
            @endforeach
        </div>
    </section>
</main>
</body>
</html>
