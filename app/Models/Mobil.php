<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mobil extends Model
{
    // use SoftDeletes;
    protected $table = 'mobil';
    protected $primaryKey = 'Kode_mobil';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = true;

    protected $fillable = [
        'Kode_mobil',
        'Merk',
        'Type',
        'Warna',
        'Harga_mobil',
        'Gambar',
    ];

    public function kredits()
    {
        // Karena schema di-migrate sehingga relasi antara kredit <-> mobil
        // sekarang lewat tabel paket_kredit (kredit -> Kode_paket -> paket_kredit -> Kode_mobil),
        // gunakan hasManyThrough untuk mencari kredit yang terkait dengan mobil ini.
        return $this->hasManyThrough(
            \App\Models\Kredit::class,
            \App\Models\Paket::class,
            'Kode_mobil', // FK on paket_kredit referencing mobil (paket_kredit.Kode_mobil)
            'Kode_paket', // FK on kredit referencing paket (kredit.Kode_paket)
            'Kode_mobil', // Local key on mobil table
            'Kode_paket'  // Local key on paket table
        );
    }

    public function beliCash()
    {
        return $this->hasMany(BeliCash::class, 'Kode_mobil', 'Kode_mobil');
    }
}
