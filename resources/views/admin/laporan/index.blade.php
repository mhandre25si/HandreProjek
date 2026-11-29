@extends('layouts.admin')

@section('content')
<h2>Laporan</h2>

<form method="GET" class="filter">
    <select name="periode">
        @foreach(['harian' => 'Harian', 'bulanan' => 'Bulanan', 'tahunan' => 'Tahunan'] as $k => $v)
            <option value="{{ $k }}" @selected($periode === $k)>{{ $v }}</option>
        @endforeach
    </select>
    <input type="date" name="tanggal" value="{{ $tanggal }}" style="max-width:170px">
    <button class="btn">Tampilkan</button>
    <a class="btn out" href="{{ route('admin.laporan.pdf', ['periode' => $periode, 'tanggal' => $tanggal]) }}">Unduh PDF</a>
    <a class="btn out" href="{{ route('admin.laporan.csv', ['periode' => $periode, 'tanggal' => $tanggal]) }}">Unduh Excel</a>
</form>

<p class="mu">Periode: <b>{{ $label }}</b>. Penjualan dihitung dari pesanan yang pembayarannya sudah diverifikasi.</p>

<div class="stats">
    <div class="card stat"><span class="mu">Pendapatan</span><b>Rp{{ number_format($pendapatan, 0, ',', '.') }}</b></div>
    <div class="card stat"><span class="mu">Pengeluaran</span><b>Rp{{ number_format($totalKeluar, 0, ',', '.') }}</b></div>
    <div class="card stat"><span class="mu">Laba bersih</span><b style="color:{{ $laba < 0 ? '#d9532b' : '#0f6b46' }}">Rp{{ number_format($laba, 0, ',', '.') }}</b></div>
    <div class="card stat"><span class="mu">Jumlah pesanan</span><b>{{ $pesanan->count() }}</b></div>
</div>

<div class="card tbl mb">
    <b>Penjualan per menu</b>
    <table>
        <tr><th>Menu</th><th>Porsi</th><th>Omzet</th></tr>
        @forelse($terjual as $t)
            <tr><td>{{ $t['menu'] }}</td><td>{{ $t['jumlah'] }}</td><td>Rp{{ number_format($t['omzet'], 0, ',', '.') }}</td></tr>
        @empty
            <tr><td colspan="3">Tidak ada penjualan pada periode ini.</td></tr>
        @endforelse
    </table>
</div>

<div class="card tbl mb">
    <b>Daftar pesanan</b>
    <table>
        <tr><th>No</th><th>Tanggal</th><th>Pelanggan</th><th>Total</th></tr>
        @forelse($pesanan as $p)
            <tr>
                <td>#{{ str_pad($p->id, 3, '0', STR_PAD_LEFT) }}</td>
                <td>{{ $p->tanggal_pesan->format('d M Y') }}</td>
                <td>{{ $p->pelanggan->user->name }}</td>
                <td>Rp{{ number_format($p->total, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="4">Belum ada pesanan.</td></tr>
        @endforelse
    </table>
</div>

<div class="card tbl mb">
    <b>Pengeluaran</b>
    <table>
        <tr><th>Tanggal</th><th>Keterangan</th><th>Jumlah</th></tr>
        @forelse($pengeluaran as $x)
            <tr><td>{{ $x->tanggal->format('d M Y') }}</td><td>{{ $x->keterangan }}</td><td>Rp{{ number_format($x->jumlah, 0, ',', '.') }}</td></tr>
        @empty
            <tr><td colspan="3">Tidak ada pengeluaran pada periode ini.</td></tr>
        @endforelse
    </table>
</div>

<div class="card tbl">
    <b>Stok bahan baku (saat ini)</b>
    <table>
        <tr><th>Bahan</th><th>Stok</th><th>Minimum</th><th>Kondisi</th></tr>
        @foreach($stok as $s)
            <tr>
                <td>{{ $s->nama_bahan }}</td><td>{{ $s->stok + 0 }} {{ $s->satuan }}</td><td>{{ $s->stok_minimum + 0 }}</td>
                <td>{{ $s->stok < $s->stok_minimum ? 'Menipis' : 'Aman' }}</td>
            </tr>
        @endforeach
    </table>
</div>
@endsection