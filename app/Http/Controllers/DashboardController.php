<?php

namespace App\Http\Controllers;

use App\Models\KategoriSepatu;
use App\Models\Sepatu;
use App\Models\SepatuKeluar;
use App\Models\SepatuMasuk;

class DashboardController extends Controller
{
    public function index()
    {
        if ($redirect = $this->checkAuth()) {
            return $redirect;
        }

        // Basic counts
        $totalBarang = Sepatu::count();
        $kategoriCount = KategoriSepatu::count();
        $masukCount = SepatuMasuk::count();
        $keluarCount = SepatuKeluar::count();
        $restockCount = Sepatu::where('stok', '<=', 10)->count();

        // Total quantity masuk & keluar
        $totalMasukQty = SepatuMasuk::sum('jumlah');
        $totalKeluarQty = SepatuKeluar::sum('jumlah');

        // Low stock items (<=10) – take 5
        $lowStockItems = Sepatu::where('stok', '<=', 10)
            ->orderBy('stok', 'asc')
            ->take(5)
            ->get();

        // High stock items – top 5 highest stock
        $highStockItems = Sepatu::orderBy('stok', 'desc')
            ->take(5)
            ->get();

        // Recent transactions (merged masuk & keluar)
        $recentMasuk = SepatuMasuk::with('sepatu')
            ->orderByDesc('tanggal_masuk')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                return [
                    'tanggal' => $item->tanggal_masuk,
                    'nama_sepatu' => $item->sepatu?->nama_sepatu ?? 'Unknown',
                    'tipe' => 'Masuk',
                    'qty' => '+' . $item->jumlah,
                ];
            });

        $recentKeluar = SepatuKeluar::with('sepatu')
            ->orderByDesc('tanggal_keluar')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                return [
                    'tanggal' => $item->tanggal_keluar,
                    'nama_sepatu' => $item->sepatu?->nama_sepatu ?? 'Unknown',
                    'tipe' => 'Keluar',
                    'qty' => '-' . $item->jumlah,
                ];
            });

        $recentTransactions = $recentMasuk
            ->merge($recentKeluar)
            ->sortByDesc('tanggal')
            ->take(5)
            ->values();

        // Chart data: monthly totals for the last 6 months
        $months = collect();
        $masukData = [];
        $keluarData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i)->format('Y-m');
            $months->push($month);
            $masukData[] = SepatuMasuk::whereYear('tanggal_masuk', now()->subMonths($i)->year)
                ->whereMonth('tanggal_masuk', now()->subMonths($i)->month)
                ->sum('jumlah');
            $keluarData[] = SepatuKeluar::whereYear('tanggal_keluar', now()->subMonths($i)->year)
                ->whereMonth('tanggal_keluar', now()->subMonths($i)->month)
                ->sum('jumlah');
        }

        return view('dashboard', compact(
            'totalBarang',
            'kategoriCount',
            'masukCount',
            'keluarCount',
            'restockCount',
            'totalMasukQty',
            'totalKeluarQty',
            'lowStockItems',
            'highStockItems',
            'recentTransactions',
            'months',
            'masukData',
            'keluarData'
        ));
    }
}