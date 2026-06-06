@extends('layouts.admin')

@section('content')

<div class="space-y-6">
    <section>
        <div>
            <p class="text-sm uppercase tracking-[0.3em] text-slate-500">Dashboard</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Sistem Inventaris Sepatu</h1>
            <p class="mt-2 text-slate-600 max-w-2xl">Pantau stok, kategori, dan transaksi masuk/keluar secara langsung dari database Anda.</p>
        </div>
    </section>

    <section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total Barang</p>
            <p class="mt-4 text-3xl font-semibold text-slate-900">{{ number_format($totalBarang) }}</p>
            <p class="mt-2 text-sm text-slate-500">Produk dalam katalog</p>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Kategori</p>
            <p class="mt-4 text-3xl font-semibold text-slate-900">{{ number_format($kategoriCount) }}</p>
            <p class="mt-2 text-sm text-slate-500">Jenis kategori</p>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total Stok Masuk</p>
            <p class="mt-4 text-3xl font-semibold text-slate-900">{{ number_format($totalMasukQty) }}</p>
            <p class="mt-2 text-sm text-slate-500">Jumlah seluruh barang masuk</p>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total Stok Keluar</p>
            <p class="mt-4 text-3xl font-semibold text-slate-900">{{ number_format($totalKeluarQty) }}</p>
            <p class="mt-2 text-sm text-slate-500">Jumlah seluruh barang keluar</p>
        </div>
    </section>

        <section class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-8">
            <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900 mb-4">Stok Rendah (≤10)</h2>
                <table class="min-w-full text-left text-sm text-slate-700">
                    <thead class="bg-slate-50 text-slate-500 uppercase tracking-[0.12em]">
                        <tr>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3 text-right">Stok</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @forelse($lowStockItems as $item)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-4">{{ $item->nama_sepatu }}</td>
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
                        </tr>
                        @empty
                        <tr><td colspan="3" class="px-4 py-6 text-center text-slate-500">Tidak ada barang dengan stok rendah.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900 mb-4">Stok Tertinggi</h2>
                <table class="min-w-full text-left text-sm text-slate-700">
                    <thead class="bg-slate-50 text-slate-500 uppercase tracking-[0.12em]">
                        <tr>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3 text-right">Stok</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @forelse($highStockItems as $item)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-4">{{ $item->nama_sepatu }}</td>
                            <td class="px-4 py-4 text-right font-semibold text-slate-900">{{ $item->stok }}</td>
                            <td class="px-4 py-4">
                                @if($item->stok == 0)
                                    <span class="badge-status badge-out-of-stock">Stok Habis</span>
                                @elseif($item->stok <= 10)
                                    <span class="badge-status badge-low-stock">Stok Rendah</span>
                                @else
                                    <span class="badge-status badge-in-stock">Stok Tersedia</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="px-4 py-6 text-center text-slate-500">Tidak ada barang dengan stok tinggi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
        <section class="mt-8">
            <h2 class="text-lg font-semibold text-slate-900 mb-4">Aktivitas Stok 6 Bulan Terakhir</h2>
            <canvas id="stockChart" class="w-full h-64 bg-white rounded-2xl"></canvas>
        </section>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('stockChart').getContext('2d');
            const chart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($months),
                    datasets: [
                        {
                            label: 'Masuk',
                            data: {{ Js::from($masukData) }},
                            borderColor: 'rgb(16, 185, 129)', // emerald-600
                            backgroundColor: 'rgba(16, 185, 129, 0.1)',
                            tension: 0.3,
                        },
                        {
                            label: 'Keluar',
                            data: {{ Js::from($keluarData) }},
                            borderColor: 'rgb(239, 68, 68)', // rose-600
                            backgroundColor: 'rgba(239, 68, 68, 0.1)',
                            tension: 0.3,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: 'top' },
                        tooltip: { mode: 'index', intersect: false }
                    },
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        </script>
</div>

@endsection