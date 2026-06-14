<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ubah Informasi Pribadi - Jastipin</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700&family=Material+Symbols+Outlined&display=swap" rel="stylesheet">
    <style>body{font-family:Inter,sans-serif;background:#f8f9ff;color:#172033}h1{font-family:Montserrat,sans-serif}.material-symbols-outlined{vertical-align:middle}</style>
</head>
<body>
{{-- HEADER: Navigasi untuk membatalkan proses edit profil. --}}
<header class="border-b border-slate-200 bg-white"><nav class="mx-auto flex h-16 max-w-3xl items-center justify-between px-4"><a href="{{ url('/profile') }}" class="text-lg font-bold text-blue-700">Jastipin</a><a href="{{ url('/profile') }}" class="text-sm font-semibold text-slate-500">Batal</a></nav></header>
<main class="mx-auto max-w-3xl px-4 py-8">
    {{-- FORM PROFIL: Mengubah informasi pribadi tanpa mengizinkan perubahan role. --}}
    <section class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm md:p-8">
        <h1 class="text-2xl font-bold">Ubah Informasi Pribadi</h1>
        <p class="mt-2 text-sm text-slate-500">Perbarui data akun yang digunakan pada aplikasi.</p>
        @if($errors->any())<div class="mt-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>@endif
        <form action="{{ url('/profile') }}" method="POST" class="mt-7 space-y-5">@csrf @method('PUT')
            <label class="block text-sm font-medium text-slate-600">Nama Lengkap<input name="nama" value="{{ old('nama', $user->nama) }}" required maxlength="100" class="mt-2 w-full rounded-lg border-slate-200"></label>
            <label class="block text-sm font-medium text-slate-600">Email<input name="email" value="{{ old('email', $user->email) }}" required type="email" maxlength="150" class="mt-2 w-full rounded-lg border-slate-200"></label>
            <label class="block text-sm font-medium text-slate-600">Nomor HP<input name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" required maxlength="20" class="mt-2 w-full rounded-lg border-slate-200"></label>
            <label class="block text-sm font-medium text-slate-600">Alamat<textarea name="alamat" rows="4" {{ $user->role === 'kurir' ? 'required' : '' }} maxlength="500" class="mt-2 w-full resize-none rounded-lg border-slate-200">{{ old('alamat', $user->alamat) }}</textarea></label>
            <label class="block text-sm font-medium text-slate-600">Jenis Akun
                <span class="mt-2 flex items-center justify-between rounded-lg border border-slate-200 bg-slate-100 px-4 py-3 text-slate-500">
                    <span>{{ $roleLabel }}</span>
                    <span class="material-symbols-outlined text-[18px]">lock</span>
                </span>
            </label>
            <p class="text-xs text-slate-500">Jenis akun dan dokumen verifikasi kurir dikunci dan tidak dapat diubah.</p>
            <button class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-blue-700 px-5 py-3 font-semibold text-white" type="submit"><span class="material-symbols-outlined text-[19px]">save</span>Simpan Perubahan</button>
        </form>
    </section>
</main>
</body>
</html>
