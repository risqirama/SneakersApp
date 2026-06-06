<?php

namespace App\Http\Controllers;

use App\Models\KategoriSepatu;
use App\Models\Sepatu;
use App\Models\SepatuKeluar;
use App\Models\SepatuMasuk;
use App\Models\User;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        if ($redirect = $this->checkAuth()) {
            return $redirect;
        }

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $masukQuery = SepatuMasuk::with('sepatu');
        $keluarQuery = SepatuKeluar::with('sepatu');

        if ($startDate) {
            $masukQuery->where('tanggal_masuk', '>=', $startDate);
            $keluarQuery->where('tanggal_keluar', '>=', $startDate);
        }
        if ($endDate) {
            $masukQuery->where('tanggal_masuk', '<=', $endDate);
            $keluarQuery->where('tanggal_keluar', '<=', $endDate);
        }

        $totalSepatu = Sepatu::count();
        $totalUsers = User::count();
        $masukCount = (clone $masukQuery)->count();
        $keluarCount = (clone $keluarQuery)->count();
        $lowStock = Sepatu::where('stok', '<=', 10)->count();
        $categoryStock = KategoriSepatu::withSum('sepatu', 'stok')
            ->orderByDesc('sepatu_sum_stok')
            ->get();

        $recentMasuk = $masukQuery->orderByDesc('tanggal_masuk')
            ->limit(10)
            ->get()
            ->map(function ($item) {
                return (object) [
                    'tanggal' => $item->tanggal_masuk,
                    'type' => 'Masuk',
                    'jumlah' => $item->jumlah,
                    'sepatu' => $item->sepatu,
                ];
            });

        $recentKeluar = $keluarQuery->orderByDesc('tanggal_keluar')
            ->limit(10)
            ->get()
            ->map(function ($item) {
                return (object) [
                    'tanggal' => $item->tanggal_keluar,
                    'type' => 'Keluar',
                    'jumlah' => $item->jumlah,
                    'sepatu' => $item->sepatu,
                ];
            });

        $transactions = $recentMasuk->merge($recentKeluar)->sortByDesc('tanggal')->values();

        return view('laporan.index', compact('totalSepatu', 'totalUsers', 'masukCount', 'keluarCount', 'lowStock', 'categoryStock', 'transactions', 'startDate', 'endDate'));
    }

    public function masuk(Request $request)
    {
        if ($redirect = $this->checkAuth()) {
            return $redirect;
        }

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $query = SepatuMasuk::with('sepatu');

        if ($startDate) {
            $query->where('tanggal_masuk', '>=', $startDate);
        }
        if ($endDate) {
            $query->where('tanggal_masuk', '<=', $endDate);
        }

        $items = $query->orderByDesc('tanggal_masuk')->get();

        return view('laporan.masuk', compact('items', 'startDate', 'endDate'));
    }

    public function keluar(Request $request)
    {
        if ($redirect = $this->checkAuth()) {
            return $redirect;
        }

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $query = SepatuKeluar::with('sepatu');

        if ($startDate) {
            $query->where('tanggal_keluar', '>=', $startDate);
        }
        if ($endDate) {
            $query->where('tanggal_keluar', '<=', $endDate);
        }

        $items = $query->orderByDesc('tanggal_keluar')->get();

        return view('laporan.keluar', compact('items', 'startDate', 'endDate'));
    }

    public function persediaan()
    {
        if ($redirect = $this->checkAuth()) {
            return $redirect;
        }

        $categoryStock = KategoriSepatu::withSum('sepatu', 'stok')
            ->orderByDesc('sepatu_sum_stok')
            ->get();

        return view('laporan.persediaan', compact('categoryStock'));
    }
}
