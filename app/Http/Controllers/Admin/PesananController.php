<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $pesanan = Pesanan::with('pelanggan.user', 'pembayaran')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->bayar, fn ($q, $b) => $q->whereHas('pembayaran', fn ($x) => $x->where('status_verifikasi', $b)))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pesanan.index', compact('pesanan'));
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load('detail.menu', 'pembayaran', 'pelanggan.user');

        return view('admin.pesanan.show', compact('pesanan'));
    }

    public function status(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate(['status' => 'required|in:baru,diproses,dikirim,selesai,batal']);
        $pesanan->update($data);

        return back()->with('sukses', 'Status pesanan diperbarui.');
    }

    public function verifikasi(Request $request, Pesanan $pesanan)
    {
        $request->validate(['aksi' => 'required|in:terima,tolak']);

        $bayar = $pesanan->pembayaran;
        abort_unless($bayar && $bayar->status_verifikasi === 'menunggu', 422);

        if ($request->aksi === 'terima') {
            $bayar->update(['status_verifikasi' => 'terverifikasi']);
            if ($pesanan->status === 'baru') {
                $pesanan->update(['status' => 'diproses']);
            }
            $pesan = 'Pembayaran diverifikasi. Pesanan masuk ke tahap diproses.';
        } else {
            $bayar->update(['status_verifikasi' => 'ditolak']);
            $pesan = 'Pembayaran ditolak. Pelanggan dapat mengunggah ulang bukti.';
        }

        return back()->with('sukses', $pesan);
    }
}