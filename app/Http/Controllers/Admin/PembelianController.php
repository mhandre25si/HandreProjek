<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\Pemasok;
use App\Models\Pengeluaran;
use App\Models\PembelianBahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembelianController extends Controller
{
    public function index()
    {
        return view('admin.pembelian.index', [
            'pembelian' => PembelianBahan::with('pemasok', 'bahan')->latest('tanggal')->latest('id')->paginate(10),
            'pemasok'   => Pemasok::orderBy('nama')->get(),
            'bahan'     => BahanBaku::orderBy('nama_bahan')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pemasok_id' => 'required|exists:pemasok,id',
            'bahan_id'   => 'required|exists:bahan_baku,id',
            'jumlah'     => 'required|numeric|gt:0',
            'harga'      => 'required|integer|min:0',
            'tanggal'    => 'required|date',
        ]);

        DB::transaction(function () use ($data) {
            $beli  = PembelianBahan::create($data);
            $bahan = BahanBaku::find($data['bahan_id']);
            $bahan->increment('stok', $data['jumlah']);

            // Harga = total pembelian, dicatat otomatis sebagai pengeluaran
            Pengeluaran::create([
                'keterangan' => 'Pembelian ' . $bahan->nama_bahan . ' dari ' . $beli->pemasok->nama,
                'jumlah'     => $data['harga'],
                'tanggal'    => $data['tanggal'],
            ]);
        });

        return back()->with('sukses', 'Pembelian dicatat, stok bertambah, dan pengeluaran tercatat.');
    }
}