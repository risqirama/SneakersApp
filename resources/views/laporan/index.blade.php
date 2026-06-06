@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <section class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <p class="text-sm uppercase tracking-[0.3em] text-slate-500">Laporan</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Ringkasan Laporan</h1>
            <p class="mt-2 text-slate-600 max-w-2xl">Lihat ringkasan transaksi masuk dan keluar untuk analisis persediaan.</p>
        </div>
        <div class="no-print">
            <button type="button" onclick="window.print()" class="rounded-lg bg-emerald-600 hover:bg-emerald-700 px-4 py-2 text-white font-semibold text-sm transition">
                Cetak Laporan
            </button>
        </div>
    </section>

    <!-- Filter Section -->
    <style>
        .filter-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05), 0 1px 2px rgba(0, 0, 0, 0.02);
        }
        .filter-container {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 16px;
            width: 100%;
        }
        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 200px;
            flex: 1;
        }
        .filter-label {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
        }
        .filter-input {
            width: 100%;
            height: 42px;
            padding: 8px 12px;
            font-size: 0.875rem;
            color: #1e293b;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            outline: none;
            transition: all 0.2s ease-in-out;
            cursor: pointer;
        }
        .filter-input:hover {
            border-color: #94a3b8;
        }
        .filter-input:focus {
            border-color: #0284c7;
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
        }
        .filter-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .btn-filter-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 42px;
            padding: 0 20px;
            font-size: 0.875rem;
            font-weight: 600;
            color: #ffffff;
            background-color: #0f172a;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
            box-shadow: 0 2px 4px rgba(15, 23, 42, 0.1);
        }
        .btn-filter-submit:hover {
            background-color: #1e293b;
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(15, 23, 42, 0.15);
        }
        .btn-filter-submit:active {
            transform: translateY(0);
        }
        .btn-filter-reset {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 42px;
            padding: 0 20px;
            font-size: 0.875rem;
            font-weight: 600;
            color: #475569;
            background-color: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease-in-out;
        }
        .btn-filter-reset:hover {
            background-color: #e2e8f0;
            color: #1e293b;
            transform: translateY(-1px);
        }
        .btn-filter-reset:active {
            transform: translateY(0);
        }
    </style>

    <section class="no-print filter-card">
        <form action="/laporan" method="GET" class="filter-container">
            <div class="filter-group">
                <label class="filter-label">Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="filter-input" />
            </div>
            <div class="filter-group">
                <label class="filter-label">Tanggal Selesai</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="filter-input" />
            </div>
            <div class="filter-actions">
                <button type="submit" class="btn-filter-submit">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Filter Laporan
                </button>
                @if($startDate || $endDate)
                    <a href="/laporan" class="btn-filter-reset">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 7.89"/>
                        </svg>
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </section>

    <section class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Transaksi Masuk</p>
            <p class="mt-4 text-3xl font-semibold text-slate-900">{{ number_format($masukCount) }}</p>
            <p class="mt-2 text-sm text-slate-500">Total pencatatan masuk</p>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Transaksi Keluar</p>
            <p class="mt-4 text-3xl font-semibold text-slate-900">{{ number_format($keluarCount) }}</p>
            <p class="mt-2 text-sm text-slate-500">Total pencatatan keluar</p>
        </div>
    </section>

    <section class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-slate-900">Ringkasan Transaksi</h2>
                <p class="text-sm text-slate-500">Perincian transaksi berdasarkan tanggal dan jenis.</p>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200">
            <table class="min-w-full text-left text-sm text-slate-700">
                <thead class="bg-slate-50 text-slate-500 uppercase tracking-[0.12em]">
                    <tr>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Tipe</th>
                        <th class="px-4 py-3">Jumlah</th>
                        <th class="px-4 py-3 text-right">Nama Sepatu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($transactions as $item)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-4">{{ $item->tanggal }}</td>
                            <td class="px-4 py-4">{{ $item->type }}</td>
                            <td class="px-4 py-4">{{ $item->jumlah }}</td>
                            <td class="px-4 py-4 text-right">{{ $item->sepatu?->nama_sepatu ?? 'Tidak tersedia' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-sm text-slate-500">Belum ada laporan transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
        <div class="mb-6">
            <h2 class="text-xl font-semibold text-slate-900">Stok per Kategori</h2>
            <p class="text-sm text-slate-500">Total stok sepatu yang terhitung per kategori.</p>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200">
            <table class="min-w-full text-left text-sm text-slate-700">
                <thead class="bg-slate-50 text-slate-500 uppercase tracking-[0.12em]">
                    <tr>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3 text-right">Stok Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($categoryStock as $category)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-4">{{ $category->nama_kategori }}</td>
                            <td class="px-4 py-4 text-right font-semibold text-slate-900">{{ $category->sepatu_sum_stok ?? 0 }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="px-4 py-6 text-center text-sm text-slate-500">Tidak ada data kategori untuk ditampilkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection