@extends('layouts.admin')

@section('content')
<h2>Ringkasan usaha</h2>
<div class="stats">
    <div class="card stat"><span class="mu">Total pesanan</span><b>{{ $totalPesanan }}</b></div>
    <div class="card stat"><span class="mu">Pendapatan terverifikasi</span><b>Rp{{ number_format($pendapatan, 0, ',', '.') }}</b></div>
    <a href="{{ route('admin.pesanan.index', ['bayar' => 'menunggu']) }}" class="card stat item"><span class="mu">Menunggu verifikasi</span><b>{{ $menunggu }}</b></a>
</div>

<div class="two">
    <div class="card">
        <b>Menu terlaris (porsi)</b>
        @php $maks = $terlaris->max('terjual') ?: 1; @endphp
        @forelse($terlaris as $t)
            <div style="margin-top:10px">
                <div class="row"><span>{{ $t->menu->nama_menu }}</span><b>{{ $t->terjual }}</b></div>
                <div class="meter"><i style="width: {{ $t->terjual / $maks * 100 }}%"></i></div>
            </div>
        @empty
            <p class="mu">Belum ada penjualan.</p>
        @endforelse
    </div>

    <div class="card">
        <b>Stok menipis</b>
        @forelse($stokMenipis as $s)
            <div class="row" style="margin-top:8px"><span>{{ $s->nama_bahan }}</span>
                <span style="color:#d9532b">sisa {{ $s->stok + 0 }} {{ $s->satuan }} (min {{ $s->stok_minimum + 0 }})</span></div>
        @empty
            <p class="mu">Semua stok aman.</p>
        @endforelse
    </div>
</div>

<div class="card">
    <b>Pesanan terbaru</b>
    @foreach($terbaru as $p)
        <a href="{{ route('admin.pesanan.show', $p) }}" class="row item" style="padding:8px 0;border-top:1px solid #e2e9e1">
            <span>#{{ str_pad($p->id, 3, '0', STR_PAD_LEFT) }} · {{ $p->pelanggan->user->name }}</span>
            <span>{{ ucfirst($p->status) }} · Rp{{ number_format($p->total, 0, ',', '.') }}</span>
        </a>
    @endforeach
</div>
@endsection