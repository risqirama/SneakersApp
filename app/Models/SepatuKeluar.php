<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SepatuKeluar extends Model
{
    protected $table = 'sepatu_keluar';

    protected $primaryKey = 'id_keluar';

    protected $fillable = [
        'id_sepatu',
        'jumlah',
        'tanggal_keluar',
        'keterangan'
    ];

    public $timestamps = false;

    public function sepatu()
    {
        return $this->belongsTo(Sepatu::class, 'id_sepatu', 'id_sepatu');
    }
}
