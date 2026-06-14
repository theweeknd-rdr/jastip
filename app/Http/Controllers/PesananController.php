<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Support\PesananStatus;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class PesananController extends Controller
{
    // Daftar layanan menjadi satu sumber data untuk pilihan dan pembuatan pesanan.
    private const SERVICES = [
        [
            'slug' => 'titip-fotocopy-telkom-university',
            'nama' => 'Titip Fotocopy Telkom University',
            'area' => 'Sekitar Telkom University',
            'deskripsi' => 'Titip print, fotocopy, jilid, scan, atau ambil dokumen di area kampus.',
            'ikon' => 'content_copy',
            'placeholder_barang' => 'Contoh: Print modul BASDAT, jilid laporan',
            'menerima_lampiran' => true,
        ],
        [
            'slug' => 'titip-makanan-wdp',
            'nama' => 'Titip Makanan WDP',
            'area' => 'WDP',
            'deskripsi' => 'Titip beli makanan atau minuman dari area WDP dengan pilihan yang tersedia.',
            'ikon' => 'restaurant',
            'placeholder_barang' => 'Contoh: Ayam geprek, es teh',
            'menerima_lampiran' => false,
        ],
        [
            'slug' => 'titip-makanan-gku',
            'nama' => 'Titip Makanan GKU',
            'area' => 'GKU',
            'deskripsi' => 'Titip beli makanan atau minuman dari area GKU untuk kebutuhan cepat di kampus.',
            'ikon' => 'lunch_dining',
            'placeholder_barang' => 'Contoh: Nasi goreng, kopi susu',
            'menerima_lampiran' => false,
        ],
    ];

    /**
     * OUTPUT: Menampilkan halaman pilihan jasa titip.
     */
    public function chooseService()
    {
        return view('pesanan.pilih_jasa', [
            'jasaOptions' => self::SERVICES,
        ]);
    }

    /**
     * INPUT/OUTPUT: Memastikan jasa valid sebelum menampilkan form pesanan.
     */
    public function create(Request $request)
    {
        $selectedJasa = $this->findService($request->query('jasa'));

        if (! $selectedJasa) {
            return redirect('/pesanan/pilih-jasa')
                ->with('error', 'Pilih jasa titip terlebih dahulu sebelum mengisi form.');
        }

        return view('pesanan.buat_pesanan', compact('selectedJasa'));
    }

    /**
     * INPUT/PROSES/OUTPUT: Memvalidasi dan menyimpan pesanan baru.
     */
    public function store(Request $request)
    {
        $validated = $this->validateNewOrder($request);
        $selectedJasa = $this->findService($validated['jasa_slug']);

        if (! $selectedJasa) {
            return redirect('/pesanan/pilih-jasa')
                ->with('error', 'Jasa titip yang dipilih tidak tersedia.');
        }

        [$items, $allAttachments] = $this->prepareOrderItems($request, $validated['items'], $selectedJasa);

        $this->createOrder($validated, $selectedJasa, $items, $allAttachments);

        return redirect('/dashboard')->with('success', 'Pesanan berhasil dibuat');
    }

    /**
     * OUTPUT: Menampilkan riwayat pesanan milik pemesan yang sedang login.
     */
    public function history()
    {
        $pesanan = Pesanan::where('customer.id', session('user_id'))
            ->latest()
            ->get();

        return view('pesanan.riwayat', compact('pesanan'));
    }

    /**
     * OUTPUT: Menampilkan detail pesanan setelah memeriksa kepemilikannya.
     */
    public function show(string $id)
    {
        $pesanan = Pesanan::findOrFail($id);
        $this->authorizeCustomer($pesanan);

        return view('pesanan.detail', [
            'pesanan' => $pesanan,
            'statusFlow' => PesananStatus::FLOW,
        ]);
    }

    /**
     * INPUT/PROSES: Menyimpan satu ulasan setelah pesanan selesai.
     */
    public function storeReview(Request $request, string $id)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string|min:5|max:1000',
        ]);

        $pesanan = Pesanan::findOrFail($id);
        $this->authorizeCustomer($pesanan);

        $reviewError = $this->validateReviewState($pesanan);

        if ($reviewError) {
            return back()->with('error', $reviewError);
        }

        $pesanan->ulasan = [
            'rating' => (int) $validated['rating'],
            'komentar' => trim($validated['komentar']),
            'customer_nama' => session('nama'),
            'dibuat_pada' => now(),
        ];
        $pesanan->save();

        return back()->with('success', 'Ulasan berhasil dikirim kepada JasRanger.');
    }

    // Mencari konfigurasi layanan berdasarkan slug dari request.
    private function findService(?string $slug): ?array
    {
        foreach (self::SERVICES as $service) {
            if ($service['slug'] === $slug) {
                return $service;
            }
        }

        return null;
    }

    // Memisahkan aturan input dari proses penyimpanan pesanan.
    private function validateNewOrder(Request $request): array
    {
        return $request->validate([
            'jasa_slug' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.nama_barang' => 'required|string|max:255',
            'items.*.jumlah' => 'required|integer|min:1',
            'items.*.lampiran' => 'nullable|array',
            'items.*.lampiran.*' => 'file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
            'alamat_penerima' => 'required|string',
            'catatan' => 'nullable|string',
        ]);
    }

    /**
     * PROSES: Menyiapkan setiap barang dan menggabungkan metadata lampirannya.
     *
     * @return array{0: array, 1: array}
     */
    private function prepareOrderItems(Request $request, array $submittedItems, array $selectedJasa): array
    {
        $allAttachments = [];

        $items = collect($submittedItems)
            ->map(function (array $item, int $index) use ($request, $selectedJasa, &$allAttachments) {
                $itemAttachments = $this->storeItemAttachments($request, $index, $selectedJasa);
                $allAttachments = [...$allAttachments, ...$itemAttachments];

                return [
                    'nama_barang' => trim($item['nama_barang']),
                    'jumlah' => (int) $item['jumlah'],
                    'lampiran' => $itemAttachments,
                ];
            })
            ->values()
            ->all();

        return [$items, $allAttachments];
    }

    // Menyimpan seluruh lampiran milik satu barang.
    private function storeItemAttachments(Request $request, int $itemIndex, array $selectedJasa): array
    {
        if (! $selectedJasa['menerima_lampiran']) {
            return [];
        }

        return collect($request->file("items.$itemIndex.lampiran", []))
            ->map(fn (UploadedFile $file): array => [
                'nama_file' => $file->getClientOriginalName(),
                'path' => $file->store('lampiran-fotocopy', 'public'),
                'mime_type' => $file->getClientMimeType(),
                'ukuran' => $file->getSize(),
            ])
            ->values()
            ->all();
    }

    // Membentuk dokumen pesanan baru lalu menyimpannya ke MongoDB.
    private function createOrder(array $validated, array $selectedJasa, array $items, array $allAttachments): void
    {
        Pesanan::create([
            'order_code' => 'JT'.time(),
            'customer' => [
                'id' => session('user_id'),
                'nama' => session('nama'),
            ],
            'courier' => null,
            'jasa_slug' => $selectedJasa['slug'],
            'jasa_area' => $selectedJasa['area'],
            'items' => $items,
            'lampiran' => $allAttachments,
            'nama_barang' => $items[0]['nama_barang'],
            'jumlah' => collect($items)->sum('jumlah'),
            'tempat_pesanan' => $selectedJasa['nama'],
            'alamat_penerima' => $validated['alamat_penerima'],
            'catatan' => $validated['catatan'] ?? null,
            'harga_barang' => 0,
            'ongkos_jasa' => 0,
            'total_bayar' => 0,
            'status' => 'menunggu_courier',
            'status_history' => [[
                'status' => 'menunggu_courier',
                'label' => PesananStatus::label('menunggu_courier'),
                'waktu' => now(),
                'oleh' => session('nama'),
            ]],
            'pembayaran' => null,
            'tanggal_pesan' => now(),
            'tanggal_selesai' => null,
        ]);
    }

    // Menghasilkan pesan kesalahan jika ulasan belum dapat disimpan.
    private function validateReviewState(Pesanan $pesanan): ?string
    {
        if ($pesanan->status !== 'selesai') {
            return 'Ulasan hanya dapat diberikan setelah pesanan selesai.';
        }

        return ! empty($pesanan->ulasan)
            ? 'Pesanan ini sudah memiliki ulasan.'
            : null;
    }

    // Aksi pemesan hanya dapat dilakukan oleh pemilik pesanan.
    private function authorizeCustomer(Pesanan $pesanan): void
    {
        abort_unless(
            (string) data_get($pesanan, 'customer.id') === (string) session('user_id'),
            403
        );
    }
}
