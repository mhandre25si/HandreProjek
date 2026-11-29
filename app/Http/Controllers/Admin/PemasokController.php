<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemasok;
use Illuminate\Http\Request;

class PemasokController extends Controller
{
    public function index()
    {
        return view('admin.pemasok.index', ['pemasok' => Pemasok::orderBy('nama')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'   => 'required|string|max:255',
            'kontak' => 'nullable|string|max:100',
            'alamat' => 'nullable|string',
        ]);
        Pemasok::create($data);

        return back()->with('sukses', 'Pemasok ditambahkan.');
    }

    public function destroy(Pemasok $pemasok)
    {
        if ($pemasok->pembelian()->exists()) {
            return back()->withErrors(['pemasok' => 'Pemasok sudah punya riwayat pembelian, tidak bisa dihapus.']);
        }
        $pemasok->delete();

        return back()->with('sukses', 'Pemasok dihapus.');
    }
}