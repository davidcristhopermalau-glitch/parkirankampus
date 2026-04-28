<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Kendaraan;
use App\Models\Pembayaran;

class Transaksi extends Model
{
    use HasFactory;

    /**
     * Field yang boleh diisi
     */
    protected $fillable = [
        'kendaraan_id',
        'waktu_masuk',
        'waktu_keluar',
        'status',
    ];

    /**
     * RELASI: Transaksi milik 1 Kendaraan
     */
    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class);
    }

    /**
     * RELASI: Transaksi punya 1 Pembayaran
     */
    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }
}