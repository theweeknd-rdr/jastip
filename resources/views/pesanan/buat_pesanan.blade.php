<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              "surface-tint": "#0053db",
              "primary": "#004ac6",
              "on-primary-container": "#eeefff",
              "tertiary-container": "#007d55",
              "surface-container-low": "#eff4ff",
              "primary-fixed-dim": "#b4c5ff",
              "on-surface": "#0b1c30",
              "on-background": "#0b1c30",
              "on-tertiary-container": "#bdffdb",
              "on-tertiary": "#ffffff",
              "on-surface-variant": "#434655",
              "inverse-on-surface": "#eaf1ff",
              "tertiary-fixed-dim": "#4edea3",
              "primary-container": "#2563eb",
              "on-secondary-container": "#684000",
              "primary-fixed": "#dbe1ff",
              "on-primary": "#ffffff",
              "surface-container-lowest": "#ffffff",
              "on-secondary-fixed": "#2a1700",
              "on-secondary": "#ffffff",
              "surface": "#f8f9ff",
              "surface-container-highest": "#d3e4fe",
              "on-error": "#ffffff",
              "error-container": "#ffdad6",
              "tertiary": "#006242",
              "secondary-fixed": "#ffddb8",
              "secondary-container": "#fea619",
              "on-tertiary-fixed-variant": "#005236",
              "surface-variant": "#d3e4fe",
              "surface-container-high": "#dce9ff",
              "inverse-primary": "#b4c5ff",
              "on-primary-fixed-variant": "#003ea8",
              "on-primary-fixed": "#00174b",
              "background": "#f8f9ff",
              "surface-dim": "#cbdbf5",
              "error": "#ba1a1a",
              "outline": "#737686",
              "on-error-container": "#93000a",
              "tertiary-fixed": "#6ffbbe",
              "surface-bright": "#f8f9ff",
              "inverse-surface": "#213145",
              "secondary": "#855300",
              "outline-variant": "#c3c6d7",
              "secondary-fixed-dim": "#ffb95f",
              "on-secondary-fixed-variant": "#653e00",
              "surface-container": "#e5eeff",
              "on-tertiary-fixed": "#002113"
            },
            borderRadius: {
              DEFAULT: "0.25rem",
              lg: "0.5rem",
              xl: "0.75rem",
              full: "9999px"
            },
            spacing: {
              base: "8px",
              "stack-lg": "48px",
              gutter: "24px",
              "stack-sm": "12px",
              "stack-md": "24px",
              "margin-mobile": "16px",
              "margin-desktop": "40px",
              "container-max": "1280px"
            },
            fontFamily: {
              "label-md": ["Inter"],
              "headline-md": ["Montserrat"],
              "headline-lg-mobile": ["Montserrat"],
              "headline-lg": ["Montserrat"],
              "label-sm": ["Inter"],
              "display-lg": ["Montserrat"],
              "body-md": ["Inter"],
              "body-lg": ["Inter"]
            },
            fontSize: {
              "label-md": ["14px", { lineHeight: "20px", letterSpacing: "0.01em", fontWeight: "500" }],
              "headline-md": ["24px", { lineHeight: "32px", fontWeight: "600" }],
              "headline-lg-mobile": ["24px", { lineHeight: "32px", fontWeight: "600" }],
              "headline-lg": ["32px", { lineHeight: "40px", letterSpacing: "-0.01em", fontWeight: "600" }],
              "label-sm": ["12px", { lineHeight: "16px", fontWeight: "600" }],
              "display-lg": ["48px", { lineHeight: "56px", letterSpacing: "-0.02em", fontWeight: "700" }],
              "body-md": ["16px", { lineHeight: "24px", fontWeight: "400" }],
              "body-lg": ["18px", { lineHeight: "28px", fontWeight: "400" }]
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
<body class="font-body-md text-body-md flex flex-col min-h-screen">
{{-- HEADER: Navigasi halaman formulir pesanan. --}}
<header class="w-full top-0 sticky z-50 bg-surface/80 backdrop-blur-md shadow-[0px_10px_20px_0px_rgba(0,83,219,0.05)]">
    <nav class="flex justify-between items-center px-margin-desktop py-4 max-w-container-max mx-auto">
        <div class="font-headline-md text-headline-md text-primary font-bold tracking-tight">Jastipin</div>
        <div class="hidden md:flex items-center gap-8">
            <a class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors" href="{{ url('/dashboard') }}">Home</a>
            <a class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors" href="{{ url('/pesanan/riwayat') }}">Riwayat Pesanan</a>
            <a class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors" href="{{ url('/profile') }}">Profile</a>
        </div>
        <a class="bg-primary-container text-on-primary-container px-6 py-2 rounded-full font-label-md text-label-md hover:bg-primary transition-all active:scale-95 duration-150" href="{{ url('/pesanan/pilih-jasa') }}">
            Buat Titipan
        </a>
    </nav>
</header>

<main class="grow flex items-center justify-center px-margin-mobile md:px-margin-desktop py-stack-lg bg-linear-to-br from-surface to-surface-container-low">
    {{-- FORM PESANAN: Mengumpulkan daftar barang, lampiran, alamat, dan catatan. --}}
    <div class="w-full max-w-2xl bg-surface-container-lowest rounded-xl shadow-[0px_20px_40px_rgba(0,83,219,0.08)] overflow-hidden border border-outline-variant/30">
        <div class="h-2 w-full bg-primary-container"></div>
        <div class="p-8 md:p-12">
            <div class="mb-8">
                <h1 class="font-headline-lg text-headline-lg text-on-surface mb-2">Formulir Pemesanan</h1>
                <p class="font-body-md text-body-md text-on-surface-variant">Lengkapi detail titipan belanja Anda di bawah ini agar Shopper kami dapat memprosesnya dengan tepat.</p>
            </div>

            {{-- JASA TERPILIH: Menampilkan layanan yang dipilih sebelum mengisi pesanan. --}}
            <div class="mb-6 flex flex-col gap-3 rounded-lg bg-surface-container px-4 py-3 md:flex-row md:items-center md:justify-between">
                <div class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-primary">storefront</span>
                    <div>
                        <p class="font-label-md text-label-md text-on-surface">Jasa Titip Dipilih</p>
                        <p class="font-body-md text-body-md text-on-surface-variant">{{ $selectedJasa['nama'] }} - {{ $selectedJasa['area'] }}</p>
                    </div>
                </div>
                <a class="inline-flex items-center gap-2 font-label-md text-label-md text-primary hover:underline" href="{{ url('/pesanan/pilih-jasa') }}">
                    Ganti
                    <span class="material-symbols-outlined text-[18px]">swap_horiz</span>
                </a>
            </div>

            {{-- NOTIFIKASI VALIDASI: Menampilkan hasil atau kesalahan pengisian form. --}}
            @if(session('success'))
                <div class="mb-6 rounded-lg bg-green-100 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 rounded-lg bg-red-100 px-4 py-3 text-sm text-red-700">
                    Mohon lengkapi data pesanan dengan benar.
                </div>
            @endif

            {{-- INPUT PESANAN: Data dikirim sebagai multipart karena dapat memuat beberapa file. --}}
            <form class="space-y-6" id="jastipForm" action="{{ url('/pesanan/store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input name="jasa_slug" type="hidden" value="{{ old('jasa_slug', $selectedJasa['slug']) }}"/>

                @php
                    $itemFields = old('items', [['nama_barang' => '', 'jumlah' => 1]]);
                @endphp

                {{-- DAFTAR BARANG DINAMIS: Pengguna dapat menambah atau menghapus barang. --}}
                <div class="space-y-4">
                    <div class="flex items-center justify-between gap-4">
                        <label class="block font-label-md text-label-md text-on-surface">Daftar Barang</label>
                        <button class="inline-flex items-center justify-center gap-2 rounded-lg bg-surface-container px-4 py-2 font-label-md text-label-md text-primary transition-all hover:bg-surface-container-high active:scale-95" id="addItemBtn" type="button">
                            <span class="material-symbols-outlined text-[20px]">add</span>
                            Tambah Barang
                        </button>
                    </div>

                    <div class="space-y-4"
                         id="itemsList"
                         data-item-placeholder="{{ $selectedJasa['placeholder_barang'] }}"
                         data-accepts-attachments="{{ !empty($selectedJasa['menerima_lampiran']) ? 'true' : 'false' }}">
                        @foreach ($itemFields as $index => $itemField)
                            <div class="rounded-lg border border-outline-variant/40 bg-surface-container-low px-4 py-4" data-item-row>
                                <div class="mb-4 flex items-center justify-between gap-3">
                                    <p class="font-label-md text-label-md text-on-surface" data-item-title>Barang {{ $index + 1 }}</p>
                                    <button class="remove-item-btn inline-flex h-9 w-9 items-center justify-center rounded-lg text-on-surface-variant transition-all hover:bg-error-container hover:text-on-error-container active:scale-95 {{ count($itemFields) === 1 ? 'hidden' : '' }}" type="button" aria-label="Hapus barang">
                                        <span class="material-symbols-outlined text-[20px]">delete</span>
                                    </button>
                                </div>
                                <div class="grid grid-cols-1 gap-4 md:grid-cols-[1fr_140px]">
                                    <div class="space-y-2">
                                        <label class="block font-label-md text-label-md text-on-surface" data-item-name-label for="itemName{{ $index }}">Nama Barang</label>
                                        <div class="relative group">
                                            <input class="w-full px-4 py-3 bg-surface rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary focus:border-primary transition-all outline-none font-body-md" data-item-name id="itemName{{ $index }}" name="items[{{ $index }}][nama_barang]" placeholder="{{ $selectedJasa['placeholder_barang'] }}" required type="text" value="{{ $itemField['nama_barang'] ?? '' }}"/>
                                            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline-variant group-focus-within:text-primary transition-colors">shopping_bag</span>
                                        </div>
                                    </div>
                                    <div class="space-y-2">
                                        <label class="block font-label-md text-label-md text-on-surface" data-item-qty-label for="quantity{{ $index }}">Jumlah</label>
                                        <div class="relative group">
                                            <input class="w-full px-4 py-3 bg-surface rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary focus:border-primary transition-all outline-none font-body-md" data-item-qty id="quantity{{ $index }}" min="1" name="items[{{ $index }}][jumlah]" required type="number" value="{{ $itemField['jumlah'] ?? 1 }}"/>
                                            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline-variant group-focus-within:text-primary transition-colors">production_quantity_limits</span>
                                        </div>
                                    </div>
                                </div>
                                @if(!empty($selectedJasa['menerima_lampiran']))
                                    <div class="mt-4 space-y-2">
                                        <label class="block font-label-md text-label-md text-on-surface" data-item-file-label for="itemFiles{{ $index }}">File untuk Barang {{ $index + 1 }}</label>
                                        <label class="flex cursor-pointer items-center gap-3 rounded-lg border-2 border-dashed border-outline-variant bg-surface px-4 py-4 transition-all hover:border-primary hover:bg-surface-container">
                                            <span class="material-symbols-outlined text-primary text-[28px]">upload_file</span>
                                            <span class="grow">
                                                <span class="block font-label-md text-label-md text-on-surface">Pilih satu atau beberapa file</span>
                                                <span class="block font-label-sm text-label-sm text-on-surface-variant">PDF, JPG, PNG, atau Word. Maksimal 10 MB per file.</span>
                                            </span>
                                            <input class="sr-only" data-item-files id="itemFiles{{ $index }}" name="items[{{ $index }}][lampiran][]" type="file" multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,application/pdf,image/jpeg,image/png,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"/>
                                        </label>
                                        <div class="hidden rounded-lg bg-surface-container px-4 py-3 text-sm text-on-surface-variant" data-file-list></div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    @error('items.*.lampiran.*')
                        <p class="text-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- TEMPAT JASA: Nilainya dikunci berdasarkan jasa yang dipilih. --}}
                <div class="space-y-2">
                    <label class="block font-label-md text-label-md text-on-surface" for="source">Tempat Jasa Titip</label>
                    <div class="relative group">
                        <input class="w-full px-4 py-3 bg-surface rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary focus:border-primary transition-all outline-none font-body-md" id="source" name="nama_tempat_pesanan" readonly required type="text" value="{{ old('nama_tempat_pesanan', $selectedJasa['nama']) }}"/>
                        <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline-variant group-focus-within:text-primary transition-colors">storefront</span>
                    </div>
                </div>

                {{-- ALAMAT PENERIMA: Tujuan akhir pengantaran pesanan. --}}
                <div class="space-y-2">
                    <label class="block font-label-md text-label-md text-on-surface" for="address">Alamat Penerima</label>
                    <div class="relative group">
                        <textarea class="w-full px-4 py-3 bg-surface rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary focus:border-primary transition-all outline-none font-body-md resize-none" id="address" name="alamat_penerima" placeholder="Masukkan alamat lengkap Anda..." required rows="3">{{ old('alamat_penerima') }}</textarea>
                        <span class="material-symbols-outlined absolute right-3 top-4 text-outline-variant group-focus-within:text-primary transition-colors">location_on</span>
                    </div>
                </div>

                {{-- CATATAN TAMBAHAN: Instruksi opsional untuk JasRanger. --}}
                <div class="space-y-2">
                    <label class="block font-label-md text-label-md text-on-surface" for="notes">Catatan Tambahan</label>
                    <div class="relative group">
                        <textarea class="w-full px-4 py-3 bg-surface rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary focus:border-primary transition-all outline-none font-body-md resize-none" id="notes" name="catatan" placeholder="Detail ukuran, warna, atau instruksi khusus..." rows="3">{{ old('catatan') }}</textarea>
                        <span class="material-symbols-outlined absolute right-3 top-4 text-outline-variant group-focus-within:text-primary transition-colors">description</span>
                    </div>
                </div>

                <div class="pt-4">
                    <button class="w-full bg-primary-container text-on-primary-container py-4 rounded-xl font-headline-md text-headline-md shadow-[0px_10px_20px_rgba(37,99,235,0.2)] hover:bg-primary hover:shadow-[0px_15px_30px_rgba(37,99,235,0.3)] transition-all active:scale-[0.98] flex items-center justify-center gap-3 group" id="submitBtn" type="submit">
                        <span>Kirim Pesanan</span>
                        <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform">send</span>
                    </button>
                </div>
            </form>

            <div class="mt-8 flex items-center justify-center gap-6 opacity-60 grayscale hover:grayscale-0 transition-all duration-500">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[20px]">verified_user</span>
                    <span class="font-label-sm text-label-sm">Transaksi Aman</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[20px]">local_shipping</span>
                    <span class="font-label-sm text-label-sm">Kurir Terpercaya</span>
                </div>
            </div>
        </div>
    </div>
</main>

{{-- FOOTER: Informasi dan tautan pendukung aplikasi. --}}
<footer class="w-full py-stack-lg bg-surface-container-lowest border-t border-outline-variant/10">
    <div class="flex flex-col md:flex-row justify-between items-center px-margin-desktop max-w-container-max mx-auto gap-stack-md">
        <div class="flex flex-col items-center md:items-start gap-2">
            <div class="font-headline-md text-headline-md text-on-surface font-bold">Jastipin</div>
            <p class="font-body-md text-body-md text-on-surface-variant max-w-xs text-center md:text-left">
                © 2024 Jastipin. Solusi Titip Belanja Aman &amp; Terpercaya.
            </p>
        </div>
        <div class="flex flex-wrap justify-center gap-6">
            <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors" href="#">Tentang Kami</a>
            <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors" href="#">Syarat &amp; Ketentuan</a>
            <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors" href="#">Kebijakan Privasi</a>
            <a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors" href="#">Bantuan</a>
        </div>
        <div class="flex gap-4">
            <a class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center hover:bg-primary-container hover:text-on-primary-container transition-all" href="#">
                <span class="material-symbols-outlined">public</span>
            </a>
            <a class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center hover:bg-primary-container hover:text-on-primary-container transition-all" href="#">
                <span class="material-symbols-outlined">alternate_email</span>
            </a>
        </div>
    </div>
</footer>

{{-- SCRIPT FORM DINAMIS: Mengelola penambahan barang dan daftar file per barang. --}}
<script src="/js/pesanan-form.js"></script>
</body>
</html>
