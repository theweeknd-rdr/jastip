<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Pesanan extends Model
{
    // Seluruh data pesanan disimpan pada collection pesanan di MongoDB.
    protected $connection = 'mongodb';

    protected $collection = 'pesanan';

    // Field yang boleh diisi saat membuat atau memperbarui pesanan.
    protected $fillable = [
        'order_code',
        'customer',
        'courier',
        'jasa_slug',
        'jasa_area',
        'items',
        'lampiran',
        'nama_barang',
        'jumlah',
        'tempat_pesanan',
        'alamat_penerima',
        'catatan',
        'harga_barang',
        'ongkos_jasa',
        'total_bayar',
        'status',
        'status_history',
        'bukti_harga_barang',
        'bukti_selesai',
        'pembayaran',
        'ulasan',
        'tanggal_pesan',
        'tanggal_selesai',
    ];
}
