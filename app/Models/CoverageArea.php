<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CoverageArea extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'latitude',
        'longitude',
        'desa_kelurahan_id',
        'kecamatan_id',
        'kabupaten_kota_id',
        'rt',
        'rw',
    ];
    // Relasi ke Kabupaten/Kota
    public function kabupatenKota()
    {
        return $this->belongsTo(KabupatenKota::class, 'kabupaten_kota_id');
    }

    // Relasi ke Kecamatan
    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class, 'kecamatan_id');
    }

    // Relasi ke Desa/Kelurahan
    public function desaKelurahan()
    {
        return $this->belongsTo(DesaKelurahan::class, 'desa_kelurahan_id');
    }
}
