<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FilePesananController extends Controller
{
    // Menampilkan bukti harga barang kepada pihak yang terlibat dalam pesanan.
    public function showItemPriceProof(Request $request, string $id)
    {
        return $this->showProof($request, $id, 'bukti_harga_barang', 'Bukti harga barang');
    }

    // Menampilkan bukti penyelesaian kepada pihak yang terlibat dalam pesanan.
    public function showCompletionProof(Request $request, string $id)
    {
        return $this->showProof($request, $id, 'bukti_selesai', 'Bukti selesai');
    }

    // Menampilkan lampiran barang melalui endpoint aplikasi.
    public function showAttachment(Request $request, string $id, int $itemIndex, int $fileIndex)
    {
        $pesanan = Pesanan::findOrFail($id);
        $this->authorizeOrderAccess($pesanan);

        $attachment = $this->findAttachment($pesanan, $itemIndex, $fileIndex);
        abort_unless($attachment, 404, 'Lampiran tidak ditemukan.');

        return $this->servePublicFile($request, $attachment, 'Lampiran');
    }

    // Memeriksa akses sebelum menampilkan satu jenis bukti.
    private function showProof(Request $request, string $id, string $proofField, string $proofLabel)
    {
        $pesanan = Pesanan::findOrFail($id);
        $this->authorizeOrderAccess($pesanan);

        return $this->servePublicFile($request, data_get($pesanan, $proofField), $proofLabel);
    }

    // Mendukung lampiran per barang dan struktur lampiran pesanan lama.
    private function findAttachment(Pesanan $pesanan, int $itemIndex, int $fileIndex): ?array
    {
        return data_get($pesanan, "items.$itemIndex.lampiran.$fileIndex")
            ?? ($itemIndex === 0 ? data_get($pesanan, "lampiran.$fileIndex") : null);
    }

    // Mengirim file untuk ditampilkan atau diunduh berdasarkan query download.
    private function servePublicFile(Request $request, ?array $file, string $fileLabel)
    {
        $path = data_get($file, 'path');
        abort_unless($path && Storage::disk('public')->exists($path), 404, 'File '.$fileLabel.' tidak ditemukan.');

        $fileName = data_get($file, 'nama_file', basename($path));
        $headers = ['Content-Type' => data_get($file, 'mime_type', 'application/octet-stream')];

        return $request->boolean('download')
            ? Storage::disk('public')->download($path, $fileName, $headers)
            : response()->file(Storage::disk('public')->path($path), $headers);
    }

    // File hanya dapat dilihat pemesan atau kurir yang terkait.
    private function authorizeOrderAccess(Pesanan $pesanan): void
    {
        $userId = (string) session('user_id');
        $customerId = (string) data_get($pesanan, 'customer.id');
        $courierId = (string) data_get($pesanan, 'courier.id');

        abort_unless($customerId === $userId || $courierId === $userId, 403);
    }
}
