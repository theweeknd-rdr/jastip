{{-- DATA KARTU: Menyiapkan label, progres, dan tampilan sesuai jenis jasa. --}}
@php
    $statusLabels = \App\Support\PesananStatus::COURIER_LABELS;
    $items = collect($order->items ?? []);
    $firstItem = $items->first();
    $extraItems = max($items->count() - 1, 0);
    $isPhotocopy = $order->jasa_slug === 'titip-fotocopy-telkom-university';
    $serviceIcon = $isPhotocopy ? 'content_copy' : 'restaurant';
    $serviceColor = $isPhotocopy ? 'bg-violet-50 text-violet-700' : 'bg-orange-50 text-orange-700';
    $flow = $statusFlow;
    $flowLabels = \App\Support\PesananStatus::SHORT_LABELS;
    $flowIcons = \App\Support\PesananStatus::ICONS;
    $currentIndex = \App\Support\PesananStatus::position($order->status, $flow);
    $accentClass = $order->status === 'dikirim' ? 'border-l-amber-400' : ($order->status === 'selesai' ? 'border-l-emerald-500' : 'border-l-blue-600');
@endphp

{{-- MODE TERSEDIA: Kartu pesanan yang belum diambil kurir. --}}
@if($mode === 'available')
<article class="rounded-xl border border-slate-100 bg-white p-5 shadow-[0_10px_28px_rgba(15,23,42,0.06)]">
    <div class="flex items-start gap-4">
        <div class="grid h-14 w-14 shrink-0 place-items-center rounded-lg {{ $serviceColor }}">
            <span class="material-symbols-outlined text-[28px]">{{ $serviceIcon }}</span>
        </div>
        <div class="min-w-0 grow">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 class="truncate text-sm font-bold">{{ $firstItem['nama_barang'] ?? $order->tempat_pesanan }}</h3>
                    <p class="mt-1 flex items-center gap-1 text-[10px] text-slate-500">
                        <span class="material-symbols-outlined text-[13px]">shopping_bag</span>
                        {{ $order->tempat_pesanan }}
                        @if($extraItems > 0) · +{{ $extraItems }} barang @endif
                    </p>
                </div>
                <div class="shrink-0 text-right">
                    <p class="text-[9px] font-medium text-slate-400">Biaya</p>
                    <p class="mt-1 text-[10px] font-bold text-amber-700">Diisi saat diantar</p>
                </div>
            </div>
            <div class="mt-5 space-y-3 text-xs">
                <div class="flex gap-3"><span class="material-symbols-outlined text-[17px] text-blue-700">location_on</span><div><p class="text-[9px] font-bold uppercase text-slate-400">Pickup</p><p class="mt-0.5 font-medium">{{ $order->jasa_area }}</p></div></div>
                <div class="flex gap-3"><span class="material-symbols-outlined text-[17px] text-amber-600">near_me</span><div><p class="text-[9px] font-bold uppercase text-slate-400">Destination</p><p class="mt-0.5 font-medium">{{ $order->alamat_penerima }}</p></div></div>
            </div>
        </div>
    </div>

    <form action="{{ url('/kurir/pesanan/'.$order->_id.'/terima') }}" method="POST" class="mt-5">@csrf
        <button class="w-full rounded-lg bg-blue-700 px-5 py-3 text-xs font-semibold text-white transition hover:bg-blue-800" type="submit">Ambil Pesanan</button>
    </form>
