<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\DetailPesanan;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $pendapatan = Pesanan::where('status', '!=', 'batal')
            ->whereHas('pembayaran', fn ($q) => $q->where('status_verifikasi', 'terverifikasi'))
            ->sum('total');

        $terlaris = DetailPesanan::select('menu_id', DB::raw('SUM(jumlah) as terjual'))
            ->groupBy('menu_id')
            ->orderByDesc('terjual')
            ->with('menu')
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'totalPesanan' => Pesanan::count(),
            'pendapatan'   => $pendapatan,
            'menunggu'     => Pembayaran::where('status_verifikasi', 'menunggu')->count(),
            'terlaris'     => $terlaris,
            'stokMenipis'  => BahanBaku::menipis()->get(),
            'terbaru'      => Pesanan::with('pelanggan.user')->latest()->take(5)->get(),
        ]);
    }
}