<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\User;
use App\Support\DashboardPath;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    /**
     * INPUT/PROSES/OUTPUT: Memvalidasi form, membuat akun, lalu kembali ke halaman login.
     */
    public function register(Request $request)
    {
        $validated = $this->validateRegistration($request);
        $email = $this->normalizeEmail($validated['email']);

        if ($this->emailIsRegistered($email)) {
            return back()->withInput()->withErrors([
                'email' => 'Email sudah terdaftar.',
            ]);
        }

        User::create([
            'nama' => trim($validated['nama']),
            'email' => $email,
            'password' => Hash::make($validated['password']),
            'no_hp' => trim($validated['no_hp']),
            'role' => $validated['role'],
            'alamat' => $validated['alamat'] ?? null,
            'foto_ktp' => $this->storeCourierIdentityCard($request, $validated['role']),
            'status_akun' => $validated['role'] === 'kurir' ? 'pending' : 'approved',
        ]);

        return redirect('/login')
            ->with('success', $this->registrationSuccessMessage($validated['role']));
    }

    /**
     * INPUT/PROSES/OUTPUT: Memeriksa kredensial dan mengarahkan akun sesuai role.
     */
    public function login(Request $request)
    {
        $validated = $this->validateLogin($request);
        $email = $this->normalizeEmail($validated['email']);
        $admin = Admin::where('email', $email)->first();

        if ($admin) {
            return $this->loginAdmin($admin, $validated['password']);
        }

        $user = User::where('email', $email)->first();
        $loginError = $this->userLoginError($user, $validated['password']);

        if ($loginError) {
            return redirect('/login')->with('error', $loginError);
        }

        $this->startSession($user, $user->role, 'user');

        return redirect(DashboardPath::forRole($user->role));
    }

    /**
     * Mengakhiri sesi pengguna dan membuat ulang token CSRF.
     */
    public function logout(Request $request)
    {
        Session::flush();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Anda telah logout');
    }

    // ATURAN INPUT: Menentukan data yang wajib dikirim saat pendaftaran.
    private function validateRegistration(Request $request): array
    {
        return $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'password' => 'required|string|min:6',
            'no_hp' => 'required|string|max:20',
            'role' => 'required|in:pemesan,kurir',
            'alamat' => 'required_if:role,kurir|nullable|string|max:500',
            'foto_ktp' => 'required_if:role,kurir|nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);
    }

    // ATURAN INPUT: Login hanya membutuhkan email dan password.
    private function validateLogin(Request $request): array
    {
        return $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);
    }

    // Menyamakan format email agar pencarian akun konsisten.
    private function normalizeEmail(string $email): string
    {
        return strtolower(trim($email));
    }

    // Memastikan satu email tidak digunakan pada collection users maupun admins.
    private function emailIsRegistered(string $email): bool
    {
        return User::where('email', $email)->exists() || Admin::where('email', $email)->exists();
    }

    // Dokumen KTP hanya disimpan jika pendaftar memilih role kurir.
    private function storeCourierIdentityCard(Request $request, string $role): ?array
    {
        if ($role !== 'kurir') {
            return null;
        }

        $identityCard = $request->file('foto_ktp');
        $path = $identityCard->store('dokumen-ktp-kurir', 'local');

        return [
            'nama_file' => $identityCard->getClientOriginalName(),
            'path' => $path,
            'mime_type' => $identityCard->getClientMimeType(),
            'ukuran' => $identityCard->getSize(),
        ];
    }

    // Menentukan pesan sukses sesuai jenis akun yang baru dibuat.
    private function registrationSuccessMessage(string $role): string
    {
        return $role === 'kurir'
            ? 'Pendaftaran kurir berhasil. Tunggu persetujuan admin sebelum login.'
            : 'Register berhasil!';
    }

    /**
     * Admin dan pengguna memakai collection serta tujuan login yang terpisah.
     */
    private function loginAdmin(Admin $admin, string $password)
    {
        if (! Hash::check($password, $admin->password)) {
            return redirect('/login')->with('error', 'Password salah');
        }

        $this->startSession($admin, 'admin', 'admin');

        return redirect('/admin/dashboard');
    }

    private function userLoginError(?User $user, string $password): ?string
    {
        if (! $user || ! in_array($user->role, ['pemesan', 'kurir'], true)) {
            return 'Email tidak ditemukan';
        }

        if (! Hash::check($password, $user->password)) {
            return 'Password salah';
        }

        if ($user->role !== 'kurir') {
            return null;
        }

        return match ($user->status_akun) {
            'pending' => 'Akun kurir masih menunggu persetujuan admin.',
            'rejected' => 'Pendaftaran akun kurir ditolak. Hubungi admin untuk informasi lebih lanjut.',
            default => null,
        };
    }

    // Menyimpan identitas akun minimum yang dibutuhkan selama sesi login.
    private function startSession(Admin|User $account, string $role, string $authType): void
    {
        Session::regenerate();
        Session::put('user_id', (string) $account->getKey());
        Session::put('nama', $account->nama);
        Session::put('role', $role);
        Session::put('auth_type', $authType);
    }
}
