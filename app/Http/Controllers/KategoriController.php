<?php

namespace App\Http\Controllers;

use App\Models\KategoriSepatu;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        if ($redirect = $this->checkAuth()) {
            return $redirect;
        }

        $kategori = KategoriSepatu::withCount('sepatu')
            ->orderBy('nama_kategori')
            ->get();

        return view('kategori.index', compact('kategori'));
    }

    public function create()
    {
        if ($redirect = $this->checkAuth()) {
            return $redirect;
        }

        return view('kategori.create');
    }

    public function store(Request $request)
    {
        if ($redirect = $this->checkAuth()) {
            return $redirect;
        }

        $data = $request->validate([
            'nama_kategori' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
        ]);

        KategoriSepatu::create($data);

        return redirect()->route('kategori.index');
    }

    public function edit($id)
    {
        if ($redirect = $this->checkAuth()) {
            return $redirect;
        }

        $item = KategoriSepatu::findOrFail($id);

        return view('kategori.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        if ($redirect = $this->checkAuth()) {
            return $redirect;
        }

        $item = KategoriSepatu::findOrFail($id);

        $data = $request->validate([
            'nama_kategori' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
        ]);

        $item->update($data);

        return redirect()->route('kategori.index');
    }

    public function destroy($id)
    {
        if ($redirect = $this->checkAuth()) {
            return $redirect;
        }

        $item = KategoriSepatu::findOrFail($id);

        // Delete related shoes and their transactions first to prevent foreign key constraint violations
        foreach ($item->sepatu as $sepatu) {
            \DB::table('sepatu_masuk')->where('id_sepatu', $sepatu->id_sepatu)->delete();
            \DB::table('sepatu_keluar')->where('id_sepatu', $sepatu->id_sepatu)->delete();
            $sepatu->delete();
        }

        $item->delete();

        return redirect()->route('kategori.index');
    }
}
