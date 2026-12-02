<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatPersalinanPasien extends Model
{
    protected $table = 'riwayat_persalinan_pasien';
    protected $primaryKey = 'no_rkm_medis';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $guarded = [];

    public function pasien()
    {
        return $this->belongsTo(Pasien::class, 'no_rkm_medis', 'no_rkm_medis');
    }
}
