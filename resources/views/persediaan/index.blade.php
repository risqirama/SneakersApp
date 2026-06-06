@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <section>
        <div>
            <p class="text-sm uppercase tracking-[0.3em] text-slate-500">Persediaan</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Stok dan Aktivitas</h1>
            <p class="mt-2 text-slate-600 max-w-2xl">Lihat status stok sepatu dan kegiatan masuk/keluar terakhir.</p>
        </div>
    </section>

    <section class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total Stok Saat Ini</p>
            <p class="mt-4 text-3xl font-semibold text-slate-900">{{ number_format($totalStok) }}</p>
            <p class="mt-2 text-sm text-slate-500">Jumlah seluruh produk dalam stok</p>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Pencatatan Masuk</p>
            <p class="mt-4 text-3xl font-semibold text-slate-900">{{ number_format($masukCount) }}</p>
            <p class="mt-2 text-sm text-slate-500">Transaksi masuk</p>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Pencatatan Keluar</p>
            <p class="mt-4 text-3xl font-semibold text-slate-900">{{ number_format($keluarCount) }}</p>
            <p class="mt-2 text-sm text-slate-500">Transaksi keluar</p>
        </div>
    </section>

    <section class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-slate-900">Detail Transaksi</h2>
                <p class="text-sm text-slate-500">Daftar transaksi masuk dan keluar.</p>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200">
            <table class="min-w-full text-left text-sm text-slate-700">
                <thead class="bg-slate-50 text-slate-500 uppercase tracking-[0.12em]">
                    <tr>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Barang</th>
                        <th class="px-4 py-3">Tipe</th>
                        <th class="px-4 py-3 text-right">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($transactions as $item)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-4">{{ $item->tanggal }}</td>
                            <td class="px-4 py-4">{{ $item->sepatu?->nama_sepatu ?? 'Tidak tersedia' }}</td>
                            <td class="px-4 py-4">{{ $item->type }}</td>
                            <td class="px-4 py-4 text-right font-semibold {{ $item->type === 'Masuk' ? 'text-emerald-700' : 'text-rose-700' }}">{{ $item->jumlah }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-sm text-slate-500">Belum ada transaksi persediaan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection