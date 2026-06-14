<?php

namespace App\Services;

use App\Models\Pesanan;
use Illuminate\Support\Carbon;

class PaymentReceiptPdf
{
    // PALET WARNA: Digunakan secara konsisten pada elemen bukti pembayaran.
    private const DARK = [0.13, 0.13, 0.13];

    private const GRAY = [0.40, 0.40, 0.40];

    private const BORDER = [0.86, 0.86, 0.86];

    private const PRIMARY = [0.06, 0.46, 0.43];

    private const SUCCESS = [0.18, 0.49, 0.20];

    private const SUCCESS_BACKGROUND = [0.91, 0.96, 0.91];

    /**
     * Alur utama: ambil data pesanan, susun tampilan, lalu buat PDF.
     */
    public function generate(Pesanan $pesanan): string
    {
        $receipt = $this->prepareData($pesanan);
        $content = $this->createContent($receipt);

        return $this->createPdf($content);
    }

    /**
     * Mengubah data pesanan menjadi data sederhana yang siap ditampilkan.
     */
    private function prepareData(Pesanan $pesanan): array
    {
        return [
            'status' => strtoupper((string) data_get($pesanan, 'pembayaran.status', '-')),
            'order_code' => (string) ($pesanan->order_code ?: '-'),
            'payment_number' => (string) data_get($pesanan, 'pembayaran.nomor_pembayaran', '-'),
            'customer_name' => (string) data_get($pesanan, 'customer.nama', '-'),
            'service_name' => (string) ($pesanan->tempat_pesanan ?: '-'),
            'payment_date' => $this->formatDate(data_get($pesanan, 'pembayaran.dibayar_pada')),
            'item_price' => $this->formatRupiah((int) $pesanan->harga_barang),
            'service_fee' => $this->formatRupiah((int) $pesanan->ongkos_jasa),
            'total_paid' => $this->formatRupiah((int) data_get(
                $pesanan,
                'pembayaran.jumlah',
                $pesanan->total_bayar
            )),
        ];
    }

    /**
     * Menyusun elemen invoice sederhana berdasarkan data pembayaran.
     */
    private function createContent(array $receipt): string
    {
        $content = [
            $this->text('JASTIPIN', 68, 775, 18, true, self::PRIMARY),
            $this->text('BUKTI PEMBAYARAN', 340, 775, 17, true),
            $this->line(68, 745, 527, 745),
            $this->text('Status Pembayaran', 68, 705, 10, false, self::GRAY),
            $this->rectangle(450, 694, 77, 25, self::SUCCESS_BACKGROUND),
            $this->text($receipt['status'], 470, 703, 10, true, self::SUCCESS),
        ];

        $details = [
            ['Kode Pesanan', $receipt['order_code']],
            ['Nomor Pembayaran', $receipt['payment_number']],
            ['Nama Pemesan', $receipt['customer_name']],
            ['Jasa', $receipt['service_name']],
            ['Tanggal Pembayaran', $receipt['payment_date']],
        ];

        $y = 655;
        foreach ($details as [$label, $value]) {
            $content[] = $this->text($label, 68, $y, 10, false, self::GRAY);
            $content[] = $this->text($this->truncate($value), 300, $y, 10, true);
            $y -= 35;
        }

        $content[] = $this->line(68, 465, 527, 465);
        $content[] = $this->text('Rincian Pembayaran', 68, 435, 12, true);
        $content[] = $this->text('Harga Barang', 68, 400);
        $content[] = $this->text($receipt['item_price'], 450, 400, 10, true);
        $content[] = $this->text('Ongkos Jasa', 68, 365);
        $content[] = $this->text($receipt['service_fee'], 450, 365, 10, true);
        $content[] = $this->line(68, 340, 527, 340);
        $content[] = $this->text('Total Dibayar', 68, 305, 16, true);
        $content[] = $this->text($receipt['total_paid'], 420, 305, 16, true, self::PRIMARY);
        $content[] = $this->line(68, 225, 527, 225);
        $content[] = $this->text('Terima kasih telah menggunakan Jastipin.', 190, 195, 9, false, self::GRAY);
        $content[] = $this->text('Dokumen ini dibuat otomatis oleh sistem.', 190, 178, 9, false, self::GRAY);

        return implode("\n", $content);
    }

    // Mengubah tanggal MongoDB menjadi format waktu Indonesia.
    private function formatDate(mixed $date): string
    {
        if (empty($date)) {
            return '-';
        }

        return Carbon::parse($date)
            ->timezone('Asia/Jakarta')
            ->locale('id')
            ->translatedFormat('d F Y, H:i').' WIB';
    }

    // Mengubah angka menjadi tampilan mata uang Rupiah.
    private function formatRupiah(int $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }

    // Membatasi teks agar tidak keluar dari area PDF.
    private function truncate(string $text, int $maximumLength = 38): string
    {
        return mb_strlen($text) <= $maximumLength
            ? $text
            : mb_substr($text, 0, $maximumLength - 3).'...';
    }

    // Membuat perintah PDF untuk menggambar teks.
    private function text(
        string $text,
        float $x,
        float $y,
        float $size = 10,
        bool $bold = false,
        array $color = self::DARK
    ): string {
        $font = $bold ? 'F2' : 'F1';

        return sprintf(
            'q %s rg BT /%s %s Tf %s %s Td (%s) Tj ET Q',
            implode(' ', $color),
            $font,
            $size,
            $x,
            $y,
            $this->escapeText($text)
        );
    }

    // Membuat perintah PDF untuk menggambar garis pemisah.
    private function line(float $startX, float $startY, float $endX, float $endY): string
    {
        return sprintf(
            'q %s RG 0.7 w %s %s m %s %s l S Q',
            implode(' ', self::BORDER),
            $startX,
            $startY,
            $endX,
            $endY
        );
    }

    // Membuat perintah PDF untuk menggambar kotak berwarna.
    private function rectangle(float $x, float $y, float $width, float $height, array $color): string
    {
        return sprintf(
            'q %s rg %s %s %s %s re f Q',
            implode(' ', $color),
            $x,
            $y,
            $width,
            $height
        );
    }

    // Mengamankan karakter khusus sebelum ditulis ke sintaks PDF.
    private function escapeText(string $text): string
    {
        $asciiText = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) ?: $text;

        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $asciiText);
    }

    /**
     * Membungkus konten menjadi dokumen PDF A4 yang dapat diunduh.
     */
    private function createPdf(string $content): string
    {
        $objects = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            3 => '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] '.
                '/Resources << /Font << /F1 4 0 R /F2 5 0 R >> >> /Contents 6 0 R >>',
            4 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
            5 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>',
            6 => '<< /Length '.strlen($content)." >>\nstream\n{$content}\nendstream",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $number => $object) {
            $offsets[$number] = strlen($pdf);
            $pdf .= "{$number} 0 obj\n{$object}\nendobj\n";
        }

        $xrefPosition = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";

        foreach (array_keys($objects) as $number) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$number]);
        }

        $pdf .= 'trailer << /Size '.(count($objects) + 1)." /Root 1 0 R >>\n";
        $pdf .= "startxref\n{$xrefPosition}\n%%EOF";

        return $pdf;
    }
}
