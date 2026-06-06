@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <section>
        <div>
            <p class="text-sm uppercase tracking-[0.3em] text-slate-500">Data Sepatu</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Daftar Sepatu</h1>
            <p class="mt-2 text-slate-600 max-w-2xl">Menampilkan semua sepatu yang terdaftar lengkap dengan kategori, ukuran, dan stok.</p>
        </div>
    </section>

    <section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total Sepatu</p>
            <p class="mt-4 text-3xl font-semibold text-slate-900">{{ number_format($sepatu->count()) }}</p>
            <p class="mt-2 text-sm text-slate-500">Produk dalam stok</p>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Kategori</p>
            <p class="mt-4 text-3xl font-semibold text-slate-900">{{ number_format($kategori->count()) }}</p>
            <p class="mt-2 text-sm text-slate-500">Jenis kategori</p>
        </div>
    </section>

    <section class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-slate-900">Detail Sepatu</h2>
                <p class="text-sm text-slate-500">Informasi lengkap sepatu dan status stok.</p>
            </div>
            <div>
                <a href="{{ route('sepatu.create') }}" class="rounded bg-emerald-600 px-4 py-2 text-white font-semibold">Tambah Sepatu</a>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200">
            <table class="min-w-full text-left text-sm text-slate-700">
                <thead class="bg-slate-50 text-slate-500 uppercase tracking-[0.12em]">
                    <tr>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Merk</th>
                        <th class="px-4 py-3">Ukuran</th>
                        <th class="px-4 py-3">Warna</th>
                        <th class="px-4 py-3 text-right">Harga</th>
                        <th class="px-4 py-3 text-right">Stok</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($sepatu as $item)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-4">{{ $item->nama_sepatu }}</td>
                            <td class="px-4 py-4">{{ $item->kategori?->nama_kategori ?? 'Belum diset' }}</td>
                            <td class="px-4 py-4">{{ $item->merk }}</td>
                            <td class="px-4 py-4">{{ $item->ukuran }}</td>
                            <td class="px-4 py-4">{{ $item->warna ?: '-' }}</td>
                            <td class="px-4 py-4 text-right">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td class="px-4 py-4 text-right font-semibold {{ $item->stok <= 10 ? 'text-rose-600' : 'text-slate-900' }}">{{ $item->stok }}</td>
                            <td class="px-4 py-4">
                                @if($item->stok == 0)
                                    <span class="badge-status badge-out-of-stock">Stok Habis</span>
                                @elseif($item->stok <= 10)
                                    <span class="badge-status badge-low-stock">Stok Rendah</span>
                                @else
                                    <span class="badge-status badge-in-stock">Stok Tersedia</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-right">
                                <a href="{{ route('sepatu.edit', $item->id_sepatu) }}" class="btn-edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 13l6.586-6.586a2 2 0 012.828 0l.172.172a2 2 0 010 2.828L12 15H9v-3z"/></svg>
                                    Edit
                                </a>
                                <form id="delete-sepatu-{{ $item->id_sepatu }}"
                                      action="{{ route('sepatu.destroy', $item->id_sepatu) }}"
                                      method="POST" style="display:inline-block; margin-left:6px">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn-delete"
                                            onclick="confirmDelete('delete-sepatu-{{ $item->id_sepatu }}', '{{ addslashes($item->nama_sepatu) }}')">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-6 text-center text-sm text-slate-500">Belum ada data sepatu.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection