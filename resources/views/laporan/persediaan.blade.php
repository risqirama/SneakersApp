@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <section class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <p class="text-sm uppercase tracking-[0.3em] text-slate-500">Laporan - Persediaan</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Laporan Persediaan</h1>
            <p class="mt-2 text-slate-600 max-w-2xl">Total stok per kategori.</p>
        </div>
        <div class="no-print">
            <button type="button" onclick="window.print()" class="rounded-lg bg-emerald-600 hover:bg-emerald-700 px-4 py-2 text-white font-semibold text-sm transition">
                Cetak Laporan
            </button>
        </div>
    </section>

    <section class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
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
                            <td class="px-4 py-4 text-right font-semibold">{{ $category->sepatu_sum_stok ?? 0 }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="px-4 py-6 text-center text-sm text-slate-500">Belum ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection