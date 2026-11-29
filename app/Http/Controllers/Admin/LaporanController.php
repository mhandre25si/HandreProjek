<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\Pengeluaran;
use App\Models\Pesanan;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    private function data(Request $request): array
    {
        $periode = in_array($request->periode, ['harian', 'bulanan', 'tahunan']) ? $request->periode : 'bulanan';
        $tgl = Carbon::parse($request->tanggal ?: now()->toDateString())->locale('id');

        [$dari, $sampai, $label] = match ($periode) {
            'harian'  => [$tgl->copy()->startOfDay(), $tgl->copy()->endOfDay(), $tgl->translatedFormat('d F Y')],
            'tahunan' => [$tgl->copy()->startOfYear(), $tgl->copy()->endOfYear(), 'Tahun ' . $tgl->year],
            default   => [$tgl->copy()->startOfMonth(), $tgl->copy()->endOfMonth(), $tgl->translatedFormat('F Y')],
        };

        $d1 = $dari->toDateString();
        $d2 = $sampai->toDateString();

        // Penjualan = pesanan yang pembayarannya sudah diverifikasi dan tidak dibatalkan
        $pesanan = Pesanan::with('pelanggan.user', 'detail.menu')
            ->whereBetween('tanggal_pesan', [$d1, $d2])
            ->where('status', '!=', 'batal')
            ->whereHas('pembayaran', fn ($q) => $q->where('status_verifikasi', 'terverifikasi'))
            ->orderBy('tanggal_pesan')
            ->get();

        $terjual = $pesanan->pluck('detail')->flatten(1)->groupBy('menu_id')->map(fn ($g) => [
            'menu'   => $g->first()->menu->nama_menu,
            'jumlah' => $g->sum('jumlah'),
            'omzet'  => $g->sum('subtotal'),
        ])->sortByDesc('jumlah')->values();

        $pengeluaran = Pengeluaran::whereBetween('tanggal', [$d1, $d2])->orderBy('tanggal')->get();

        $pendapatan = $pesanan->sum('total');
        $totalKeluar = $pengeluaran->sum('jumlah');

        return [
            'periode'     => $periode,
            'label'       => $label,
            'tanggal'     => $tgl->toDateString(),
            'pesanan'     => $pesanan,
            'terjual'     => $terjual,
            'pengeluaran' => $pengeluaran,
            'pendapatan'  => $pendapatan,
            'totalKeluar' => $totalKeluar,
            'laba'        => $pendapatan - $totalKeluar,
            'stok'        => BahanBaku::orderBy('nama_bahan')->get(),
        ];
    }

    public function index(Request $request)
    {
        return view('admin.laporan.index', $this->data($request));
    }

    public function pdf(Request $request)
    {
        $d = $this->data($request);

        return Pdf::loadView('admin.laporan.pdf', $d)
            ->setPaper('a4')
            ->download('laporan-' . $d['periode'] . '-' . $d['tanggal'] . '.pdf');
    }

    public function csv(Request $request)
    {
        $d = $this->data($request);

        return response()->streamDownload(function () use ($d) {
            $o = fopen('php://output', 'w');
            fwrite($o, "\xEF\xBB\xBF"); // agar Excel membaca UTF-8
            $w = fn (array $baris) => fputcsv($o, $baris, ';', '"', '\\');

            $w(['LAPORAN ' . strtoupper($d['periode']), $d['label']]);
            $w([]);
            $w(['RINGKASAN']);
            $w(['Pendapatan', $d['pendapatan']]);
            $w(['Pengeluaran', $d['totalKeluar']]);
            $w(['Laba bersih', $d['laba']]);
            $w([]);
            $w(['PENJUALAN']);
            $w(['No', 'Tanggal', 'Pelanggan', 'Total']);
            foreach ($d['pesanan'] as $p) {
                $w(['#' . str_pad($p->id, 3, '0', STR_PAD_LEFT), $p->tanggal_pesan->format('d/m/Y'), $p->pelanggan->user->name, $p->total]);
            }
            $w([]);
            $w(['MENU TERJUAL']);
            $w(['Menu', 'Porsi', 'Omzet']);
            foreach ($d['terjual'] as $t) {
                $w([$t['menu'], $t['jumlah'], $t['omzet']]);
            }
            $w([]);
            $w(['PENGELUARAN']);
            $w(['Tanggal', 'Keterangan', 'Jumlah']);
            foreach ($d['pengeluaran'] as $x) {
                $w([$x->tanggal->format('d/m/Y'), $x->keterangan, $x->jumlah]);
            }
            $w([]);
            $w(['STOK BAHAN BAKU (saat ini)']);
            $w(['Bahan', 'Stok', 'Satuan', 'Minimum']);
            foreach ($d['stok'] as $s) {
                $w([$s->nama_bahan, $s->stok + 0, $s->satuan, $s->stok_minimum + 0]);
            }

            fclose($o);
        }, 'laporan-' . $d['periode'] . '-' . $d['tanggal'] . '.csv');
    }
}