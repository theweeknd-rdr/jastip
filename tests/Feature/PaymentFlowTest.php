<?php

namespace Tests\Feature;

use App\Models\Pesanan;
use Tests\TestCase;

class PaymentFlowTest extends TestCase
{
    private array $createdOrders = [];

    protected function tearDown(): void
    {
        Pesanan::whereIn('_id', $this->createdOrders)->delete();

        parent::tearDown();
    }

    public function test_customer_can_pay_completed_order_and_download_pdf_receipt(): void
    {
        $order = $this->createOrder('selesai');
        $session = $this->customerSession('customer-payment-id');

        $this->withSession($session)
            ->get('/pesanan/'.$order->getKey())
            ->assertOk()
            ->assertSee('Pembayaran Pesanan')
            ->assertSee('Bayar')
            ->assertDontSee('Download Bukti PDF');

        $this->withSession($session)
            ->post('/pesanan/'.$order->getKey().'/bayar', [
                'jumlah_pembayaran' => 25000,
            ])
            ->assertSessionHas('payment_error');

        $this->withSession($session)
            ->post('/pesanan/'.$order->getKey().'/bayar', [
                'jumlah_pembayaran' => 30000,
            ])
            ->assertSessionHas('success');

        $order->refresh();
        $this->assertSame('lunas', data_get($order, 'pembayaran.status'));
        $this->assertSame(30000, data_get($order, 'pembayaran.jumlah'));
        $this->assertStringStartsWith('PAY-', data_get($order, 'pembayaran.nomor_pembayaran'));

        $this->withSession($session)
            ->get('/pesanan/'.$order->getKey())
            ->assertOk()
            ->assertSee('Bukti Pembayaran')
            ->assertSee('Download Bukti PDF')
            ->assertDontSee('Bayar Sekarang');

        $download = $this->withSession($session)
            ->get('/pesanan/'.$order->getKey().'/pembayaran/bukti');

        $download->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertDownload('bukti-pembayaran-'.$order->order_code.'.pdf');

        $receiptContent = $download->getContent();
        $this->assertStringStartsWith('%PDF-1.4', $receiptContent);
        $this->assertStringContainsString($order->order_code, $receiptContent);
        $this->assertStringContainsString(data_get($order, 'pembayaran.nomor_pembayaran'), $receiptContent);
        $this->assertStringContainsString('Pemesan Pembayaran', $receiptContent);

        $this->withSession($session)
            ->post('/pesanan/'.$order->getKey().'/bayar', [
                'jumlah_pembayaran' => 30000,
            ])
            ->assertSessionHas('payment_error', 'Pesanan ini sudah dibayar.');
    }

    public function test_payment_is_only_available_after_delivery_is_completed(): void
    {
        $order = $this->createOrder('dikirim');
        $session = $this->customerSession('customer-payment-id');

        $this->withSession($session)
            ->get('/pesanan/'.$order->getKey())
            ->assertOk()
            ->assertDontSee('Pembayaran Pesanan');

        $this->withSession($session)
            ->post('/pesanan/'.$order->getKey().'/bayar', [
                'jumlah_pembayaran' => 30000,
            ])
            ->assertSessionHas('payment_error', 'Pembayaran hanya dapat dilakukan setelah pengantaran selesai.');

        $order->refresh();
        $this->assertEmpty($order->pembayaran);
    }

    public function test_other_customer_cannot_pay_or_download_payment_receipt(): void
    {
        $order = $this->createOrder('selesai', [
            'nomor_pembayaran' => 'PAY-TEST-001',
            'jumlah' => 30000,
            'status' => 'lunas',
            'metode' => 'Pembayaran langsung',
            'dibayar_pada' => now()->toIso8601String(),
        ]);
        $otherCustomer = $this->customerSession('other-customer-id');

        $this->withSession($otherCustomer)
            ->post('/pesanan/'.$order->getKey().'/bayar', [
                'jumlah_pembayaran' => 30000,
            ])
            ->assertForbidden();

        $this->withSession($otherCustomer)
            ->get('/pesanan/'.$order->getKey().'/pembayaran/bukti')
            ->assertForbidden();
    }

    private function createOrder(string $status, ?array $payment = null): Pesanan
    {
        $order = Pesanan::create([
            'order_code' => 'TEST-PAY-'.uniqid(),
            'customer' => ['id' => 'customer-payment-id', 'nama' => 'Pemesan Pembayaran'],
            'courier' => ['id' => 'courier-payment-id', 'nama' => 'Kurir Pembayaran'],
            'jasa_slug' => 'titip-makanan-gku',
            'jasa_area' => 'GKU',
            'items' => [['nama_barang' => 'Nasi Goreng', 'jumlah' => 1, 'lampiran' => []]],
            'lampiran' => [],
            'nama_barang' => 'Nasi Goreng',
            'jumlah' => 1,
            'tempat_pesanan' => 'Titip Makanan GKU',
            'alamat_penerima' => 'Gedung A',
            'catatan' => null,
            'harga_barang' => 25000,
            'ongkos_jasa' => 5000,
            'total_bayar' => 30000,
            'status' => $status,
            'status_history' => [],
            'pembayaran' => $payment,
            'tanggal_pesan' => now(),
            'tanggal_selesai' => $status === 'selesai' ? now() : null,
        ]);

        $this->createdOrders[] = $order->getKey();

        return $order;
    }

    private function customerSession(string $customerId): array
    {
        return [
            'user_id' => $customerId,
            'nama' => 'Pemesan Pembayaran',
            'role' => 'pemesan',
        ];
    }
}
