<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Transaksi;

class Pembayaran extends Model
{
    use HasFactory;

    /**
     * Field yang boleh diisi
     */
    protected $fillable = [
        'transaksi_id',
        'durasi',
        'total_bayar',
        'metode',
        'status',
    ];

    /**
     * RELASI: Pembayaran milik 1 Transaksi
     */
    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class);
    }
}