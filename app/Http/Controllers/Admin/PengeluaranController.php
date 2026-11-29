<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengeluaran;
use Illuminate\Http\Request;

class PengeluaranController extends Controller
{
    public function index()
    {
        return view('admin.pengeluaran.index', [
            'pengeluaran' => Pengeluaran::latest('tanggal')->latest('id')->paginate(10),
            'totalBulan'  => Pengeluaran::whereMonth('tanggal', now()->month)
                                ->whereYear('tanggal', now()->year)->sum('jumlah'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'keterangan' => 'required|string|max:255',
            'jumlah'     => 'required|integer|min:1',
            'tanggal'    => 'required|date',
        ]);
        Pengeluaran::create($data);

        return back()->with('sukses', 'Pengeluaran dicatat.');
    }

    public function destroy(Pengeluaran $pengeluaran)
    {
        $pengeluaran->delete();

        return back()->with('sukses', 'Pengeluaran dihapus.');
    }
}