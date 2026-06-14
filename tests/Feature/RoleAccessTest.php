<?php

namespace Tests\Feature;

use App\Models\Pesanan;
use App\Models\User;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    public function test_guest_is_redirected_from_customer_and_courier_pages(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/kurir/dashboard')->assertRedirect('/login');
    }

    public function test_customer_cannot_open_courier_dashboard(): void
    {
        $this->withSession([
            'user_id' => 'customer-test-id',
            'nama' => 'Pemesan Test',
            'role' => 'pemesan',
        ])->get('/kurir/dashboard')->assertRedirect('/dashboard');
    }

    public function test_customer_cannot_open_admin_dashboard(): void
    {
        $this->withSession([
            'user_id' => 'customer-test-id',
            'nama' => 'Pemesan Test',
            'role' => 'pemesan',
        ])->get('/admin/dashboard')->assertRedirect('/dashboard');
    }

    public function test_courier_cannot_open_customer_dashboard(): void
    {
        $courier = $this->createApprovedCourier();

        try {
            $this->withSession([
                'user_id' => (string) $courier->getKey(),
                'nama' => $courier->nama,
                'role' => 'kurir',
            ])->get('/dashboard')->assertRedirect('/kurir/dashboard');
        } finally {
            $courier->delete();
        }
    }

    public function test_courier_can_open_courier_dashboard(): void
    {
        $courier = $this->createApprovedCourier();

        try {
            $this->withSession([
                'user_id' => (string) $courier->getKey(),
                'nama' => $courier->nama,
                'role' => 'kurir',
            ])->get('/kurir/dashboard')
                ->assertOk()
                ->assertSee('Dashboard JasRanger')
                ->assertSee('Pesanan Tersedia');
        } finally {
            $courier->delete();
        }
    }

    public function test_customer_can_open_photocopy_form_with_file_field_per_item(): void
    {
        $this->withSession([
            'user_id' => 'customer-test-id',
            'nama' => 'Pemesan Test',
            'role' => 'pemesan',
        ])->get('/pesanan/create?jasa=titip-fotocopy-telkom-university')
            ->assertOk()
            ->assertSee('File untuk Barang 1')
            ->assertSee('items[0][lampiran][]', false);
    }

    public function test_customer_dashboard_tracks_multiple_recent_orders_and_links_to_order_details(): void
    {
        $order = Pesanan::create([
            'order_code' => 'TEST-DASHBOARD-'.uniqid(),
            'customer' => ['id' => 'dashboard-customer-id', 'nama' => 'Pemesan Dashboard'],
            'courier' => ['id' => 'dashboard-courier-id', 'nama' => 'Kurir Dashboard'],
            'items' => [['nama_barang' => 'Barang Dashboard', 'jumlah' => 1, 'lampiran' => []]],
            'nama_barang' => 'Barang Dashboard',
            'jumlah' => 1,
            'tempat_pesanan' => 'Titip Dashboard',
            'alamat_penerima' => 'Alamat Dashboard',
            'harga_barang' => 10000,
            'ongkos_jasa' => 5000,
            'total_bayar' => 15000,
            'status' => 'dikirim',
            'status_history' => [],
            'tanggal_pesan' => now(),
        ]);
        $secondOrder = Pesanan::create([
            'order_code' => 'TEST-DASHBOARD-SECOND-'.uniqid(),
            'customer' => ['id' => 'dashboard-customer-id', 'nama' => 'Pemesan Dashboard'],
            'courier' => ['id' => 'dashboard-courier-second-id', 'nama' => 'Kurir Dashboard Kedua'],
            'items' => [['nama_barang' => 'Barang Dashboard Kedua', 'jumlah' => 1, 'lampiran' => []]],
            'nama_barang' => 'Barang Dashboard Kedua',
            'jumlah' => 1,
            'tempat_pesanan' => 'Titip Dashboard Kedua',
            'alamat_penerima' => 'Alamat Dashboard Kedua',
            'harga_barang' => 20000,
            'ongkos_jasa' => 5000,
            'total_bayar' => 25000,
            'status' => 'selesai',
            'status_history' => [],
            'tanggal_pesan' => now(),
        ]);

        try {
            $this->withSession([
                'user_id' => 'dashboard-customer-id',
                'nama' => 'Pemesan Dashboard',
                'role' => 'pemesan',
            ])->get('/dashboard')
                ->assertOk()
                ->assertSee('Lacak Pesanan Anda')
                ->assertSee($order->order_code)
                ->assertSee($secondOrder->order_code)
                ->assertSee('Dalam Pengantaran')
                ->assertSee('Pesanan Selesai')
                ->assertSee('Lihat Detail Pesanan')
                ->assertSee('/pesanan/'.$order->getKey(), false)
                ->assertSee('/pesanan/'.$secondOrder->getKey(), false)
                ->assertSee('data-testid="shipment-carousel"', false)
                ->assertSee('data-testid="shipment-slide"', false)
                ->assertSee('data-testid="shipment-next"', false)
                ->assertDontSee('Lihat Riwayat Pesanan');
        } finally {
            $order->delete();
            $secondOrder->delete();
        }
    }

    public function test_profile_uses_account_data_from_database(): void
    {
        $user = User::create([
            'nama' => 'Profile Test',
            'email' => 'profile-test-'.uniqid().'@local.test',
            'password' => 'hashed-password',
            'no_hp' => '081234567890',
            'role' => 'pemesan',
            'alamat' => 'Alamat Profile Test',
        ]);

        try {
            $this->withSession([
                'user_id' => (string) $user->getKey(),
                'nama' => $user->nama,
                'role' => $user->role,
            ])->get('/profile')
                ->assertOk()
                ->assertSee('Informasi Pribadi')
                ->assertSee($user->email)
                ->assertSee($user->no_hp)
                ->assertSee($user->alamat);
        } finally {
            $user->delete();
        }
    }

    private function createApprovedCourier(): User
    {
        return User::create([
            'nama' => 'Kurir Test',
            'email' => 'kurir-test-'.uniqid().'@local.test',
            'password' => 'hashed-password',
            'no_hp' => '081234567890',
            'role' => 'kurir',
            'alamat' => 'Alamat Kurir',
            'status_akun' => 'approved',
        ]);
    }
}
