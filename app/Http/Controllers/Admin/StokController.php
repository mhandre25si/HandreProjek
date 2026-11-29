<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use Illuminate\Http\Request;

class StokController extends Controller
{
    public function index()
    {
        return view('admin.stok.index', ['bahan' => BahanBaku::orderBy('nama_bahan')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_bahan'   => 'required|string|max:255',
            'satuan'       => 'required|string|max:20',
            'stok'         => 'required|numeric|min:0',
            'stok_minimum' => 'required|numeric|min:0',
        ]);
        BahanBaku::create($data);

        return back()->with('sukses', 'Bahan baku ditambahkan.');
    }

    // Barang masuk dan keluar (F-11)
    public function gerak(Request $request)
    {
        $data = $request->validate([
            'bahan_id' => 'required|exists:bahan_baku,id',
            'jumlah'   => 'required|numeric|gt:0',
            'aksi'     => 'required|in:masuk,keluar',
        ]);

        $bahan = BahanBaku::findOrFail($data['bahan_id']);

        if ($data['aksi'] === 'keluar') {
            if ($data['jumlah'] > $bahan->stok) {
                return back()->withErrors(['jumlah' => 'Stok ' . $bahan->nama_bahan . ' tidak cukup.']);
            }
            $bahan->decrement('stok', $data['jumlah']);
        } else {
            $bahan->increment('stok', $data['jumlah']);
        }

        return back()->with('sukses', 'Barang ' . $data['aksi'] . ' dicatat untuk ' . $bahan->nama_bahan . '.');
    }

    public function destroy(BahanBaku $bahan)
    {
        if ($bahan->pembelian()->exists()) {
            return back()->withErrors(['bahan' => 'Bahan sudah punya riwayat pembelian, tidak bisa dihapus.']);
        }
        $bahan->delete();

        return back()->with('sukses', 'Bahan baku dihapus.');
    }
}