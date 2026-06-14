<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use MongoDB\Laravel\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    // Model pengguna memakai koneksi MongoDB dan collection users.
    protected $connection = 'mongodb';

    protected $collection = 'users';

    // Field yang boleh diisi melalui proses pendaftaran dan pembaruan akun.
    protected $fillable = [
        'nama',
        'email',
        'password',
        'no_hp',
        'role',
        'alamat',
        'saldo',
        'foto_ktp',
        'status_akun',
    ];

    protected $hidden = [
        'password',
    ];
}
