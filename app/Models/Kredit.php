<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kredit extends Model
{
    protected $table = 'kredit';
    protected $primaryKey = 'Kode_kredit';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = true;

    protected $fillable = [
        'Kode_kredit',
        'KTP',
        'Kode_paket',
        'Tgl_kredit',
        'FotoKopi_KTP',
        'FotoKopi_slip_gaji',
        'Fotokopi_kk',
    ];

    public function pembeli()
    {
        return $this->belongsTo(Pembeli::class, 'KTP', 'KTP');
    }

    public function paket()
    {
        return $this->belongsTo(Paket::class, 'Kode_paket', 'Kode_paket');
    }

     public function mobil()
    {
        return $this->belongsTo(Mobil::class, 'Kode_mobil', 'Kode_mobil');
    }

    public function bayarCicilans()
    {
        return $this->hasMany(BayarCicilan::class, 'Kode_kredit', 'Kode_kredit');
    }
}
