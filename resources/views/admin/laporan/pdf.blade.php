<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan {{ $label }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h1 { font-size: 16px; margin: 0 0 2px; }
        h2 { font-size: 13px; margin: 18px 0 6px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 4px 6px; text-align: left; }
        th { background: #e6eee9; }
        .r { text-align: right; }
        .sum td { border: 0; padding: 2px 0; font-size: 12px; }
    </style>
</head>
<body>
    <h1>Laporan {{ ucfirst($periode) }} - Dapur Bunda Catering</h1>
    <div>Periode: {{ $label }}</div>

    <h2>Ringkasan</h2>
    <table class="sum">
        <tr><td style="width:160px">Pendapatan</td><td>Rp{{ number_format($pendapatan, 0, ',', '.') }}</td></tr>
        <tr><td>Pengeluaran</td><td>Rp{{ number_format($totalKeluar, 0, ',', '.') }}</td></tr>
        <tr><td><b>Laba bersih</b></td><td><b>Rp{{ number_format($laba, 0, ',', '.') }}</b></td></tr>
    </table>

    <h2>Penjualan per menu</h2>
    <table>
        <tr><th>Menu</th><th>Porsi</th><th class="r">Omzet</th></tr>
        @forelse($terjual as $t)
            <tr><td>{{ $t['menu'] }}</td><td>{{ $t['jumlah'] }}</td><td class="r">Rp{{ number_format($t['omzet'], 0, ',', '.') }}</td></tr>
        @empty
            <tr><td colspan="3">Tidak ada penjualan.</td></tr>
        @endforelse
    </table>

    <h2>Daftar pesanan</h2>
    <table>
        <tr><th>No</th><th>Tanggal</th><th>Pelanggan</th><th class="r">Total</th></tr>
        @forelse($pesanan as $p)
            <tr>
                <td>#{{ str_pad($p->id, 3, '0', STR_PAD_LEFT) }}</td>
                <td>{{ $p->tanggal_pesan->format('d/m/Y') }}</td>
                <td>{{ $p->pelanggan->user->name }}</td>
                <td class="r">Rp{{ number_format($p->total, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="4">Belum ada pesanan.</td></tr>
        @endforelse
    </table>

    <h2>Pengeluaran</h2>
    <table>
        <tr><th>Tanggal</th><th>Keterangan</th><th class="r">Jumlah</th></tr>
        @forelse($pengeluaran as $x)
            <tr><td>{{ $x->tanggal->format('d/m/Y') }}</td><td>{{ $x->keterangan }}</td><td class="r">Rp{{ number_format($x->jumlah, 0, ',', '.') }}</td></tr>
        @empty
            <tr><td colspan="3">Tidak ada pengeluaran.</td></tr>
        @endforelse
    </table>

    <h2>Stok bahan baku (saat ini)</h2>
    <table>
        <tr><th>Bahan</th><th>Stok</th><th>Minimum</th><th>Kondisi</th></tr>
        @foreach($stok as $s)
            <tr><td>{{ $s->nama_bahan }}</td><td>{{ $s->stok + 0 }} {{ $s->satuan }}</td><td>{{ $s->stok_minimum + 0 }}</td><td>{{ $s->stok < $s->stok_minimum ? 'Menipis' : 'Aman' }}</td></tr>
        @endforeach
    </table>

    <p style="margin-top:16px;color:#666">Dicetak {{ now()->format('d/m/Y H:i') }}</p>
</body>
</html>