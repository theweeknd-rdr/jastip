<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // Mengirim data kurir dalam format JSON untuk kebutuhan admin.
    public function couriers()
    {
        return User::where('role', 'kurir')
            ->get(['nama', 'email', 'no_hp', 'role', 'alamat', 'status_akun']);
    }

    /**
     * OUTPUT: Menampilkan seluruh kurir dan daftar kurir yang menunggu persetujuan.
     */
    public function dashboard()
    {
        $couriers = User::where('role', 'kurir')
            ->orderBy('created_at', 'desc')
            ->get();

        $pendingCouriers = $couriers->filter(
            fn (User $courier) => $courier->status_akun === 'pending'
        );

        return view('admin.dashboard', compact('couriers', 'pendingCouriers'));
    }

    /**
     * INPUT/PROSES: Memvalidasi pilihan admin lalu memperbarui status akun kurir.
     */
    public function updateCourierStatus(Request $request, string $id)
    {
        $validated = $request->validate([
            'status_akun' => 'required|in:approved,rejected',
        ]);

        $courier = User::where('_id', $id)->where('role', 'kurir')->firstOrFail();
        $courier->status_akun = $validated['status_akun'];
        $courier->save();

        $message = $validated['status_akun'] === 'approved'
            ? 'Akun kurir berhasil disetujui.'
            : 'Akun kurir berhasil ditolak.';

        return back()->with('success', $message);
    }

    /**
     * OUTPUT: Menampilkan foto KTP privat milik kurir kepada admin.
     */
    public function showCourierKtp(string $id)
    {
        $courier = User::where('_id', $id)->where('role', 'kurir')->firstOrFail();
        $path = data_get($courier, 'foto_ktp.path');

        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return response()->file(Storage::disk('local')->path($path), [
            'Content-Type' => data_get($courier, 'foto_ktp.mime_type', 'image/jpeg'),
        ]);
    }
}
