<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenandaanAreaOperasi extends Model
{
    protected $table = 'penandaan_area_operasi';
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = true;

    protected $guarded = ['id'];

    protected $casts = [
        'tanggal' => 'datetime',
    ];

    public function regPeriksa()
    {
        return $this->belongsTo(RegPeriksa::class, 'no_rawat', 'no_rawat');
    }

    public function dokter()
    {
        return $this->belongsTo(Dokter::class, 'kd_dokter', 'kd_dokter');
    }

    public function petugas()
    {
        return $this->belongsTo(Pegawai::class, 'nip', 'nik');
    }
}
