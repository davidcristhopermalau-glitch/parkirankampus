<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;
use App\Models\Transaksi;

class Kendaraan extends Model
{
    use HasFactory;

    /**
     * Field yang boleh diisi
     */
    protected $fillable = [
        'user_id',
        'plat_nomor',
        'jenis',
        'merk',
        'warna',
    ];

    /**
     * RELASI: Kendaraan milik 1 User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * RELASI: Kendaraan punya banyak Transaksi
     */
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }
}