@extends('layouts.admin')

@section('content')
<h2>Pembelian bahan baku</h2>

@if($pemasok->isEmpty() || $bahan->isEmpty())
    <div class="flash err">Isi dulu data <a href="{{ route('admin.pemasok.index') }}">pemasok</a> dan <a href="{{ route('admin.stok.index') }}">bahan baku</a>.</div>
@else
    <div class="card mb">
        <form method="POST" action="{{ route('admin.pembelian.store') }}" class="filter" style="margin:0">
            @csrf
            <select name="pemasok_id" required>@foreach($pemasok as $p)<option value="{{ $p->id }}">{{ $p->nama }}</option>@endforeach</select>
            <select name="bahan_id" required>@foreach($bahan as $b)<option value="{{ $b->id }}">{{ $b->nama_bahan }} ({{ $b->satuan }})</option>@endforeach</select>
            <input type="number" step="0.01" min="0.01" name="jumlah" placeholder="Jumlah" required style="max-width:110px">
            <input type="number" min="0" name="harga" placeholder="Total harga (Rp)" required style="max-width:170px">
            <input type="date" name="tanggal" value="{{ now()->toDateString() }}" required style="max-width:160px">
            <button class="btn">Catat</button>
        </form>
        <p class="mu" style="margin:8px 0 0">Stok bahan otomatis bertambah dan pembelian tercatat sebagai pengeluaran.</p>
    </div>
@endif

<div class="card tbl">
    <table>
        <tr><th>Tanggal</th><th>Pemasok</th><th>Bahan</th><th>Jumlah</th><th>Harga</th></tr>
        @forelse($pembelian as $b)
            <tr>
                <td>{{ $b->tanggal->format('d M Y') }}</td><td>{{ $b->pemasok->nama }}</td>
                <td>{{ $b->bahan->nama_bahan }}</td><td>{{ $b->jumlah + 0 }} {{ $b->bahan->satuan }}</td>
                <td>Rp{{ number_format($b->harga, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="5">Belum ada pembelian.</td></tr>
        @endforelse
    </table>
</div>
{{ $pembelian->links('pagination::default') }}
@endsection