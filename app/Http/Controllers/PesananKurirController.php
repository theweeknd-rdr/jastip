<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Support\PesananStatus;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class PesananKurirController extends Controller
{
    /**
     * OUTPUT: Menampilkan pesanan tersedia, aktif, selesai, dan pemasukan kurir.
     */
    public function dashboard()
    {
        $courierId = session('user_id');
        $courierOrders = Pesanan::where('courier.id', $courierId);

        $availableOrders = Pesanan::where('status', 'menunggu_courier')
            ->latest()
            ->get();

        $activeOrders = (clone $courierOrders)
            ->where('status', '!=', 'selesai')
            ->latest()
            ->get();

        $completedOrders = (clone $courierOrders)
            ->where('status', 'selesai')
            ->latest()
            ->limit(10)
            ->get();

        $totalIncome = (clone $courierOrders)
            ->where('status', 'selesai')
            ->sum('ongkos_jasa');

        return view('kurir.dashboard', [
            'availableOrders' => $availableOrders,
            'activeOrders' => $activeOrders,
            'completedOrders' => $completedOrders,
            'totalIncome' => $totalIncome,
            'statusFlow' => PesananStatus::COURIER_FLOW,
        ]);
    }

    /**
     * PROSES: Mengambil pesanan secara atomik agar tidak diterima dua kurir.
     */
    public function accept(string $id)
    {
        $pesanan = Pesanan::where('_id', $id)
            ->where('status', 'menunggu_courier')
            ->first();

        if (! $pesanan) {
            return back()->with('error', 'Pesanan sudah diterima JasRanger lain atau tidak tersedia.');
        }

        $updated = Pesanan::where('_id', $pesanan->getKey())
            ->where('status', 'menunggu_courier')
            ->update([
                'courier' => $this->currentCourierData(),
                'status' => 'diterima_courier',
                'status_history' => $this->appendStatusHistory($pesanan, 'diterima_courier'),
            ]);

        if ($updated === 0) {
            return back()->with('error', 'Pesanan baru saja diterima JasRanger lain.');
        }

        return back()->with('success', 'Pesanan berhasil diambil dan sudah masuk ke daftar pesanan Anda.');
    }

    /**
     * INPUT/PROSES: Memvalidasi dan menjalankan perpindahan status pesanan.
     */
    public function updateStatus(Request $request, string $id)
    {
        $validated = $this->validateStatusUpdate($request);
        $pesanan = Pesanan::findOrFail($id);

        $this->authorizeCourier($pesanan);

        if (! PesananStatus::canTransition($pesanan->status, $validated['status'])) {
            return back()->with('error', 'Status harus diperbarui sesuai urutan proses pesanan.');
        }

        $this->applyStatusDetails($pesanan, $request, $validated);
        $pesanan->status = $validated['status'];
        $pesanan->status_history = $this->appendStatusHistory($pesanan, $validated['status']);
        $pesanan->save();

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    // Memisahkan aturan input dari proses perubahan status.
    private function validateStatusUpdate(Request $request): array
    {
        return $request->validate([
            'status' => 'required|in:sampai_tempat_pesanan,dikirim,selesai',
            'harga_barang' => 'required_if:status,dikirim|nullable|integer|min:0|max:100000000',
            'ongkos_jasa' => 'required_if:status,dikirim|nullable|integer|min:0|max:100000000',
            'bukti_harga_barang' => 'required_if:status,dikirim|nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'bukti_selesai' => 'required_if:status,selesai|nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
        ]);
    }

    // Menjalankan proses tambahan yang hanya dibutuhkan status tertentu.
    private function applyStatusDetails(Pesanan $pesanan, Request $request, array $validated): void
    {
        match ($validated['status']) {
            'dikirim' => $this->applyDeliveryDetails($pesanan, $request, $validated),
            'selesai' => $this->applyCompletionDetails($pesanan, $request),
            default => null,
        };
    }

    // Menyimpan rincian biaya dan bukti harga ketika pesanan mulai diantar.
    private function applyDeliveryDetails(Pesanan $pesanan, Request $request, array $validated): void
    {
        $itemPrice = (int) $validated['harga_barang'];
        $serviceFee = (int) $validated['ongkos_jasa'];

        $pesanan->harga_barang = $itemPrice;
        $pesanan->ongkos_jasa = $serviceFee;
        $pesanan->total_bayar = $itemPrice + $serviceFee;
        $pesanan->bukti_harga_barang = $this->storeProof(
            $request->file('bukti_harga_barang'),
            'bukti-harga-barang'
        );
    }

    // Menyimpan foto penyelesaian dan waktu selesai pesanan.
    private function applyCompletionDetails(Pesanan $pesanan, Request $request): void
    {
        $pesanan->bukti_selesai = $this->storeProof(
            $request->file('bukti_selesai'),
            'bukti-pesanan-selesai'
        );
        $pesanan->tanggal_selesai = now();
    }

    // Menyimpan file bukti beserta metadata yang dibutuhkan.
    private function storeProof(UploadedFile $file, string $directory): array
    {
        return [
            'nama_file' => $file->getClientOriginalName(),
            'path' => $file->store($directory, 'public'),
            'mime_type' => $file->getClientMimeType(),
            'ukuran' => $file->getSize(),
            'diunggah_pada' => now(),
        ];
    }

    // Menambahkan perubahan status tanpa menghapus riwayat sebelumnya.
    private function appendStatusHistory(Pesanan $pesanan, string $status): array
    {
        $history = collect($pesanan->status_history ?? [])->values()->all();
        $history[] = [
            'status' => $status,
            'label' => PesananStatus::label($status),
            'waktu' => now(),
            'oleh' => session('nama'),
        ];

        return $history;
    }

    // Mengambil identitas kurir minimum yang disimpan pada pesanan.
    private function currentCourierData(): array
    {
        return [
            'id' => session('user_id'),
            'nama' => session('nama'),
        ];
    }

    // Perubahan hanya boleh dilakukan kurir yang mengambil pesanan.
    private function authorizeCourier(Pesanan $pesanan): void
    {
        abort_unless(
            (string) data_get($pesanan, 'courier.id') === (string) session('user_id'),
            403
        );
    }
}
