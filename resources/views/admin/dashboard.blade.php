<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - Jastipin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700&family=Material+Symbols+Outlined&display=swap" rel="stylesheet">
    <style>body{font-family:Inter,sans-serif;background:#f8f9ff;color:#172033}h1,h2,.brand{font-family:Montserrat,sans-serif}.material-symbols-outlined{vertical-align:middle}</style>
</head>
<body>
{{-- HEADER: Identitas halaman admin dan aksi logout. --}}
<header class="border-b border-slate-200 bg-white"><nav class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 md:px-8"><span class="brand text-xl font-bold text-blue-700">Jastipin Admin</span><form action="{{ url('/logout') }}" method="POST">@csrf<button class="text-sm font-semibold text-red-600">Logout</button></form></nav></header>
<main class="mx-auto max-w-7xl space-y-8 px-4 py-8 md:px-8">
    {{-- RINGKASAN ADMIN: Menampilkan jumlah akun kurir yang masih pending. --}}
    <section class="rounded-2xl bg-blue-700 p-7 text-white"><p class="text-sm text-blue-100">Panel Administrasi</p><h1 class="mt-2 text-3xl font-bold">Kelola Akun Jastipin</h1><p class="mt-2 text-blue-100">{{ $pendingCouriers->count() }} pendaftaran kurir menunggu konfirmasi.</p></section>
    {{-- NOTIFIKASI: Menampilkan hasil persetujuan atau penolakan akun. --}}
    @if(session('success'))<div class="rounded-xl bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-800">{{ session('success') }}</div>@endif

    {{-- KONFIRMASI KURIR: Admin memeriksa identitas sebelum memilih status akun. --}}
    <section>
        <div class="mb-4"><h2 class="text-xl font-bold">Konfirmasi Kurir</h2><p class="mt-1 text-sm text-slate-500">Periksa alamat dan foto KTP sebelum menyetujui akun.</p></div>
        <div class="grid gap-4 lg:grid-cols-2">
            @forelse($pendingCouriers as $courier)
                <article class="rounded-xl border border-amber-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-3"><div><h3 class="font-bold">{{ $courier->nama }}</h3><p class="mt-1 text-sm text-slate-500">{{ $courier->email }} · {{ $courier->no_hp }}</p></div><span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700">Pending</span></div>
                    <p class="mt-4 text-sm text-slate-600"><strong>Alamat:</strong> {{ $courier->alamat }}</p>
                    <a href="{{ url('/admin/kurir/'.$courier->_id.'/ktp') }}" target="_blank" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-blue-700"><span class="material-symbols-outlined text-[18px]">badge</span>Lihat Foto KTP</a>
                    <div class="mt-5 grid grid-cols-2 gap-3">
                        <form action="{{ url('/admin/kurir/'.$courier->_id.'/status') }}" method="POST">@csrf @method('PATCH')<input type="hidden" name="status_akun" value="rejected"><button class="w-full rounded-lg border border-red-200 px-4 py-3 text-sm font-semibold text-red-600">Tolak</button></form>
                        <form action="{{ url('/admin/kurir/'.$courier->_id.'/status') }}" method="POST">@csrf @method('PATCH')<input type="hidden" name="status_akun" value="approved"><button class="w-full rounded-lg bg-blue-700 px-4 py-3 text-sm font-semibold text-white">Setujui</button></form>
                    </div>
                </article>
            @empty
                <div class="rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500 lg:col-span-2">Tidak ada pendaftaran kurir yang menunggu konfirmasi.</div>
            @endforelse
        </div>
    </section>

    {{-- DAFTAR KURIR: Menampilkan seluruh akun kurir dan statusnya. --}}
    <section>
        <div class="mb-4 flex items-end justify-between"><div><h2 class="text-xl font-bold">Semua Kurir</h2><p class="mt-1 text-sm text-slate-500">Daftar akun kurir yang tersimpan.</p></div><span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">{{ $couriers->count() }} kurir</span></div>
        <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-5 py-4">Nama</th><th class="px-5 py-4">Kontak</th><th class="px-5 py-4">Role</th><th class="px-5 py-4">Status</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($couriers as $courier)
                        @php $accountStatus = $courier->status_akun ?? 'approved'; @endphp
                        <tr><td class="px-5 py-4 font-semibold">{{ $courier->nama }}</td><td class="px-5 py-4 text-slate-500">{{ $courier->email }}<br>{{ $courier->no_hp }}</td><td class="px-5 py-4"><span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">Kurir</span></td><td class="px-5 py-4"><span class="rounded-full px-3 py-1 text-xs font-bold {{ $accountStatus === 'approved' ? 'bg-emerald-50 text-emerald-700' : ($accountStatus === 'pending' ? 'bg-amber-50 text-amber-700' : 'bg-red-50 text-red-700') }}">{{ ucfirst($accountStatus) }}</span></td></tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-8 text-center text-slate-500">Belum ada akun kurir.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>
</body>
</html>
