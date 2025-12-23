<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pembeli extends Model
{
    // use SoftDeletes;
    protected $table = 'pembeli';
    protected $primaryKey = 'KTP';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = true;

    protected $fillable = [
        'KTP',
        'Nama_pembeli',
        'Alamat_pembeli',
        'Telp_pembeli',
    ];

    public function kredits()
    {
        return $this->hasMany(Kredit::class, 'KTP', 'KTP');
    }

    public function beliCash()
    {
        return $this->hasMany(BeliCash::class, 'KTP', 'KTP');
    }
}
