<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KategoriSepatu;
use Illuminate\Support\Facades\Schema;

class CategorySeeder extends Seeder
{
    public function run()
    {
        Schema::disableForeignKeyConstraints();
        KategoriSepatu::truncate();
        Schema::enableForeignKeyConstraints();

        KategoriSepatu::insert([
            ['nama_kategori' => 'Nike', 'deskripsi' => 'Brand sneakers legendaris dari Amerika Serikat dengan lini Air Max, Jordan, dll.'],
            ['nama_kategori' => 'Adidas', 'deskripsi' => 'Brand sneakers asal Jerman yang terkenal dengan Samba, Stan Smith, Superstar, dll.'],
            ['nama_kategori' => 'Puma', 'deskripsi' => 'Brand sneakers olahraga asal Jerman yang memadukan performa dengan lifestyle.'],
            ['nama_kategori' => 'New Balance', 'deskripsi' => 'Brand sneakers premium yang terkenal dengan kenyamanan dan model retro modern.'],
            ['nama_kategori' => 'Vans', 'deskripsi' => 'Brand skate shoe legendaris dengan seri Old Skool, Authentic, Slip-on, dll.'],
            ['nama_kategori' => 'Converse', 'deskripsi' => 'Brand klasik yang mempopulerkan sepatu kanvas Chuck Taylor All Star.'],
        ]);
    }
}
