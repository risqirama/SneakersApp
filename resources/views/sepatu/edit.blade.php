@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <section>
        <div>
            <p class="text-sm uppercase tracking-[0.3em] text-slate-500">Daftar Barang</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Edit Sepatu</h1>
            <p class="mt-2 text-slate-600 max-w-2xl">Perbarui informasi produk.</p>
        </div>
    </section>

    <section class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm max-w-2xl">
        @if ($errors->any())
            <div class="mb-4 rounded-xl bg-rose-50 p-4 text-sm text-rose-600 border border-rose-200">
                <strong class="font-semibold block mb-1">Terjadi kesalahan:</strong>
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('sepatu.update', $item->id_sepatu) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700">Kategori</label>
                <select name="id_kategori" class="mt-1 w-full rounded-md border-gray-200 shadow-sm">
                    @foreach($kategori as $k)
                        <option value="{{ $k->id_kategori }}" {{ $k->id_kategori == $item->id_kategori ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700">Nama Sepatu</label>
                <input name="nama_sepatu" value="{{ old('nama_sepatu', $item->nama_sepatu) }}" required class="mt-1 w-full rounded-md border-gray-200 shadow-sm" />
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Merk</label>
                    <input name="merk" value="{{ old('merk', $item->merk) }}" required class="mt-1 w-full rounded-md border-gray-200 shadow-sm" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Ukuran</label>
                    <input name="ukuran" value="{{ old('ukuran', $item->ukuran) }}" required class="mt-1 w-full rounded-md border-gray-200 shadow-sm" />
                </div>
            </div>

            <div class="mb-4 mt-4">
                <label class="block text-sm font-medium text-slate-700">Warna</label>
                <input name="warna" value="{{ old('warna', $item->warna) }}" class="mt-1 w-full rounded-md border-gray-200 shadow-sm" />
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700">Harga</label>
                <input name="harga" type="number" min="0" value="{{ old('harga', $item->harga) }}" required class="mt-1 w-full rounded-md border-gray-200 shadow-sm" />
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700">Stok</label>
                <input name="stok" type="number" min="0" value="{{ old('stok', $item->stok) }}" class="mt-1 w-full rounded-md border-gray-200 shadow-sm" />
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="rounded bg-emerald-600 px-4 py-2 text-white font-semibold">Simpan</button>
                <a href="{{ route('sepatu.index') }}" class="text-sm text-slate-500">Batal</a>
            </div>
        </form>
    </section>
</div>
@endsection