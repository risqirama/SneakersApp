@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <section>
        <div>
            <p class="text-sm uppercase tracking-[0.3em] text-slate-500">Persediaan - Masuk</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Sepatu Masuk</h1>
            <p class="mt-2 text-slate-600 max-w-2xl">Catat pemasukan barang ke gudang dan kelola penambahan stok.</p>
        </div>
    </section>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-4 text-emerald-800 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 text-rose-800 text-sm font-medium">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Section -->
        <div class="lg:col-span-1">
            <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900 mb-4">Catat Sepatu Masuk</h2>
                <form action="{{ route('persediaan.masuk.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Pilih Sepatu</label>
                        <select name="id_sepatu" required class="mt-1 w-full rounded-lg border-slate-200 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                            <option value="">-- Pilih Sepatu --</option>
                            @foreach($sepatuList as $sp)
                                <option value="{{ $sp->id_sepatu }}" {{ old('id_sepatu') == $sp->id_sepatu ? 'selected' : '' }}>
                                    {{ $sp->nama_sepatu }} ({{ $sp->merk }} - Ukuran: {{ $sp->ukuran }} | Stok: {{ $sp->stok }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Jumlah Masuk</label>
                        <input type="number" name="jumlah" min="1" value="{{ old('jumlah', 1) }}" required class="mt-1 w-full rounded-lg border-slate-200 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk" value="{{ old('tanggal_masuk', date('Y-m-d')) }}" required class="mt-1 w-full rounded-lg border-slate-200 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Catatan / Keterangan</label>
                        <textarea name="keterangan" rows="3" class="mt-1 w-full rounded-lg border-slate-200 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm" placeholder="Contoh: Restock dari supplier">{{ old('keterangan') }}</textarea>
                    </div>
                    <button type="submit" class="w-full rounded-lg bg-emerald-600 hover:bg-emerald-700 px-4 py-2.5 text-white font-semibold transition text-sm">
                        Simpan Transaksi Masuk
                    </button>
                </form>
            </div>
        </div>

        <!-- Table Section -->
        <div class="lg:col-span-2">
            <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm h-full">
                <h2 class="text-xl font-semibold text-slate-900 mb-4">Riwayat Pencatatan</h2>
                <div class="overflow-hidden rounded-2xl border border-slate-200">
                    <table class="min-w-full text-left text-sm text-slate-700">
                        <thead class="bg-slate-50 text-slate-500 uppercase tracking-[0.12em]">
                            <tr>
                                <th class="px-4 py-3">Tanggal</th>
                                <th class="px-4 py-3">Nama Sepatu</th>
                                <th class="px-4 py-3">Jumlah</th>
                                <th class="px-4 py-3">Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse($items as $it)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-4 whitespace-nowrap">{{ $it->tanggal_masuk }}</td>
                                    <td class="px-4 py-4 font-medium text-slate-900">{{ $it->sepatu?->nama_sepatu ?? '-' }}</td>
                                    <td class="px-4 py-4 text-emerald-700 font-bold">+{{ $it->jumlah }}</td>
                                    <td class="px-4 py-4 text-slate-500">{{ $it->keterangan ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-center text-sm text-slate-500">Belum ada data pemasukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection