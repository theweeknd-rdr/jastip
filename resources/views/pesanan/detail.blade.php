<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail {{ $pesanan->order_code }} - Jastipin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700&family=Material+Symbols+Outlined&display=swap" rel="stylesheet">
    <style>body{font-family:Inter,sans-serif;background:#f8f9ff;color:#0b1c30}h1,h2,h3{font-family:Montserrat,sans-serif}.material-symbols-outlined{vertical-align:middle}</style>
</head>
<body>
{{-- DATA TAMPILAN: Menyiapkan urutan status dan kondisi form pembayaran. --}}
@php
    $progressFlow = $statusFlow;
    $labels = \App\Support\PesananStatus::SHORT_LABELS;
    $accessibleLabels = ['sampai_tempat_pesanan' => 'Sampai Tempat'];
    $icons = \App\Support\PesananStatus::ICONS;
    $currentIndex = \App\Support\PesananStatus::position($pesanan->status, $progressFlow);
    $paymentErrors = $errors->getBag('payment');
    $showPaymentForm = $paymentErrors->any() || session('payment_error') || old('jumlah_pembayaran');
@endphp
{{-- HEADER: Navigasi kembali menuju riwayat pesanan. --}}
<header class="border-b border-blue-100 bg-white"><nav class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 md:px-8"><a href="{{ url('/dashboard') }}" class="text-xl font-bold text-blue-700">Jastipin</a><a href="{{ url('/pesanan/riwayat') }}" class="rounded-full bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700">Kembali ke Riwayat</a></nav></header>
<main class="mx-auto max-w-6xl space-y-6 px-4 py-8 md:px-8">
    {{-- RINGKASAN PESANAN: Menampilkan kode, jasa, dan waktu pembuatan pesanan. --}}
    <section class="rounded-2xl bg-blue-700 p-7 text-white">
        <span class="rounded-md bg-white/15 px-3 py-1 text-sm font-bold">#{{ $pesanan->order_code }}</span>
        <h1 class="mt-4 text-3xl font-bold">{{ $pesanan->tempat_pesanan }}</h1>
        <p class="mt-2 text-blue-100">Pesanan dibuat {{ optional($pesanan->tanggal_pesan)->format('d M Y, H:i') }}</p>
    </section>

    {{-- STATUS PESANAN: Menampilkan progres pengantaran secara berurutan. --}}
    <section class="rounded-2xl border border-blue-100 bg-white px-5 py-6 shadow-sm md:px-10">
        <h2 class="text-lg font-bold">Status Pesanan</h2>
        <div class="mt-8 overflow-x-auto pb-2">
            <div data-testid="order-status-timeline" class="flex min-w-[620px] items-start">
                @foreach($progressFlow as $index => $status)
                    @php
                        $active = $currentIndex !== false && $index <= $currentIndex;
                        $lineActive = $currentIndex !== false && $index < $currentIndex;
                    @endphp
                    <div class="relative flex flex-1 flex-col items-center text-center" data-status="{{ $status }}">
                        @if($index < count($progressFlow) - 1)
                            <span class="absolute left-1/2 top-[17px] h-0.5 w-full {{ $lineActive ? 'bg-blue-600' : 'bg-slate-200' }}"></span>
                        @endif
                        <span class="relative z-10 grid h-9 w-9 place-items-center rounded-full border-2 {{ $active ? 'border-blue-600 bg-blue-600 text-white' : 'border-slate-200 bg-white text-slate-300' }}">
                            <span class="material-symbols-outlined text-[17px]">{{ $icons[$status] }}</span>
                        </span>
                        <span aria-label="{{ $accessibleLabels[$status] ?? $labels[$status] }}"
                              class="mt-3 text-[11px] font-semibold {{ $active ? 'text-blue-700' : 'text-slate-400' }}">
                            {{ $labels[$status] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- PEMBAYARAN: Menampilkan form bayar atau bukti pembayaran setelah pesanan selesai. --}}
    @if($pesanan->status === 'selesai')
    <section class="rounded-2xl border border-blue-100 bg-white p-6 shadow-sm md:p-8">
        @if(!empty($pesanan->pembayaran))
            <div class="flex flex-col justify-between gap-5 md:flex-row md:items-center">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold uppercase tracking-wide text-emerald-700"><span class="material-symbols-outlined text-[16px]">verified</span>Lunas</span>
                    <h2 class="mt-4 text-xl font-bold">Bukti Pembayaran</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ data_get($pesanan, 'pembayaran.nomor_pembayaran') }}</p>
                </div>
                <a href="{{ url('/pesanan/'.$pesanan->_id.'/pembayaran/bukti') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-700 px-5 py-3 text-sm font-semibold text-white"><span class="material-symbols-outlined text-[18px]">download</span>Download Bukti PDF</a>
            </div>
            <dl class="mt-6 grid gap-4 rounded-xl bg-slate-50 p-5 text-sm sm:grid-cols-3">
                <div><dt class="text-slate-500">Jumlah Dibayar</dt><dd class="mt-1 font-bold text-blue-700">Rp {{ number_format((int) data_get($pesanan, 'pembayaran.jumlah'), 0, ',', '.') }}</dd></div>
                <div><dt class="text-slate-500">Metode</dt><dd class="mt-1 font-semibold">{{ data_get($pesanan, 'pembayaran.metode') }}</dd></div>
                <div><dt class="text-slate-500">Tanggal Pembayaran</dt><dd class="mt-1 font-semibold">{{ \Illuminate\Support\Carbon::parse(data_get($pesanan, 'pembayaran.dibayar_pada'))->format('d M Y, H:i') }}</dd></div>
            </dl>
        @else
            <div class="flex flex-col justify-between gap-5 md:flex-row md:items-center">
                <div><h2 class="text-xl font-bold">Pembayaran Pesanan</h2><p class="mt-2 text-sm text-slate-500">Pengantaran selesai. Silakan selesaikan pembayaran sesuai total tagihan.</p></div>
                <button id="toggle-payment-form" type="button" class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-700 px-6 py-3 text-sm font-semibold text-white"><span class="material-symbols-outlined text-[18px]">payments</span>Bayar</button>
            </div>

            <div id="payment-form" class="{{ $showPaymentForm ? '' : 'hidden' }} mt-6 border-t border-slate-100 pt-6">
                @if(session('payment_error'))<div class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm font-medium text-red-700">{{ session('payment_error') }}</div>@endif
                @if($paymentErrors->any())<div class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm font-medium text-red-700">{{ $paymentErrors->first() }}</div>@endif
                <form action="{{ url('/pesanan/'.$pesanan->_id.'/bayar') }}" method="POST" class="grid gap-4 md:grid-cols-[1fr_auto] md:items-end">@csrf
                    <label class="block text-sm font-semibold text-slate-700">Jumlah Pembayaran
                        <span class="mt-1 block text-xs font-normal text-slate-500">Total tagihan: Rp {{ number_format((int) $pesanan->total_bayar, 0, ',', '.') }}</span>
                        <input name="jumlah_pembayaran" type="number" min="1" max="200000000" required value="{{ old('jumlah_pembayaran', (int) $pesanan->total_bayar) }}" class="mt-3 w-full rounded-lg border-slate-200" placeholder="Masukkan jumlah pembayaran">
                    </label>
                    <button type="submit" class="rounded-lg bg-emerald-600 px-7 py-3 text-sm font-semibold text-white">Bayar Sekarang</button>
                </form>
            </div>
        @endif
    </section>
    @endif

    {{-- DETAIL PESANAN: Memisahkan daftar barang dengan rincian biaya dan pengiriman. --}}
    <div class="grid gap-6 lg:grid-cols-[1fr_360px]">
        {{-- DAFTAR BARANG DAN LAMPIRAN: Setiap file dibuka melalui endpoint aplikasi. --}}
        <section class="rounded-2xl border border-blue-100 bg-white p-6">
            <h2 class="text-xl font-bold">Barang dan File</h2>
            <div class="mt-5 space-y-4">
                @foreach(collect($pesanan->items ?? []) as $index => $item)
                    @php
                        $files = collect($item['lampiran'] ?? []);
                        if ($files->isEmpty() && $index === 0) {
                            $files = collect($pesanan->lampiran ?? []);
                        }
                    @endphp
                    <article class="rounded-xl bg-slate-50 p-5">
                        <div class="flex justify-between gap-4"><h3 class="font-bold">{{ $index + 1 }}. {{ $item['nama_barang'] ?? '-' }}</h3><span class="rounded-full bg-blue-100 px-3 py-1 text-sm font-bold text-blue-700">Jumlah {{ $item['jumlah'] ?? 1 }}</span></div>
                        @if($files->isNotEmpty())
                            <div class="mt-4 flex flex-wrap gap-2">@foreach($files as $fileIndex => $file)<a href="{{ url('/pesanan/'.$pesanan->_id.'/lampiran/'.$index.'/'.$fileIndex) }}" target="_blank" class="inline-flex items-center gap-2 rounded-lg bg-white px-3 py-2 text-sm font-semibold text-blue-700 shadow-sm"><span class="material-symbols-outlined text-[18px]">description</span>{{ $file['nama_file'] ?? 'Lampiran' }}</a>@endforeach</div>
                        @else
                            <p class="mt-3 text-sm text-slate-500">Tidak ada file untuk barang ini.</p>
                        @endif
                    </article>
                @endforeach
            </div>
        </section>

        {{-- INFORMASI SAMPING: Biaya, tujuan pengiriman, dan bukti selesai. --}}
        <aside class="space-y-5">
            <section class="rounded-2xl border border-blue-100 bg-white p-6">
                <h2 class="text-xl font-bold">Rincian Biaya</h2>
                <dl class="mt-5 space-y-3 text-sm">
                    <div class="flex justify-between"><dt class="text-slate-500">Harga barang</dt><dd class="font-semibold">Rp {{ number_format((int) $pesanan->harga_barang, 0, ',', '.') }}</dd></div>
                    <div class="flex justify-between"><dt class="text-slate-500">Ongkos jasa</dt><dd class="font-semibold">Rp {{ number_format((int) $pesanan->ongkos_jasa, 0, ',', '.') }}</dd></div>
                    <div class="flex justify-between border-t pt-3 text-base"><dt class="font-bold">Total bayar</dt><dd class="font-bold text-blue-700">Rp {{ number_format((int) $pesanan->total_bayar, 0, ',', '.') }}</dd></div>
                </dl>
                @if(!empty($pesanan->bukti_harga_barang))
                    <a href="{{ url('/pesanan/'.$pesanan->_id.'/bukti-harga-barang') }}" target="_blank" class="mt-5 inline-flex items-center gap-2 rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white">
                        <span class="material-symbols-outlined text-[18px]">receipt_long</span>Lihat Bukti Harga Barang
                    </a>
                @endif
            </section>
            <section class="rounded-2xl border border-blue-100 bg-white p-6">
                <h2 class="text-xl font-bold">Pengiriman</h2>
                <p class="mt-4 text-sm text-slate-500">JasRanger</p><p class="font-semibold">{{ data_get($pesanan, 'courier.nama', 'Belum ada JasRanger') }}</p>
                <p class="mt-4 text-sm text-slate-500">Alamat penerima</p><p class="font-semibold">{{ $pesanan->alamat_penerima }}</p>
                <p class="mt-4 text-sm text-slate-500">Catatan</p><p class="font-semibold">{{ $pesanan->catatan ?: 'Tidak ada catatan' }}</p>
            </section>
            @if(!empty($pesanan->bukti_selesai))
            <section class="rounded-2xl border border-emerald-100 bg-white p-6">
                <h2 class="text-xl font-bold">Bukti Pesanan Selesai</h2>
                <a href="{{ url('/pesanan/'.$pesanan->_id.'/bukti-selesai') }}" target="_blank" class="mt-4 block overflow-hidden rounded-xl bg-slate-100">
                    <img src="{{ url('/pesanan/'.$pesanan->_id.'/bukti-selesai') }}" alt="Foto bukti pesanan selesai" class="h-52 w-full object-cover">
                </a>
                <p class="mt-3 text-sm text-slate-500">{{ data_get($pesanan, 'bukti_selesai.nama_file') }}</p>
                <a href="{{ url('/pesanan/'.$pesanan->_id.'/bukti-selesai?download=1') }}" class="mt-4 inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white"><span class="material-symbols-outlined text-[18px]">download</span>Unduh Bukti Selesai</a>
            </section>
            @endif
        </aside>
    </div>

    {{-- ULASAN: Pemesan dapat memberi satu ulasan setelah pesanan selesai. --}}
    @if($pesanan->status === 'selesai')
    <section class="rounded-2xl border border-amber-100 bg-white p-6 shadow-sm md:p-8">
        @if(!empty($pesanan->ulasan))
            <h2 class="text-xl font-bold">Ulasan Anda</h2>
            <div class="mt-4 flex gap-1 text-amber-400">
                @for($star = 1; $star <= 5; $star++)<span class="material-symbols-outlined text-[22px]">{{ $star <= data_get($pesanan, 'ulasan.rating', 0) ? 'star' : 'star_outline' }}</span>@endfor
            </div>
            <p class="mt-3 text-sm leading-6 text-slate-600">{{ data_get($pesanan, 'ulasan.komentar') }}</p>
        @else
            <h2 class="text-xl font-bold">Beri Ulasan JasRanger</h2>
            <p class="mt-2 text-sm text-slate-500">Bagikan pengalaman Anda setelah pesanan sampai.</p>
            @if(session('error'))<div class="mt-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>@endif
            @if($errors->any())<div class="mt-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>@endif
            <form action="{{ url('/pesanan/'.$pesanan->_id.'/ulasan') }}" method="POST" class="mt-5 space-y-4">@csrf
                <label class="block text-sm font-medium text-slate-600">Rating
                    <select name="rating" required class="mt-2 w-full rounded-lg border-slate-200">
                        <option value="">Pilih rating</option>
                        @for($rating = 5; $rating >= 1; $rating--)<option value="{{ $rating }}">{{ $rating }} bintang</option>@endfor
                    </select>
                </label>
                <label class="block text-sm font-medium text-slate-600">Komentar<textarea name="komentar" required minlength="5" maxlength="1000" rows="4" class="mt-2 w-full resize-none rounded-lg border-slate-200" placeholder="Ceritakan pengalaman Anda..."></textarea></label>
                <button class="rounded-lg bg-blue-700 px-5 py-3 text-sm font-semibold text-white" type="submit">Kirim Ulasan</button>
            </form>
        @endif
    </section>
    @endif
</main>
@if($pesanan->status === 'selesai' && empty($pesanan->pembayaran))
{{-- SCRIPT PEMBAYARAN: Membuka dan menutup form pembayaran. --}}
<script>
    document.getElementById('toggle-payment-form')?.addEventListener('click', function () {
        document.getElementById('payment-form')?.classList.toggle('hidden');
    });
</script>
@endif
</body>
</html>