</article>
@else
{{-- MODE AKTIF/SELESAI: Kartu pesanan yang sudah menjadi tanggung jawab kurir. --}}
<article class="rounded-xl border border-slate-100 border-l-[3px] {{ $accentClass }} bg-white p-5 shadow-[0_10px_28px_rgba(15,23,42,0.06)]">
    <div class="flex items-start justify-between gap-3">
        <div>
            <h3 class="text-sm font-bold">{{ $firstItem['nama_barang'] ?? $order->tempat_pesanan }}</h3>
            <p class="mt-2 flex items-center gap-1 text-[9px] font-bold uppercase tracking-wide {{ $order->status === 'dikirim' ? 'text-amber-600' : ($order->status === 'selesai' ? 'text-emerald-600' : 'text-blue-700') }}">
                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>{{ $statusLabels[$order->status] ?? $order->status }}
            </p>
        </div>
        <span class="material-symbols-outlined rounded-md bg-slate-50 p-1 text-[18px] text-slate-500">more_vert</span>
    </div>

    {{-- PROGRES STATUS: Menampilkan posisi pesanan dalam alur kerja kurir. --}}
    <div class="mt-5 grid grid-cols-4">
        @foreach($flow as $index => $status)
            @php $passed = $currentIndex !== false && $index <= $currentIndex; @endphp
            <div class="relative flex flex-col items-center text-center">
                @if($index < count($flow) - 1)<span class="absolute left-1/2 top-[9px] h-px w-full {{ $index < $currentIndex ? 'bg-blue-600' : 'bg-slate-200' }}"></span>@endif
                <span class="relative z-10 grid h-[18px] w-[18px] place-items-center rounded-full {{ $passed ? 'bg-blue-700 text-white' : 'bg-slate-100 text-slate-300' }}">
                    <span class="material-symbols-outlined text-[11px]">{{ $flowIcons[$status] }}</span>
                </span>
                <span class="mt-2 text-[8px] font-medium {{ $passed ? 'text-slate-600' : 'text-slate-300' }}">{{ $flowLabels[$status] }}</span>
            </div>
        @endforeach
    </div>

    {{-- DETAIL DAN AKSI: Menampilkan informasi serta tombol status berikutnya. --}}
    <div class="mt-5">
        <details class="grow">
            <summary class="cursor-pointer rounded-lg border border-slate-300 px-4 py-2 text-center text-[10px] font-semibold text-slate-600 transition hover:border-blue-500 hover:text-blue-700">Lihat Detail</summary>
            <div class="mt-3 space-y-2 rounded-lg bg-slate-50 p-3 text-[11px] text-slate-600">
                <p><strong>Pemesan:</strong> {{ data_get($order, 'customer.nama', '-') }}</p>
                <p><strong>Alamat:</strong> {{ $order->alamat_penerima }}</p>
                <p><strong>Total:</strong> Rp {{ number_format((int) $order->total_bayar, 0, ',', '.') }}</p>
                @foreach($items as $item)<p>· {{ $item['nama_barang'] ?? '-' }} x{{ $item['jumlah'] ?? 1 }}</p>@endforeach
                @if(!empty($order->bukti_selesai))
                    <a href="{{ url('/pesanan/'.$order->_id.'/bukti-selesai?download=1') }}" class="inline-flex items-center gap-1 font-semibold text-emerald-700">
                        <span class="material-symbols-outlined text-[15px]">download</span>Unduh bukti selesai
                    </a>
                @endif
                @if(!empty($order->bukti_harga_barang))
                    <a href="{{ url('/pesanan/'.$order->_id.'/bukti-harga-barang') }}" target="_blank" class="inline-flex items-center gap-1 font-semibold text-blue-700">
                        <span class="material-symbols-outlined text-[15px]">receipt_long</span>Lihat bukti harga barang
                    </a>
                @endif
                @if(!empty($order->ulasan))
                    <div class="border-t border-slate-200 pt-2">
                        <p class="font-semibold text-amber-600">{{ data_get($order, 'ulasan.rating') }}/5 bintang</p>
                        <p class="mt-1 italic">“{{ data_get($order, 'ulasan.komentar') }}”</p>
                    </div>
                @endif
            </div>
        </details>
        @if($order->status === 'diterima_courier')
            <form action="{{ url('/kurir/pesanan/'.$order->_id.'/status') }}" method="POST" class="mt-3">@csrf
                <input type="hidden" name="status" value="sampai_tempat_pesanan">
                <button class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-blue-700 px-5 py-3 text-xs font-semibold text-white" type="submit">
                    <span class="material-symbols-outlined text-[17px]">storefront</span>Sampai di Tempat Pesanan
                </button>
            </form>
        @elseif(in_array($order->status, ['sampai_tempat_pesanan', 'diproses'], true))
            <form action="{{ url('/kurir/pesanan/'.$order->_id.'/status') }}" method="POST" enctype="multipart/form-data" class="mt-3 rounded-lg border border-blue-100 bg-blue-50/70 p-4">@csrf
                <input type="hidden" name="status" value="dikirim">
                <p class="mb-3 text-xs font-semibold text-blue-900">Isi biaya ketika pesanan siap diantar</p>
                <div class="grid gap-3 sm:grid-cols-2">
                    <label class="text-[11px] font-medium text-slate-600">Harga barang<input id="harga-barang-{{ $order->_id }}" name="harga_barang" type="number" min="0" required placeholder="85000" class="mt-1 w-full rounded-lg border-blue-200 text-sm"></label>
                    <label class="text-[11px] font-medium text-slate-600">Ongkos kirim / jasa<input id="ongkos-jasa-{{ $order->_id }}" name="ongkos_jasa" type="number" min="0" required placeholder="15000" class="mt-1 w-full rounded-lg border-blue-200 text-sm"></label>
                </div>
                <label class="mt-3 block text-[11px] font-medium text-slate-600">Foto bukti harga barang
                    <input id="bukti-harga-barang-{{ $order->_id }}" name="bukti_harga_barang" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" capture="environment" required data-testid="bukti-harga-barang" class="mt-2 block w-full rounded-lg border border-blue-200 bg-white text-xs file:mr-3 file:border-0 file:bg-blue-700 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-white">
                </label>
                <p class="mt-2 text-[10px] text-slate-500">Unggah foto nota atau bukti harga barang. Maksimal 10 MB.</p>
                <button class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-blue-700 px-5 py-3 text-xs font-semibold text-white" type="submit">
                    <span class="material-symbols-outlined text-[17px]">local_shipping</span>Pesanan Diantar
                </button>
            </form>
        @elseif($order->status === 'dikirim')
            <form action="{{ url('/kurir/pesanan/'.$order->_id.'/status') }}" method="POST" enctype="multipart/form-data" class="mt-3 rounded-lg border border-emerald-100 bg-emerald-50/70 p-4">@csrf
                <input type="hidden" name="status" value="selesai">
                <label class="block text-[11px] font-medium text-slate-600">Foto bukti pesanan selesai
                    <input name="bukti_selesai" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required class="mt-2 block w-full rounded-lg border border-emerald-200 bg-white text-xs file:mr-3 file:border-0 file:bg-emerald-600 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-white">
                </label>
                <p class="mt-2 text-[10px] text-slate-500">Unggah foto penyerahan barang. Maksimal 10 MB.</p>
                <button class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-emerald-600 px-5 py-3 text-xs font-semibold text-white" type="submit">
                    <span class="material-symbols-outlined text-[17px]">check_circle</span>Pesanan Selesai
                </button>
            </form>
        @endif
    </div>
</article>
@endif
