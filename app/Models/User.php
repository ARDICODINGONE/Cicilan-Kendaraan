<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
    {
        use HasFactory, Notifiable;

        protected $table = 'petugas';    
    protected $fillable = [
        'name',
        'email',
        'password',
        'hak_akses',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->hak_akses === 'admin';
    }
    public function isPetugas(): bool
    {
        return $this->hak_akses === 'petugas';
    }
}
