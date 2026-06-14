<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Pesanan;
use App\Models\User;
use App\Support\DashboardPath;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ProfileController extends Controller
{
    /**
     * OUTPUT: Menampilkan profil beserta statistik yang sesuai dengan role.
     */
    public function show()
    {
        $user = User::findOrFail(session('user_id'));
        $stats = $this->buildProfileStats($user);

        return view('profile', [
            'user' => $user,
            'stats' => $stats,
            'isCourier' => $user->role === 'kurir',
            'dashboardUrl' => DashboardPath::forRole($user->role),
            'roleLabel' => $this->roleLabel($user),
            'initial' => strtoupper(substr($user->nama ?? 'U', 0, 1)),
        ]);
    }

    /**
     * OUTPUT: Menampilkan form edit menggunakan data akun terbaru.
     */
    public function edit()
    {
        $user = User::findOrFail(session('user_id'));

        return view('profile_edit', [
            'user' => $user,
            'roleLabel' => $this->roleLabel($user),
        ]);
    }

    /**
     * INPUT/PROSES/OUTPUT: Memvalidasi, menyimpan, dan menyinkronkan perubahan profil.
     */
    public function update(Request $request)
    {
        $user = User::findOrFail(session('user_id'));
        $validated = $this->validateProfileUpdate($request, $user);
        $email = strtolower(trim($validated['email']));

        if ($this->emailIsUsedByAnotherAccount($email, $user)) {
            return back()->withInput()->withErrors(['email' => 'Email sudah digunakan akun lain.']);
        }

        $this->updatePersonalInformation($user, $validated, $email);
        $this->synchronizeOrderAccountName($user);
        Session::put('nama', $user->nama);

        return redirect('/profile')->with('success', 'Informasi pribadi berhasil diperbarui.');
    }

    // Memilih jenis statistik berdasarkan role pengguna.
    private function buildProfileStats(User $user): array
    {
        return $user->role === 'kurir'
            ? $this->buildCourierStats($user)
            : $this->buildCustomerStats($user);
    }

    // Menghitung aktivitas dan pemasukan milik kurir.
    private function buildCourierStats(User $courier): array
    {
        $courierId = (string) $courier->getKey();

        return [
            'label_1' => 'Pesanan Aktif',
            'value_1' => Pesanan::where('courier.id', $courierId)
                ->where('status', '!=', 'selesai')
                ->count(),
            'label_2' => 'Pesanan Selesai',
            'value_2' => Pesanan::where('courier.id', $courierId)
                ->where('status', 'selesai')
                ->count(),
            'label_3' => 'Total Pemasukan',
            'value_3' => 'Rp '.number_format(
                (int) Pesanan::where('courier.id', $courierId)
                    ->where('status', 'selesai')
                    ->sum('ongkos_jasa'),
                0,
                ',',
                '.'
            ),
        ];
    }

    // Menghitung jumlah pesanan milik pemesan.
    private function buildCustomerStats(User $customer): array
    {
        $customerId = (string) $customer->getKey();

        return [
            'label_1' => 'Total Pesanan',
            'value_1' => Pesanan::where('customer.id', $customerId)->count(),
            'label_2' => 'Pesanan Aktif',
            'value_2' => Pesanan::where('customer.id', $customerId)
                ->where('status', '!=', 'selesai')
                ->count(),
            'label_3' => 'Pesanan Selesai',
            'value_3' => Pesanan::where('customer.id', $customerId)
                ->where('status', 'selesai')
                ->count(),
        ];
    }

    // Role dilarang dikirim agar jenis akun tidak dapat diubah dari profil.
    private function validateProfileUpdate(Request $request, User $user): array
    {
        return $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'no_hp' => 'required|string|max:20',
            'alamat' => $user->role === 'kurir' ? 'required|string|max:500' : 'nullable|string|max:500',
            'role' => 'prohibited',
        ]);
    }

    // Memeriksa email terhadap seluruh akun selain pengguna yang sedang diedit.
    private function emailIsUsedByAnotherAccount(string $email, User $user): bool
    {
        return Admin::where('email', $email)->exists()
            || User::where('email', $email)
                ->where('_id', '!=', $user->getKey())
                ->exists();
    }

    // Menyimpan informasi pribadi yang sudah lolos validasi.
    private function updatePersonalInformation(User $user, array $validated, string $email): void
    {
        $user->nama = trim($validated['nama']);
        $user->email = $email;
        $user->no_hp = trim($validated['no_hp']);
        $user->alamat = $this->nullableTrimmedValue($validated['alamat'] ?? null);
        $user->save();
    }

    private function nullableTrimmedValue(?string $value): ?string
    {
        $trimmedValue = trim($value ?? '');

        return $trimmedValue === '' ? null : $trimmedValue;
    }

    private function roleLabel(User $user): string
    {
        return $user->role === 'kurir' ? 'JasRanger' : 'Pemesan';
    }

    /**
     * Nama disalin ke dokumen pesanan agar data tampilan lama tetap konsisten.
     */
    private function synchronizeOrderAccountName(User $user): void
    {
        $userId = (string) $user->getKey();

        if ($user->role === 'kurir') {
            Pesanan::where('courier.id', $userId)->update(['courier.nama' => $user->nama]);

            return;
        }

        Pesanan::where('customer.id', $userId)->update(['customer.nama' => $user->nama]);
    }
}
