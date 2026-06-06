@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <section>
        <div>
            <p class="text-sm uppercase tracking-[0.3em] text-slate-500">Pengguna</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Edit Pengguna</h1>
            <p class="mt-2 text-slate-600 max-w-2xl">Perbarui informasi akun pengguna.</p>
        </div>
    </section>

    <section class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm max-w-2xl">
        <form action="{{ route('pengguna.update', $user->id_user) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700">Nama</label>
                <input name="nama" value="{{ old('nama', $user->nama) }}" class="mt-1 w-full rounded-md border-gray-200 shadow-sm" />
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700">Username</label>
                <input name="username" value="{{ old('username', $user->username) }}" class="mt-1 w-full rounded-md border-gray-200 shadow-sm" />
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700">Password (kosongkan jika tidak mengubah)</label>
                <input name="password" type="password" class="mt-1 w-full rounded-md border-gray-200 shadow-sm" />
            </div>
            <input type="hidden" name="role" value="admin" />
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700">Role</label>
                <div class="mt-1 rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-slate-700">admin</div>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="rounded bg-emerald-600 px-4 py-2 text-white font-semibold">Simpan</button>
                <a href="{{ route('pengguna.index') }}" class="text-sm text-slate-500">Batal</a>
            </div>
        </form>
    </section>
</div>
@endsection