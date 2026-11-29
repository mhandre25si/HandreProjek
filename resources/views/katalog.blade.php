@extends('layouts.publik')

@section('content')
<div class="hero"><h1>Pesan catering tanpa ribet</h1><p>Pilih menu, tentukan tanggal kirim, pantau pesanan Anda.</p></div>

<form method="GET" class="filter">
    <input name="q" value="{{ request('q') }}" placeholder="Cari menu">
    <select name="kategori">
        <option value="">Semua kategori</option>
        @foreach($kategori as $k)
            <option value="{{ $k->id }}" @selected(request('kategori') == $k->id)>{{ $k->nama_kategori }}</option>
        @endforeach
    </select>
    <button class="btn">Cari</button>
</form>

<div class="grid">
    @forelse($menu as $m)
        <div class="card">
            @if($m->foto)<img class="pic" src="{{ asset('storage/'.$m->foto) }}" alt="{{ $m->nama_menu }}">@else<div class="pic">🍽️</div>@endif
            <b>{{ $m->nama_menu }}</b>
            <div class="mu">{{ $m->kategori->nama_kategori }}</div>
            <div class="row" style="margin-top:10px">
                <b>Rp{{ number_format($m->harga, 0, ',', '.') }}</b>
                <form method="POST" action="{{ route('keranjang.tambah', $m) }}">@csrf<button class="btn sm">Tambah</button></form>
            </div>
        </div>
    @empty
        <p>Menu tidak ditemukan.</p>
    @endforelse
</div>
{{ $menu->links('pagination::default') }}
@endsection