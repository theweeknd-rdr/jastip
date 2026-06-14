<?php

use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// ADMIN CREATE: Membuat akun admin baru dengan password yang di-hash.
Artisan::command('admin:create', function () {
    $email = strtolower(trim((string) $this->ask('Email admin')));

    if (Admin::where('email', $email)->exists() || User::where('email', $email)->exists()) {
        $this->error('Email sudah digunakan.');

        return 1;
    }

    $name = (string) $this->ask('Nama admin');
    $password = (string) $this->secret('Password admin (minimal 8 karakter)');

    if (strlen($password) < 8) {
        $this->error('Password minimal 8 karakter.');

        return 1;
    }

    Admin::create([
        'nama' => trim($name),
        'email' => $email,
        'password' => Hash::make($password),
        'status_akun' => 'approved',
    ]);

    $this->info('Akun admin berhasil dibuat.');

    return 0;
})->purpose('Membuat akun admin pertama secara aman');

// ADMIN RESET PASSWORD: Mengganti password admin tanpa menampilkan input password.
Artisan::command('admin:reset-password {email}', function (string $email) {
    $admin = Admin::where('email', strtolower(trim($email)))->first();

    if (! $admin) {
        $this->error('Akun admin dengan email tersebut tidak ditemukan.');

        return 1;
    }

    $password = (string) $this->secret('Password admin baru (minimal 8 karakter)');

    if (strlen($password) < 8) {
        $this->error('Password minimal 8 karakter.');

        return 1;
    }

    $admin->password = Hash::make($password);
    $admin->save();
    $this->info('Password admin berhasil diperbarui.');

    return 0;
})->purpose('Mengganti password akun admin');

// ADMIN DELETE: Menghapus akun admin setelah mendapat konfirmasi.
Artisan::command('admin:delete {email}', function (string $email) {
    $email = strtolower(trim($email));
    $admin = Admin::where('email', $email)->first();

    if (! $admin) {
        $this->error('Akun admin dengan email tersebut tidak ditemukan.');

        return 1;
    }

    if (! $this->confirm("Hapus akun admin {$email} secara permanen?")) {
        $this->warn('Penghapusan dibatalkan.');

        return 1;
    }

    $admin->delete();
    $this->info('Akun admin berhasil dihapus.');

    return 0;
})->purpose('Menghapus akun admin dengan konfirmasi');

// ADMIN MIGRATION: Memindahkan akun admin lama dari users ke collection admins.
Artisan::command('admin:migrate-users', function () {
    $legacyAdmins = User::where('role', 'admin')->get();

    if ($legacyAdmins->isEmpty()) {
        $this->info('Tidak ada akun admin lama di collection users.');

        return 0;
    }

    if (! $this->confirm("Pindahkan {$legacyAdmins->count()} akun admin lama ke collection admin?")) {
        $this->warn('Migrasi dibatalkan.');

        return 1;
    }

    $migrated = 0;

    foreach ($legacyAdmins as $legacyAdmin) {
        if (Admin::where('email', $legacyAdmin->email)->exists()) {
            $this->warn("Email {$legacyAdmin->email} sudah ada di collection admin dan tidak dipindahkan.");

            continue;
        }

        Admin::create([
            'nama' => $legacyAdmin->nama,
            'email' => $legacyAdmin->email,
            'password' => $legacyAdmin->password,
            'status_akun' => $legacyAdmin->status_akun ?? 'approved',
        ]);

        $legacyAdmin->delete();
        $migrated++;
    }

    $this->info("{$migrated} akun admin berhasil dipindahkan.");

    return 0;
})->purpose('Memindahkan akun admin lama dari collection users ke admin');
