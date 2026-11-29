@extends('layouts.admin')

@section('content')
<h2>Pengeluaran operasional</h2>

<div class="stats">
    <div class="card stat"><span class="mu">Total bulan ini</span><b>Rp{{ number_format($totalBulan, 0, ',', '.') }}</b></div>
</div>

<div class="card mb">
    <form method="POST" action="{{ route('admin.pengeluaran.store') }}" class="filter" style="margin:0">
        @csrf
        <input name="keterangan" placeholder="Keterangan (listrik, gas, gaji)" required style="flex:2">
        <input type="number" min="1" name="jumlah" placeholder="Jumlah (Rp)" required style="max-width:170px">
        <input type="date" name="tanggal" value="{{ now()->toDateString() }}" required style="max-width:160px">
        <button class="btn">Catat</button>
    </form>
</div>

<div class="card tbl">
    <table>
        <tr><th>Tanggal</th><th>Keterangan</th><th>Jumlah</th><th></th></tr>
        @forelse($pengeluaran as $p)
            <tr>
                <td>{{ $p->tanggal->format('d M Y') }}</td><td>{{ $p->keterangan }}</td>
                <td>Rp{{ number_format($p->jumlah, 0, ',', '.') }}</td>
                <td><form method="POST" action="{{ route('admin.pengeluaran.destroy', $p) }}" onsubmit="return confirm('Hapus catatan ini?')">
                    @csrf @method('DELETE')<button class="btn red sm">Hapus</button></form></td>
            </tr>
        @empty
            <tr><td colspan="4">Belum ada pengeluaran.</td></tr>
        @endforelse
    </table>
</div>
{{ $pengeluaran->links('pagination::default') }}
@endsection
