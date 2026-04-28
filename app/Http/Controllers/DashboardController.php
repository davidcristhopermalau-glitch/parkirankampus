<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kendaraan;
use App\Models\Transaksi;
use App\Models\Pembayaran;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard
     */
    public function index()
    {
        return view('dashboard', [
            'kendaraan' => Kendaraan::count(),
            'parkir' => Transaksi::where('status', 'parkir')->count(),
            'uang' => Pembayaran::sum('total_bayar')
        ]);
    }
}