<?php

namespace App\Models;

use MongoDB\Laravel\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    // Model admin memakai koneksi MongoDB dan collection admins bawaan nama model.
    protected $connection = 'mongodb';

    // Field admin yang boleh disimpan melalui Eloquent.
    protected $fillable = [
        'nama',
        'email',
        'password',
        'status_akun',
    ];

    // Password tidak boleh ikut tampil saat model diubah menjadi array atau JSON.
    protected $hidden = [
        'password',
    ];
}
