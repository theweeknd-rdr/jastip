<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardPemesanController;
use App\Http\Controllers\FilePesananController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\PesananKurirController;
use App\Http\Controllers\ProfileController;
use App\Support\DashboardPath;
use Illuminate\Support\Facades\Route;

// ENDPOINT ADMIN: Menampilkan data akun kurir dalam format JSON.
Route::get('/users', [AdminController::class, 'couriers'])
    ->middleware('role:admin');

// HALAMAN AWAL: Mengarahkan pengguna yang sudah login ke dashboard sesuai role.
Route::get('/', function () {
    if (session()->has('user_id')) {
        return redirect(DashboardPath::forRole(session('role')));
    }

    return view('welcome');
});

// AUTENTIKASI: Menampilkan form serta memproses pendaftaran dan login.
Route::view('/register', 'register');

Route::view('/login', 'login');

Route::post('/login', [AuthController::class, 'login']);

Route::post('/register', [AuthController::class, 'register']);

// DASHBOARD PEMESAN: Menampilkan pesanan terbaru pada bagian pelacakan.
Route::get('/dashboard', [DashboardPemesanController::class, 'show'])
    ->middleware('role:pemesan');

// FITUR BERSAMA: Dapat digunakan oleh pemesan dan kurir yang sudah login.
Route::middleware('role:pemesan,kurir')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::get('/profile/edit', [ProfileController::class, 'edit']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::get('/pesanan/{id}/lampiran/{itemIndex}/{fileIndex}', [FilePesananController::class, 'showAttachment']);
    Route::get('/pesanan/{id}/bukti-harga-barang', [FilePesananController::class, 'showItemPriceProof']);
    Route::get('/pesanan/{id}/bukti-selesai', [FilePesananController::class, 'showCompletionProof']);
});

Route::post('/logout', [AuthController::class, 'logout']);

// FITUR PEMESAN: Membuat, melihat, membayar, dan memberi ulasan pesanan.
Route::middleware('role:pemesan')->group(function () {
    Route::get('/pesanan/pilih-jasa', [PesananController::class, 'chooseService']);
    Route::get('/pesanan/create', [PesananController::class, 'create']);
    Route::post('/pesanan/store', [PesananController::class, 'store']);
    Route::get('/pesanan/riwayat', [PesananController::class, 'history']);
    Route::get('/pesanan/{id}', [PesananController::class, 'show']);
    Route::post('/pesanan/{id}/bayar', [PembayaranController::class, 'store']);
    Route::get('/pesanan/{id}/pembayaran/bukti', [PembayaranController::class, 'downloadReceipt']);
    Route::post('/pesanan/{id}/ulasan', [PesananController::class, 'storeReview']);
});

// FITUR ADMIN: Memeriksa dan memperbarui status akun kurir.
Route::prefix('admin')->middleware('role:admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/kurir/{id}/ktp', [AdminController::class, 'showCourierKtp']);
    Route::patch('/kurir/{id}/status', [AdminController::class, 'updateCourierStatus']);
});

// FITUR KURIR: Mengambil pesanan dan memperbarui tahapan pengantaran.
Route::prefix('kurir')->middleware('role:kurir')->group(function () {
    Route::get('/dashboard', [PesananKurirController::class, 'dashboard']);
    Route::post('/pesanan/{id}/terima', [PesananKurirController::class, 'accept']);
    Route::post('/pesanan/{id}/status', [PesananKurirController::class, 'updateStatus']);
});
