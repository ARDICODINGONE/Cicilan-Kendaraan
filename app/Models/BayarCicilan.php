<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BayarCicilan extends Model
{
    protected $table = 'bayar_cicilan';
    protected $primaryKey = 'Kode_cicilan';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = true;

    protected $fillable = [
        'Kode_cicilan',
        'Kode_kredit',
        'Cicilan_ke',
        'Cicilan_sisa_ke',
        'Cicilan_sisa_harga',
        'Tgl_cicilan',
        'Jumlah_cicilan',
        'Denda',
    ];

    public function kredit()
    {
        return $this->belongsTo(Kredit::class, 'Kode_kredit', 'Kode_kredit');
    }
}
