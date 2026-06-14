<?php

namespace Tests\Feature;

use App\Models\Pesanan;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OrderCreationTest extends TestCase
{
    private ?Pesanan $createdOrder = null;

    protected function tearDown(): void
    {
        $this->createdOrder?->delete();

        parent::tearDown();
    }

    public function test_customer_can_create_photocopy_order_with_different_files_for_each_item(): void
    {
        Storage::fake('public');

        $customerSession = [
            'user_id' => 'customer-order-creation-id',
            'nama' => 'Pemesan Fotokopi',
            'role' => 'pemesan',
        ];

        $this->withSession($customerSession)
            ->post('/pesanan/store', [
                'jasa_slug' => 'titip-fotocopy-telkom-university',
                'items' => [
                    [
                        'nama_barang' => 'Modul Basis Data',
                        'jumlah' => 2,
                        'lampiran' => [UploadedFile::fake()->create('modul-basis-data.pdf', 100, 'application/pdf')],
                    ],
                    [
                        'nama_barang' => 'Laporan Sistem Informasi',
                        'jumlah' => 1,
                        'lampiran' => [UploadedFile::fake()->create('laporan-si.pdf', 120, 'application/pdf')],
                    ],
                ],
                'alamat_penerima' => 'Gedung Fakultas',
                'catatan' => 'Cetak hitam putih.',
            ])
            ->assertRedirect('/dashboard')
            ->assertSessionHas('success');

        $this->createdOrder = Pesanan::where('customer.id', $customerSession['user_id'])
            ->latest()
            ->firstOrFail();

        $this->assertCount(2, $this->createdOrder->items);
        $this->assertCount(2, $this->createdOrder->lampiran);
        $this->assertSame(3, $this->createdOrder->jumlah);
        $this->assertSame('modul-basis-data.pdf', data_get($this->createdOrder, 'items.0.lampiran.0.nama_file'));
        $this->assertSame('laporan-si.pdf', data_get($this->createdOrder, 'items.1.lampiran.0.nama_file'));

        Storage::disk('public')->assertExists(data_get($this->createdOrder, 'items.0.lampiran.0.path'));
        Storage::disk('public')->assertExists(data_get($this->createdOrder, 'items.1.lampiran.0.path'));

        $attachmentUrl = '/pesanan/'.$this->createdOrder->getKey().'/lampiran/0/0';

        $this->withSession($customerSession)
            ->get('/pesanan/'.$this->createdOrder->getKey())
            ->assertOk()
            ->assertSee($attachmentUrl, false)
            ->assertDontSee('/storage/lampiran-fotocopy', false);

        $this->withSession($customerSession)
            ->get($attachmentUrl)
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->withSession([
            'user_id' => 'customer-other-id',
            'nama' => 'Pemesan Lain',
            'role' => 'pemesan',
        ])->get($attachmentUrl)
            ->assertForbidden();
    }
}
