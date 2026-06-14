<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AccountManagementTest extends TestCase
{
    private array $createdUsers = [];

    private array $createdAdmins = [];

    protected function tearDown(): void
    {
        User::whereIn('_id', $this->createdUsers)->delete();
        Admin::whereIn('_id', $this->createdAdmins)->delete();

        parent::tearDown();
    }

    public function test_courier_registration_requires_admin_approval(): void
    {
        Storage::fake('local');
        $email = 'pending-courier-'.uniqid().'@local.test';
        $password = 'password123';

        $this->post('/register', [
            'nama' => 'Kurir Pending',
            'email' => $email,
            'password' => $password,
            'no_hp' => '081234567890',
            'role' => 'kurir',
            'alamat' => 'Alamat Kurir Pending',
            'foto_ktp' => $this->fakePng('ktp.png'),
        ])->assertRedirect('/login');

        $courier = User::where('email', $email)->firstOrFail();
        $this->createdUsers[] = $courier->getKey();
        $this->assertSame('pending', $courier->status_akun);
        Storage::disk('local')->assertExists(data_get($courier, 'foto_ktp.path'));

        $this->post('/login', ['email' => $email, 'password' => $password])
            ->assertRedirect('/login')
            ->assertSessionHas('error');

        $admin = Admin::create([
            'nama' => 'Admin Test',
            'email' => 'admin-'.uniqid().'@local.test',
            'password' => Hash::make('password123'),
            'status_akun' => 'approved',
        ]);
        $this->createdAdmins[] = $admin->getKey();
        $adminSession = ['user_id' => (string) $admin->getKey(), 'nama' => $admin->nama, 'role' => 'admin'];

        $this->withSession($adminSession)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee($courier->email);

        $this->withSession($adminSession)
            ->get('/admin/kurir/'.$courier->getKey().'/ktp')
            ->assertOk();

        $this->withSession($adminSession)
            ->patch('/admin/kurir/'.$courier->getKey().'/status', ['status_akun' => 'approved'])
            ->assertSessionHas('success');

        $courier->refresh();
        $this->assertSame('approved', $courier->status_akun);

        $this->post('/login', ['email' => $email, 'password' => $password])
            ->assertRedirect('/kurir/dashboard');
    }

    public function test_admin_login_uses_separate_admin_collection_and_dashboard_only_shows_couriers(): void
    {
        $password = 'password123';
        $admin = Admin::create([
            'nama' => 'Admin Terpisah',
            'email' => 'separate-admin-'.uniqid().'@local.test',
            'password' => Hash::make($password),
            'status_akun' => 'approved',
        ]);
        $this->createdAdmins[] = $admin->getKey();
        $this->assertSame('mongodb', $admin->getConnectionName());
        $this->assertSame('admins', $admin->getTable());

        $customer = User::create([
            'nama' => 'Pemesan Tersembunyi',
            'email' => 'hidden-customer-'.uniqid().'@local.test',
            'password' => Hash::make($password),
            'no_hp' => '081111111111',
            'role' => 'pemesan',
            'status_akun' => 'approved',
        ]);
        $this->createdUsers[] = $customer->getKey();

        $courier = User::create([
            'nama' => 'Kurir Ditampilkan',
            'email' => 'shown-courier-'.uniqid().'@local.test',
            'password' => Hash::make($password),
            'no_hp' => '082222222222',
            'role' => 'kurir',
            'alamat' => 'Alamat Kurir',
            'status_akun' => 'approved',
        ]);
        $this->createdUsers[] = $courier->getKey();

        $this->post('/login', [
            'email' => $admin->email,
            'password' => $password,
        ])->assertRedirect('/admin/dashboard')
            ->assertSessionHas('role', 'admin')
            ->assertSessionHas('auth_type', 'admin');

        $this->get('/admin/dashboard')
            ->assertOk()
            ->assertSee($courier->email)
            ->assertDontSee($customer->email)
            ->assertSee('Semua Kurir')
            ->assertSee('Role')
            ->assertSee('Kurir')
            ->assertDontSee('Semua Akun');
    }

    public function test_legacy_admin_in_users_collection_cannot_login_as_admin(): void
    {
        $legacyAdmin = User::create([
            'nama' => 'Admin Lama',
            'email' => 'legacy-admin-'.uniqid().'@local.test',
            'password' => Hash::make('password123'),
            'no_hp' => '-',
            'role' => 'admin',
            'status_akun' => 'approved',
        ]);
        $this->createdUsers[] = $legacyAdmin->getKey();

        $this->post('/login', [
            'email' => $legacyAdmin->email,
            'password' => 'password123',
        ])->assertRedirect('/login')
            ->assertSessionHas('error', 'Email tidak ditemukan')
            ->assertSessionMissing('role');
    }

    public function test_admin_delete_command_removes_admin_from_admin_collection(): void
    {
        $admin = Admin::create([
            'nama' => 'Admin Akan Dihapus',
            'email' => 'delete-admin-'.uniqid().'@local.test',
            'password' => Hash::make('password123'),
            'status_akun' => 'approved',
        ]);

        $this->artisan('admin:delete', ['email' => $admin->email])
            ->expectsConfirmation("Hapus akun admin {$admin->email} secara permanen?", 'yes')
            ->expectsOutput('Akun admin berhasil dihapus.')
            ->assertSuccessful();

        $this->assertFalse(Admin::where('email', $admin->email)->exists());
    }

    public function test_courier_registration_requires_address_and_ktp(): void
    {
        $this->post('/register', [
            'nama' => 'Kurir Tidak Lengkap',
            'email' => 'incomplete-courier-'.uniqid().'@local.test',
            'password' => 'password123',
            'no_hp' => '081234567890',
            'role' => 'kurir',
        ])->assertSessionHasErrors(['alamat', 'foto_ktp']);
    }

    public function test_user_can_update_personal_information(): void
    {
        $user = User::create([
            'nama' => 'Nama Lama',
            'email' => 'profile-old-'.uniqid().'@local.test',
            'password' => Hash::make('password123'),
            'no_hp' => '080000000000',
            'role' => 'pemesan',
            'alamat' => null,
            'status_akun' => 'approved',
        ]);
        $this->createdUsers[] = $user->getKey();

        $this->withSession([
            'user_id' => (string) $user->getKey(),
            'nama' => $user->nama,
            'role' => 'pemesan',
        ])->put('/profile', [
            'nama' => 'Nama Baru',
            'email' => 'profile-new-'.uniqid().'@local.test',
            'no_hp' => '081111111111',
            'alamat' => 'Alamat Baru',
        ])->assertRedirect('/profile')
            ->assertSessionHas('success');

        $user->refresh();
        $this->assertSame('Nama Baru', $user->nama);
        $this->assertSame('081111111111', $user->no_hp);
        $this->assertSame('Alamat Baru', $user->alamat);
    }

    public function test_user_cannot_change_account_role_from_profile(): void
    {
        $user = User::create([
            'nama' => 'Pemesan Tetap',
            'email' => 'fixed-role-'.uniqid().'@local.test',
            'password' => Hash::make('password123'),
            'no_hp' => '080000000000',
            'role' => 'pemesan',
            'alamat' => 'Alamat Lama',
            'status_akun' => 'approved',
        ]);
        $this->createdUsers[] = $user->getKey();

        $session = [
            'user_id' => (string) $user->getKey(),
            'nama' => $user->nama,
            'role' => 'pemesan',
        ];

        $this->withSession($session)
            ->get('/profile/edit')
            ->assertOk()
            ->assertSee('Jenis Akun')
            ->assertSee('Pemesan')
            ->assertSee('lock');

        $this->withSession($session)->put('/profile', [
            'nama' => $user->nama,
            'email' => $user->email,
            'no_hp' => $user->no_hp,
            'alamat' => $user->alamat,
            'role' => 'kurir',
        ])->assertSessionHasErrors(['role']);

        $user->refresh();
        $this->assertSame('pemesan', $user->role);
    }

    private function fakePng(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $name,
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=')
        );
    }
}
