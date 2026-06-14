<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use App\Models\User;
use App\Support\DashboardPath;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Memastikan sesi masih valid dan role pengguna diizinkan membuka route.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Pengunjung tanpa sesi harus login terlebih dahulu.
        if (! session()->has('user_id')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Sesi admin harus merujuk ke akun pada collection admins.
        if (session('role') === 'admin' && ! Admin::find(session('user_id'))) {
            $this->clearInvalidSession($request);

            return redirect('/login')->with('error', 'Sesi admin tidak valid. Silakan login kembali.');
        }

        // Kurir hanya boleh masuk jika akunnya masih ada dan sudah disetujui.
        if (session('role') === 'kurir') {
            $courier = User::find(session('user_id'));

            if (! $courier || in_array($courier->status_akun, ['pending', 'rejected'], true)) {
                $this->clearInvalidSession($request);

                return redirect('/login')->with('error', 'Akun kurir belum disetujui atau sudah ditolak admin.');
            }
        }

        // Pengguna dengan role yang salah dikembalikan ke dashboard miliknya.
        if ($roles !== [] && ! in_array(session('role'), $roles, true)) {
            return redirect(DashboardPath::forRole(session('role')))
                ->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        }

        return $next($request);
    }

    /**
     * Menghapus sesi yang tidak lagi sesuai dengan data akun.
     */
    private function clearInvalidSession(Request $request): void
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
