<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SepatuMasuk extends Model
{
    protected $table = 'sepatu_masuk';

    protected $primaryKey = 'id_masuk';

    protected $fillable = [
        'id_sepatu',
        'jumlah',
        'tanggal_masuk',
        'keterangan'
    ];

    public $timestamps = false;

    public function sepatu()
    {
        return $this->belongsTo(Sepatu::class, 'id_sepatu', 'id_sepatu');
    }
}
