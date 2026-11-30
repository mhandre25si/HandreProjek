@extends('layouts.publik')

@section('content')
<h2>Keranjang</h2>
@if($items->isEmpty())
    <div class="card kosong">
        <div class="ikon">🛒</div>
        <h3>Keranjang masih kosong</h3>
        <p>Belum ada menu yang dipilih. Yuk lihat menu catering kami.</p>
        <a href="{{ route('katalog') }}" class="btn">Pilih menu</a>
    </div>
@else
    <div class="card mb">
        @foreach($items as $i)
            <div class="row" style="padding:10px 0;border-top:1px solid #e2e9e1">
                <div><b>{{ $i->nama_menu }}</b><div class="mu">Rp{{ number_format($i->harga, 0, ',', '.') }}</div></div>
                <form method="POST" action="{{ route('keranjang.ubah', $i) }}" class="row">
                    @csrf @method('PATCH')
                    <input type="number" name="jumlah" value="{{ $i->qty }}" min="1" style="width:80px">
                    <button class="btn out sm">Ubah</button>
                </form>
                <b>Rp{{ number_format($i->subtotal, 0, ',', '.') }}</b>
                <form method="POST" action="{{ route('keranjang.hapus', $i) }}">@csrf @method('DELETE')<button class="btn red sm">Hapus</button></form>
            </div>
        @endforeach
        <div class="r" style="font-size:20px;margin-top:10px"><b>Total: Rp{{ number_format($total, 0, ',', '.') }}</b></div>
    </div>

    @auth
        @if(auth()->user()->role === 'pelanggan')
            <form method="POST" action="{{ route('pesanan.store') }}" class="card">
                @csrf
                <label>Tanggal kirim
                    <input type="date" name="tanggal_kirim" required value="{{ old('tanggal_kirim') }}" min="{{ now()->addDay()->toDateString() }}">
                </label>
                <label>Alamat kirim<textarea name="alamat_kirim" required>{{ old('alamat_kirim') }}</textarea></label>
                <button class="btn full">Buat pesanan</button>
            </form>
        @else
            <p class="mu">Akun {{ auth()->user()->role }} tidak dapat membuat pesanan.</p>
        @endif
    @else
        <p>Silakan <a href="{{ route('login') }}">masuk</a> atau <a href="{{ route('register') }}">daftar</a> untuk memesan.</p>
    @endauth
@endif
@endsection