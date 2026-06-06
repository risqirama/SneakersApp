<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sepatu extends Model
{
    protected $table = 'sepatu';

    protected $primaryKey = 'id_sepatu';

    protected $fillable = [
        'id_kategori',
        'nama_sepatu',
        'merk',
        'ukuran',
        'warna',
        'harga',
        'stok',
        'foto'
    ];

    public $timestamps = false;

    public function kategori()
    {
        return $this->belongsTo(KategoriSepatu::class, 'id_kategori', 'id_kategori');
    }
}