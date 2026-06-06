<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SepatuMasuk;
use App\Models\SepatuKeluar;
use App\Models\Sepatu;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;

class TransactionSeeder extends Seeder
{
    public function run()
    {
        Schema::disableForeignKeyConstraints();
        SepatuMasuk::truncate();
        SepatuKeluar::truncate();
        Schema::enableForeignKeyConstraints();

        $nike = Sepatu::where('nama_sepatu', 'Nike Air Max 90')->first();
        $adidas = Sepatu::where('nama_sepatu', 'Adidas Superstar')->first();

        if ($nike) {
            SepatuMasuk::insert([
                [
                    'id_sepatu' => $nike->id_sepatu,
                    'jumlah' => 10,
                    'tanggal_masuk' => Carbon::now()->subDays(5)->toDateString(),
                    'keterangan' => 'Restock dari pemasok',
                ],
                [
                    'id_sepatu' => $nike->id_sepatu,
                    'jumlah' => 15,
                    'tanggal_masuk' => Carbon::now()->subDays(2)->toDateString(),
                    'keterangan' => 'Pemasukan restok akhir bulan',
                ],
            ]);

            SepatuKeluar::insert([
                [
                    'id_sepatu' => $nike->id_sepatu,
                    'jumlah' => 2,
                    'tanggal_keluar' => Carbon::now()->subDays(3)->toDateString(),
                    'keterangan' => 'Penjualan offline store',
                ],
                [
                    'id_sepatu' => $nike->id_sepatu,
                    'jumlah' => 3,
                    'tanggal_keluar' => Carbon::now()->subDays(1)->toDateString(),
                    'keterangan' => 'Penjualan Shopee',
                ],
            ]);
        }

        if ($adidas) {
            SepatuMasuk::insert([
                [
                    'id_sepatu' => $adidas->id_sepatu,
                    'jumlah' => 50,
                    'tanggal_masuk' => Carbon::now()->subDays(4)->toDateString(),
                    'keterangan' => 'Import batch 1',
                ],
            ]);

            SepatuKeluar::insert([
                [
                    'id_sepatu' => $adidas->id_sepatu,
                    'jumlah' => 10,
                    'tanggal_keluar' => Carbon::now()->subDays(2)->toDateString(),
                    'keterangan' => 'Penjualan Tokopedia',
                ],
            ]);
        }
    }
}
