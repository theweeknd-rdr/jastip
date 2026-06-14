<?php

namespace Tests\Feature;

use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CourierOrderFlowTest extends TestCase
{
    private ?Pesanan $order = null;

    private ?User $courier = null;

    private ?User $otherCourier = null;

    protected function tearDown(): void
    {
        $this->order?->delete();
        $this->courier?->delete();
        $this->otherCourier?->delete();

        parent::tearDown();
    }

    public function test_courier_order_flow_requires_costs_on_delivery_and_photo_on_completion(): void
    {
        Storage::fake('public');

        $this->courier = User::create([
            'nama' => 'Kurir Test',
            'email' => 'courier-flow-'.uniqid().'@local.test',
            'password' => 'hashed',
            'no_hp' => '080000000001',
            'role' => 'kurir',
            'alamat' => 'Alamat Kurir',
            'status_akun' => 'approved',
        ]);
        $this->otherCourier = User::create([
            'nama' => 'Kurir Lain',
            'email' => 'other-courier-flow-'.uniqid().'@local.test',
            'password' => 'hashed',
            'no_hp' => '080000000002',
            'role' => 'kurir',
            'alamat' => 'Alamat Kurir Lain',
            'status_akun' => 'approved',
        ]);

        $this->order = Pesanan::create([
            'order_code' => 'TEST-'.uniqid(),
            'customer' => ['id' => 'customer-test-id', 'nama' => 'Pemesan Test'],
            'courier' => null,
            'jasa_slug' => 'titip-makanan-gku',
            'jasa_area' => 'GKU',
            'items' => [['nama_barang' => 'Nasi Goreng', 'jumlah' => 1, 'lampiran' => []]],
            'lampiran' => [],
            'nama_barang' => 'Nasi Goreng',
            'jumlah' => 1,
            'tempat_pesanan' => 'Titip Makanan GKU',
            'alamat_penerima' => 'Gedung A',
            'catatan' => null,
            'harga_barang' => 0,
            'ongkos_jasa' => 0,
            'total_bayar' => 0,
            'status' => 'menunggu_courier',
            'status_history' => [],
            'tanggal_pesan' => now(),
            'tanggal_selesai' => null,
        ]);

        $session = [
            'user_id' => (string) $this->courier->getKey(),
            'nama' => $this->courier->nama,
            'role' => 'kurir',
        ];

        $this->withSession($session)
            ->post('/kurir/pesanan/'.$this->order->getKey().'/terima')
            ->assertSessionHas('success');

        $this->order->refresh();
        $this->assertSame('diterima_courier', $this->order->status);
        $this->assertSame((string) $this->courier->getKey(), data_get($this->order, 'courier.id'));
        $this->assertFalse(Pesanan::where('_id', $this->order->getKey())->where('status', 'menunggu_courier')->exists());

        $this->withSession($session)
            ->get('/kurir/dashboard')
            ->assertSee((string) $this->order->getKey());

        $this->withSession([
            'user_id' => (string) $this->otherCourier->getKey(),
            'nama' => $this->otherCourier->nama,
            'role' => 'kurir',
        ])->get('/kurir/dashboard')
            ->assertDontSee((string) $this->order->getKey());

        $this->withSession($session)
            ->post('/kurir/pesanan/'.$this->order->getKey().'/status', [
                'status' => 'dikirim',
                'harga_barang' => 25000,
                'ongkos_jasa' => 5000,
                'bukti_harga_barang' => UploadedFile::fake()->createWithContent(
                    'bukti-harga-terlalu-awal.png',
                    base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=')
                ),
            ])
            ->assertSessionHas('error');

        $this->withSession($session)
            ->post('/kurir/pesanan/'.$this->order->getKey().'/status', [
                'status' => 'sampai_tempat_pesanan',
            ])
            ->assertSessionHas('success');

        $this->order->refresh();
        $this->assertSame('sampai_tempat_pesanan', $this->order->status);

        $this->withSession($session)
            ->get('/kurir/dashboard')
            ->assertOk()
            ->assertSee('name="bukti_harga_barang"', false)
            ->assertSee('data-testid="bukti-harga-barang"', false);

        $this->withSession([
            'user_id' => 'customer-test-id',
            'nama' => 'Pemesan Test',
            'role' => 'pemesan',
        ])->get('/pesanan/'.$this->order->getKey())
            ->assertOk()
            ->assertSeeInOrder(['Diambil', 'Sampai Tempat', 'Diantar', 'Selesai']);

        $this->withSession($session)
            ->post('/kurir/pesanan/'.$this->order->getKey().'/status', ['status' => 'dikirim'])
            ->assertSessionHasErrors(['harga_barang', 'ongkos_jasa', 'bukti_harga_barang']);

        $this->withSession($session)
            ->post('/kurir/pesanan/'.$this->order->getKey().'/status', [
                'status' => 'dikirim',
                'harga_barang' => 25000,
                'ongkos_jasa' => 5000,
                'bukti_harga_barang' => UploadedFile::fake()->createWithContent(
                    'bukti-harga.png',
                    base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=')
                ),
            ])
            ->assertSessionHas('success');

        $this->order->refresh();
        $this->assertSame('dikirim', $this->order->status);
        $this->assertSame(30000, $this->order->total_bayar);
        $this->assertNotEmpty(data_get($this->order, 'bukti_harga_barang.path'));
        Storage::disk('public')->assertExists(data_get($this->order, 'bukti_harga_barang.path'));

        $this->withSession([
            'user_id' => 'customer-test-id',
            'nama' => 'Pemesan Test',
            'role' => 'pemesan',
        ])->get('/pesanan/'.$this->order->getKey().'/bukti-harga-barang')
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');

        $this->withSession([
            'user_id' => (string) $this->otherCourier->getKey(),
            'nama' => $this->otherCourier->nama,
            'role' => 'kurir',
        ])->get('/pesanan/'.$this->order->getKey().'/bukti-harga-barang')
            ->assertForbidden();

        $this->withSession($session)
            ->post('/kurir/pesanan/'.$this->order->getKey().'/status', ['status' => 'selesai'])
            ->assertSessionHasErrors(['bukti_selesai']);

        $this->withSession($session)
            ->post('/kurir/pesanan/'.$this->order->getKey().'/status', [
                'status' => 'selesai',
                'bukti_selesai' => UploadedFile::fake()->createWithContent(
                    'bukti-selesai.png',
                    base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=')
                ),
            ])
            ->assertSessionHas('success');

        $this->order->refresh();
        $this->assertSame('selesai', $this->order->status);
        $this->assertNotEmpty(data_get($this->order, 'bukti_selesai.path'));
        Storage::disk('public')->assertExists(data_get($this->order, 'bukti_selesai.path'));

        $this->withSession($session)
            ->get('/pesanan/'.$this->order->getKey().'/bukti-selesai?download=1')
            ->assertOk()
            ->assertDownload('bukti-selesai.png');

        $customerSession = [
            'user_id' => 'customer-test-id',
            'nama' => 'Pemesan Test',
            'role' => 'pemesan',
        ];

        $this->withSession($customerSession)
            ->get('/pesanan/'.$this->order->getKey().'/bukti-selesai')
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');

        $this->withSession($customerSession)
            ->get('/pesanan/'.$this->order->getKey())
            ->assertOk()
            ->assertSee('/pesanan/'.$this->order->getKey().'/bukti-selesai', false)
            ->assertDontSee('/storage/bukti-pesanan-selesai', false);

        $this->withSession([
            'user_id' => (string) $this->otherCourier->getKey(),
            'nama' => $this->otherCourier->nama,
            'role' => 'kurir',
        ])->get('/pesanan/'.$this->order->getKey().'/bukti-selesai')
            ->assertForbidden();

        $this->withSession([
            'user_id' => 'customer-test-id',
            'nama' => 'Pemesan Test',
            'role' => 'pemesan',
        ])->post('/pesanan/'.$this->order->getKey().'/ulasan', [
            'rating' => 5,
            'komentar' => 'Pelayanan kurir sangat baik.',
        ])->assertSessionHas('success');

        $this->order->refresh();
        $this->assertSame(5, data_get($this->order, 'ulasan.rating'));

        $this->withSession($session)
            ->get('/kurir/dashboard')
            ->assertSee('Pelayanan kurir sangat baik.');
    }
}
