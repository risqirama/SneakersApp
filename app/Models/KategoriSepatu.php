<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriSepatu extends Model
{
    protected $table = 'kategori_sepatu';

    protected $primaryKey = 'id_kategori';

    protected $fillable = [
        'nama_kategori',
        'deskripsi'
    ];

    public $timestamps = false;

    public function sepatu()
    {
        return $this->hasMany(Sepatu::class, 'id_kategori', 'id_kategori');
    }
}
