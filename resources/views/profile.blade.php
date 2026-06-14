<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil - Jastipin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700&family=Material+Symbols+Outlined&display=swap" rel="stylesheet">
    <style>
        body { font-family: Inter, sans-serif; background: #f8f9ff; color: #172033; }
        h1, h2, .brand { font-family: Montserrat, sans-serif; }
        .material-symbols-outlined { vertical-align: middle; }
    </style>
</head>
<body class="min-h-screen">
{{-- HEADER: Navigasi kembali ke dashboard sesuai role pengguna. --}}
<header class="sticky top-0 z-20 border-b border-slate-200 bg-white/95 backdrop-blur">
    <nav class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 md:px-8">
        <a href="{{ url($dashboardUrl) }}" class="brand text-xl font-bold text-blue-700">{{ $isCourier ? 'JasRanger' : 'Jastipin' }}</a>
        <div class="flex items-center gap-3">
            <a href="{{ url($dashboardUrl) }}" class="inline-flex items-center gap-2 rounded-full bg-blue-50 px-4 py-2 text-xs font-semibold text-blue-700">
                <span class="material-symbols-outlined text-[17px]">arrow_back</span>Kembali
            </a>
        </div>
    </nav>
</header>

<main class="mx-auto max-w-6xl px-4 py-8 md:px-8">
    {{-- NOTIFIKASI: Menampilkan pesan setelah informasi pribadi diperbarui. --}}
    @if(session('success'))<div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-800">{{ session('success') }}</div>@endif
    {{-- IDENTITAS AKUN: Menampilkan nama, email, role, dan tombol logout. --}}
    <section class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-[0_18px_50px_rgba(37,99,235,0.08)]">
        <div class="h-32 bg-gradient-to-r from-blue-700 via-blue-600 to-indigo-500"></div>
        <div class="px-5 pb-7 md:px-8">
            <div class="-mt-12 flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
                <div class="flex flex-col gap-4 md:flex-row md:items-end">
                    <div class="grid h-24 w-24 place-items-center rounded-full border-4 border-white bg-blue-100 text-3xl font-bold text-blue-700 shadow-md">{{ $initial }}</div>
                    <div class="pb-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-2xl font-bold">{{ $user->nama }}</h1>
                            <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">{{ $roleLabel }}</span>
                        </div>
                        <p class="mt-1 text-sm text-slate-500">{{ $user->email }}</p>
                    </div>
                </div>
                <form action="{{ url('/logout') }}" method="POST">@csrf
                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-red-200 px-5 py-3 text-sm font-semibold text-red-600 transition hover:bg-red-50 md:w-auto" type="submit">
                        <span class="material-symbols-outlined text-[19px]">logout</span>Keluar
                    </button>
                </form>
            </div>
        </div>
    </section>

    {{-- STATISTIK AKUN: Nilainya sudah disiapkan oleh ProfileController. --}}
    <section class="mt-6 grid gap-4 md:grid-cols-3">
        @for($index = 1; $index <= 3; $index++)
            <article class="rounded-xl border border-slate-100 bg-white p-5 shadow-sm">
                <p class="text-xs font-medium text-slate-500">{{ $stats['label_'.$index] }}</p>
                <p class="mt-2 text-2xl font-bold text-blue-700">{{ $stats['value_'.$index] }}</p>
            </article>
        @endfor
    </section>

    {{-- INFORMASI DAN MENU: Menampilkan data pribadi serta navigasi akun. --}}
    <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_320px]">
        <section class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm md:p-8">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl font-bold">Informasi Pribadi</h2>
                    <p class="mt-1 text-sm text-slate-500">Data akun yang digunakan pada aplikasi Jastipin.</p>
                </div>
                <a href="{{ url('/profile/edit') }}" class="inline-flex items-center gap-2 rounded-lg bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700 transition hover:bg-blue-100">
                    <span class="material-symbols-outlined text-[18px]">edit</span>Ubah Data
                </a>
            </div>
            <div class="mt-7 grid gap-5 md:grid-cols-2">
                <div><p class="text-xs font-medium uppercase tracking-wide text-slate-400">Nama Lengkap</p><p class="mt-2 font-semibold">{{ $user->nama ?: '-' }}</p></div>
                <div><p class="text-xs font-medium uppercase tracking-wide text-slate-400">Email</p><p class="mt-2 break-all font-semibold">{{ $user->email ?: '-' }}</p></div>
                <div><p class="text-xs font-medium uppercase tracking-wide text-slate-400">Nomor HP</p><p class="mt-2 font-semibold">{{ $user->no_hp ?: '-' }}</p></div>
                <div><p class="text-xs font-medium uppercase tracking-wide text-slate-400">Jenis Akun</p><p class="mt-2 font-semibold">{{ $roleLabel }}</p></div>
                <div class="md:col-span-2"><p class="text-xs font-medium uppercase tracking-wide text-slate-400">Alamat</p><p class="mt-2 font-semibold">{{ $user->alamat ?: 'Alamat belum ditambahkan' }}</p></div>
            </div>
        </section>

        <aside class="space-y-5">
            <section class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold">Menu Akun</h2>
                <div class="mt-4 space-y-2">
                    <a href="{{ url('/profile/edit') }}" class="flex items-center justify-between rounded-lg px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-blue-50 hover:text-blue-700"><span class="flex items-center gap-3"><span class="material-symbols-outlined text-[19px]">edit</span>Ubah Informasi Pribadi</span><span class="material-symbols-outlined text-[17px]">chevron_right</span></a>
                    <a href="{{ url($dashboardUrl) }}" class="flex items-center justify-between rounded-lg px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-blue-50 hover:text-blue-700"><span class="flex items-center gap-3"><span class="material-symbols-outlined text-[19px]">dashboard</span>Dashboard</span><span class="material-symbols-outlined text-[17px]">chevron_right</span></a>
                    @if(!$isCourier)
                        <a href="{{ url('/pesanan/riwayat') }}" class="flex items-center justify-between rounded-lg px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-blue-50 hover:text-blue-700"><span class="flex items-center gap-3"><span class="material-symbols-outlined text-[19px]">receipt_long</span>Riwayat Pesanan</span><span class="material-symbols-outlined text-[17px]">chevron_right</span></a>
                    @endif
                    <div class="flex items-center justify-between rounded-lg px-3 py-3 text-sm font-medium text-slate-600"><span class="flex items-center gap-3"><span class="material-symbols-outlined text-[19px]">verified_user</span>Status Akun</span><span class="rounded-full bg-emerald-50 px-2 py-1 text-[10px] font-bold text-emerald-700">Aktif</span></div>
                </div>
            </section>
            <section class="rounded-2xl bg-blue-700 p-6 text-white">
                <span class="material-symbols-outlined">support_agent</span>
                <h2 class="mt-3 text-lg font-bold">Butuh Bantuan?</h2>
                <p class="mt-2 text-sm leading-6 text-blue-100">Hubungi pengelola Jastipin jika mengalami kendala pada akun atau pesanan.</p>
            </section>
        </aside>
    </div>
</main>
</body>
</html>
