@extends('layouts.publik')

@section('content')
<a href="{{ route('katalog') }}" class="btn out" style="margin-bottom:14px">← Kembali ke beranda</a>
@php
    $urut = ['baru', 'diproses', 'dikirim', 'selesai'];
    $idx = array_search($pesanan->status, $urut);
    $bayar = $pesanan->pembayaran;
@endphp
<div class="row" style="justify-content:flex-start;gap:8px">
    <a href="{{ route('katalog') }}" class="btn out">← Kembali ke beranda</a>
    <a href="{{ route('pesanan.index') }}" class="btn out">Riwayat pesanan</a>
</div>
<h2>Pesanan #{{ str_pad($pesanan->id, 3, '0', STR_PAD_LEFT) }}</h2>

@if($pesanan->status === 'batal')
    <p style="color:#d9532b">Pesanan ini dibatalkan.</p>
@else
    <div class="steps">@foreach($urut as $i => $s)<div class="{{ $idx !== false && $i <= $idx ? 'on' : '' }}">{{ ucfirst($s) }}</div>@endforeach</div>
@endif

<div class="card mb">
    <div class="mu">Kirim {{ $pesanan->tanggal_kirim->format('d M Y') }} · {{ $pesanan->alamat_kirim }}</div>
    <table>
        @foreach($pesanan->detail as $d)
            <tr><td>{{ $d->menu->nama_menu }} × {{ $d->jumlah }}</td><td class="r">Rp{{ number_format($d->subtotal, 0, ',', '.') }}</td></tr>
        @endforeach
        <tr><td><b>Total</b></td><td class="r"><b>Rp{{ number_format($pesanan->total, 0, ',', '.') }}</b></td></tr>
    </table>
</div>

<div class="card mb">
    <b>Pembayaran: {{ ucfirst($bayar->status_verifikasi ?? 'belum') }}</b>
    @if($bayar && $bayar->bukti_bayar)<p><img src="{{ asset('storage/'.$bayar->bukti_bayar) }}" alt="Bukti bayar" style="max-width:260px;border-radius:10px"></p>@endif
    @if($pesanan->status !== 'batal' && in_array($bayar->status_verifikasi ?? 'belum', ['belum', 'ditolak']))
        <form method="POST" action="{{ route('pesanan.bayar', $pesanan) }}" enctype="multipart/form-data" class="row" style="margin-top:10px">
            @csrf
            <input type="file" name="bukti_bayar" accept="image/png,image/jpeg" required style="flex:1">
            <button class="btn">Unggah bukti pembayaran</button>
        </form>
    @endif
</div>

@if($pesanan->status === 'baru')
   <form method="POST" action="{{ route('pesanan.batal', $pesanan) }}"
      data-judul="Batalkan pesanan?"
      data-konfirmasi="Pesanan yang sudah dibatalkan tidak dapat dikembalikan."
      data-ok="Ya, batalkan">
        @csrf @method('PATCH')<button class="btn red">Batalkan pesanan</button>
    </form>
@endif
@endsection