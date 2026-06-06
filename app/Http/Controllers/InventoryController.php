<?php

namespace App\Http\Controllers;

use App\Models\Sepatu;
use App\Models\SepatuKeluar;
use App\Models\SepatuMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    public function index()
    {
        if ($redirect = $this->checkAuth()) {
            return $redirect;
        }

        $totalStok = Sepatu::sum('stok');
        $masukCount = SepatuMasuk::count();
        $keluarCount = SepatuKeluar::count();

        $transactions = collect()
            ->merge(SepatuMasuk::with('sepatu')->orderByDesc('tanggal_masuk')->limit(5)->get()->map(function ($item) {
                return (object) [
                    'tanggal' => $item->tanggal_masuk,
                    'sepatu' => $item->sepatu,
                    'type' => 'Masuk',
                    'jumlah' => $item->jumlah,
                ];
            }))
            ->merge(SepatuKeluar::with('sepatu')->orderByDesc('tanggal_keluar')->limit(5)->get()->map(function ($item) {
                return (object) [
                    'tanggal' => $item->tanggal_keluar,
                    'sepatu' => $item->sepatu,
                    'type' => 'Keluar',
                    'jumlah' => $item->jumlah,
                ];
            }))
            ->sortByDesc('tanggal')
            ->values();

        return view('persediaan.index', compact('totalStok', 'masukCount', 'keluarCount', 'transactions'));
    }

    public function masuk()
    {
        if ($redirect = $this->checkAuth()) {
            return $redirect;
        }

        $items = SepatuMasuk::with('sepatu')->orderByDesc('tanggal_masuk')->get();
        $sepatuList = Sepatu::orderBy('nama_sepatu')->get();

        return view('persediaan.masuk', compact('items', 'sepatuList'));
    }

    public function storeMasuk(Request $request)
    {
        if ($redirect = $this->checkAuth()) {
            return $redirect;
        }

        $request->validate([
            'id_sepatu' => 'required|exists:sepatu,id_sepatu',
            'jumlah' => 'required|integer|min:1',
            'tanggal_masuk' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($request) {
            SepatuMasuk::create([
                'id_sepatu' => $request->id_sepatu,
                'jumlah' => $request->jumlah,
                'tanggal_masuk' => $request->tanggal_masuk,
                'keterangan' => $request->keterangan,
            ]);

            Sepatu::findOrFail($request->id_sepatu)->increment('stok', $request->jumlah);
        });

        return redirect()->route('persediaan.masuk')->with('success', 'Transaksi masuk berhasil dicatat dan stok bertambah.');
    }

    public function keluar()
    {
        if ($redirect = $this->checkAuth()) {
            return $redirect;
        }

        $items = SepatuKeluar::with('sepatu')->orderByDesc('tanggal_keluar')->get();
        $sepatuList = Sepatu::orderBy('nama_sepatu')->get();

        return view('persediaan.keluar', compact('items', 'sepatuList'));
    }

    public function storeKeluar(Request $request)
    {
        if ($redirect = $this->checkAuth()) {
            return $redirect;
        }

        $request->validate([
            'id_sepatu' => 'required|exists:sepatu,id_sepatu',
            'jumlah' => 'required|integer|min:1',
            'tanggal_keluar' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $sepatu = Sepatu::findOrFail($request->id_sepatu);

        if ($sepatu->stok < $request->jumlah) {
            return back()->withErrors(['jumlah' => 'Stok tidak mencukupi untuk melakukan transaksi keluar. Stok saat ini: ' . $sepatu->stok])->withInput();
        }

        DB::transaction(function () use ($request, $sepatu) {
            SepatuKeluar::create([
                'id_sepatu' => $request->id_sepatu,
                'jumlah' => $request->jumlah,
                'tanggal_keluar' => $request->tanggal_keluar,
                'keterangan' => $request->keterangan,
            ]);

            $sepatu->decrement('stok', $request->jumlah);
        });

        return redirect()->route('persediaan.keluar')->with('success', 'Transaksi keluar berhasil dicatat dan stok berkurang.');
    }
}
