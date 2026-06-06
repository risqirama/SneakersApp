<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sepatu;
use App\Models\KategoriSepatu;
use Illuminate\Support\Facades\Schema;

class ShoeSeeder extends Seeder
{
    public function run()
    {
        Schema::disableForeignKeyConstraints();
        Sepatu::truncate();
        Schema::enableForeignKeyConstraints();

        $nike = KategoriSepatu::where('nama_kategori', 'Nike')->first();
        $adidas = KategoriSepatu::where('nama_kategori', 'Adidas')->first();
        $puma = KategoriSepatu::where('nama_kategori', 'Puma')->first();
        $newbalance = KategoriSepatu::where('nama_kategori', 'New Balance')->first();
        $vans = KategoriSepatu::where('nama_kategori', 'Vans')->first();
        $converse = KategoriSepatu::where('nama_kategori', 'Converse')->first();

        Sepatu::insert([
            [
                'id_kategori' => $nike->id_kategori ?? 1,
                'nama_sepatu' => 'Nike Air Max 90',
                'merk' => 'Nike',
                'ukuran' => '42',
                'warna' => 'Putih',
                'harga' => 1200000,
                'stok' => 20,
                'foto' => null,
            ],
            [
                'id_kategori' => $nike->id_kategori ?? 1,
                'nama_sepatu' => 'Nike Air Jordan 1 Retro',
                'merk' => 'Nike',
                'ukuran' => '43',
                'warna' => 'Merah Hitam',
                'harga' => 2500000,
                'stok' => 15,
                'foto' => null,
            ],
            [
                'id_kategori' => $adidas->id_kategori ?? 2,
                'nama_sepatu' => 'Adidas Superstar',
                'merk' => 'Adidas',
                'ukuran' => '41',
                'warna' => 'Hitam',
                'harga' => 900000,
                'stok' => 100,
                'foto' => null,
            ],
            [
                'id_kategori' => $adidas->id_kategori ?? 2,
                'nama_sepatu' => 'Adidas Samba OG',
                'merk' => 'Adidas',
                'ukuran' => '41',
                'warna' => 'Putih',
                'harga' => 1999000,
                'stok' => 12,
                'foto' => null,
            ],
            [
                'id_kategori' => $converse->id_kategori ?? 6,
                'nama_sepatu' => 'Converse Chuck Taylor 70s',
                'merk' => 'Converse',
                'ukuran' => '42',
                'warna' => 'Hitam Putih',
                'harga' => 850000,
                'stok' => 30,
                'foto' => null,
            ],
            [
                'id_kategori' => $newbalance->id_kategori ?? 4,
                'nama_sepatu' => 'New Balance 550 Green',
                'merk' => 'New Balance',
                'ukuran' => '42',
                'warna' => 'Hijau Putih',
                'harga' => 1800000,
                'stok' => 18,
                'foto' => null,
            ],
            [
                'id_kategori' => $vans->id_kategori ?? 5,
                'nama_sepatu' => 'Vans Old Skool Black White',
                'merk' => 'Vans',
                'ukuran' => '40',
                'warna' => 'Hitam Putih',
                'harga' => 999000,
                'stok' => 25,
                'foto' => null,
            ],
            [
                'id_kategori' => $puma->id_kategori ?? 3,
                'nama_sepatu' => 'Puma Palermo Leather',
                'merk' => 'Puma',
                'ukuran' => '41',
                'warna' => 'Biru Putih',
                'harga' => 1499000,
                'stok' => 10,
                'foto' => null,
            ],
        ]);
    }
}
