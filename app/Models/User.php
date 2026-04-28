<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Kendaraan;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Field yang boleh diisi (mass assignment)
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',     // tambahan dari soal
        'no_hp',    // tambahan dari soal
    ];

    /**
     * Field yang disembunyikan
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting data
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * RELASI: 1 User punya banyak Kendaraan
     */
    public function kendaraans()
    {
        return $this->hasMany(Kendaraan::class);
    }

    /**
     * Helper: cek role admin
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Helper: cek role mahasiswa
     */
    public function isMahasiswa()
    {
        return $this->role === 'mahasiswa';
    }
}