@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <section>
        <div>
            <p class="text-sm uppercase tracking-[0.3em] text-slate-500">Kategori</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Edit Kategori</h1>
            <p class="mt-2 text-slate-600 max-w-2xl">Perbarui informasi kategori.</p>
        </div>
    </section>

    <section class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm max-w-2xl">
        <form action="{{ route('kategori.update', $item->id_kategori) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700">Nama Kategori</label>
                <input name="nama_kategori" value="{{ old('nama_kategori', $item->nama_kategori) }}" required class="mt-1 w-full rounded-md border-gray-200 shadow-sm" />
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700">Deskripsi</label>
                <textarea name="deskripsi" class="mt-1 w-full rounded-md border-gray-200 shadow-sm">{{ old('deskripsi', $item->deskripsi) }}</textarea>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="rounded bg-emerald-600 px-4 py-2 text-white font-semibold">Simpan</button>
                <a href="{{ route('kategori.index') }}" class="text-sm text-slate-500">Batal</a>
            </div>
        </form>
    </section>
</div>
@endsection