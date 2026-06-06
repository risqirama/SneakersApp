<?php

namespace App\Http\Controllers;

use App\Models\KategoriSepatu;
use App\Models\Sepatu;
use Illuminate\Http\Request;


class SepatuController extends Controller
{
    public function index()
    {
        if ($redirect = $this->checkAuth()) {
            return $redirect;
        }

        $sepatu = Sepatu::with('kategori')
            ->orderBy('nama_sepatu')
            ->get();

        $kategori = KategoriSepatu::orderBy('nama_kategori')->get();

        return view('sepatu.index', compact('sepatu', 'kategori'));
    }

    public function create()
    {
        if ($redirect = $this->checkAuth()) {
            return $redirect;
        }

        $kategori = KategoriSepatu::orderBy('nama_kategori')->get();

        return view('sepatu.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        if ($redirect = $this->checkAuth()) {
            return $redirect;
        }

        $data = $request->validate([
            'id_kategori' => 'required|exists:kategori_sepatu,id_kategori',
            'nama_sepatu' => 'required|string|max:255',
            'merk' => 'required|string|max:150',
            'ukuran' => 'required|string|max:50',
            'warna' => 'nullable|string|max:100',
            'harga' => 'required|numeric',
            'stok' => 'nullable|integer',
            'foto' => 'nullable|string|max:255',
        ]);

        $data['stok'] = $data['stok'] ?? 0;

        Sepatu::create($data);

        return redirect()->route('sepatu.index');
    }

    public function edit($id)
    {
        if ($redirect = $this->checkAuth()) {
            return $redirect;
        }

        $item = Sepatu::findOrFail($id);
        $kategori = KategoriSepatu::orderBy('nama_kategori')->get();

        return view('sepatu.edit', compact('item', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        if ($redirect = $this->checkAuth()) {
            return $redirect;
        }

        $item = Sepatu::findOrFail($id);

        $data = $request->validate([
            'id_kategori' => 'required|exists:kategori_sepatu,id_kategori',
            'nama_sepatu' => 'required|string|max:255',
            'merk' => 'required|string|max:150',
            'ukuran' => 'required|string|max:50',
            'warna' => 'nullable|string|max:100',
            'harga' => 'required|numeric',
            'stok' => 'nullable|integer',
            'foto' => 'nullable|string|max:255',
        ]);

        $data['stok'] = $data['stok'] ?? 0;

        $item->update($data);

        return redirect()->route('sepatu.index');
    }

    public function destroy($id)
    {
        if ($redirect = $this->checkAuth()) {
            return $redirect;
        }

        $item = Sepatu::findOrFail($id);

        // Delete related transactions first to prevent foreign key constraint violations
        \DB::table('sepatu_masuk')->where('id_sepatu', $item->id_sepatu)->delete();
        \DB::table('sepatu_keluar')->where('id_sepatu', $item->id_sepatu)->delete();

        $item->delete();

        return redirect()->route('sepatu.index');
    }
}
