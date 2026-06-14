<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Services\PaymentReceiptPdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PembayaranController extends Controller
{
    private const METHOD = 'Pembayaran Tipay';

    /**
     * INPUT/PROSES: Memvalidasi jumlah dan menyimpan pembayaran secara atomik.
     */
    public function store(Request $request, string $id)
    {
        $validated = $request->validateWithBag('payment', [
            'jumlah_pembayaran' => 'required|integer|min:1|max:200000000',
        ]);

        $pesanan = Pesanan::findOrFail($id);
        $this->authorizeCustomer($pesanan);

        $paymentError = $this->validatePaymentState($pesanan, (int) $validated['jumlah_pembayaran']);

        if ($paymentError) {
            return back()->withInput()->with('payment_error', $paymentError);
        }

        $updated = Pesanan::where('_id', $pesanan->getKey())
            ->where('status', 'selesai')
            ->whereNull('pembayaran')
            ->update(['pembayaran' => $this->buildPaymentData($pesanan)]);

        if ($updated === 0) {
            return back()->with('payment_error', 'Pesanan ini sudah dibayar atau statusnya telah berubah.');
        }

        return back()->with('success', 'Pembayaran berhasil. Bukti pembayaran sudah tersedia.');
    }

    /**
     * OUTPUT: Membuat dan mengunduh bukti pembayaran dalam format PDF.
     */
    public function downloadReceipt(string $id, PaymentReceiptPdf $receiptPdf)
    {
        $pesanan = Pesanan::findOrFail($id);
        $this->authorizeCustomer($pesanan);

        abort_if(empty($pesanan->pembayaran), 404, 'Bukti pembayaran belum tersedia.');

        return response($receiptPdf->generate($pesanan), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="bukti-pembayaran-'.$pesanan->order_code.'.pdf"',
        ]);
    }

    // Menghasilkan pesan kesalahan jika pembayaran belum dapat diproses.
    private function validatePaymentState(Pesanan $pesanan, int $totalPayment): ?string
    {
        if ($pesanan->status !== 'selesai') {
            return 'Pembayaran hanya dapat dilakukan setelah pengantaran selesai.';
        }

        if (! empty($pesanan->pembayaran)) {
            return 'Pesanan ini sudah dibayar.';
        }

        $totalBill = (int) $pesanan->total_bayar;

        if ($totalBill <= 0) {
            return 'Total tagihan belum tersedia. Hubungi JasRanger.';
        }

        if ($totalPayment !== $totalBill) {
            return 'Jumlah pembayaran harus sama dengan total tagihan, yaitu Rp '
                .number_format($totalBill, 0, ',', '.').'.';
        }

        return null;
    }

    // Menyusun data pembayaran yang disimpan pada dokumen pesanan.
    private function buildPaymentData(Pesanan $pesanan): array
    {
        return [
            'nomor_pembayaran' => $this->generatePaymentNumber($pesanan),
            'jumlah' => (int) $pesanan->total_bayar,
            'status' => 'lunas',
            'metode' => self::METHOD,
            'dibayar_pada' => now()->toIso8601String(),
        ];
    }

    // Aksi pembayaran hanya dapat dilakukan pemilik pesanan.
    private function authorizeCustomer(Pesanan $pesanan): void
    {
        abort_unless(
            (string) data_get($pesanan, 'customer.id') === (string) session('user_id'),
            403
        );
    }

    // Membuat nomor pembayaran unik berdasarkan waktu dan ID pesanan.
    private function generatePaymentNumber(Pesanan $pesanan): string
    {
        return 'PAY-'.now()->format('YmdHis').'-'.Str::upper(Str::substr((string) $pesanan->getKey(), -6));
    }
}
