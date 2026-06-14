<?php

namespace App\Support;

final class DashboardPath
{
    // Menentukan halaman utama sesuai role akun yang sedang login.
    public static function forRole(?string $role): string
    {
        return match ($role) {
            'kurir' => '/kurir/dashboard',
            'admin' => '/admin/dashboard',
            default => '/dashboard',
        };
    }
}
