<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Support\PesananStatus;

class DashboardPemesanController extends Controller
{
    // Menampilkan sepuluh pesanan terbaru milik pemesan yang sedang login.
    public function show()
    {
        $trackingOrders = Pesanan::where('customer.id', session('user_id'))
            ->latest()
            ->limit(10)
            ->get();

        return view('dashboard', [
            'trackingOrders' => $trackingOrders,
            'statusFlow' => PesananStatus::FLOW,
        ]);
    }
}
