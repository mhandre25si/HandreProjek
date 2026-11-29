@extends('layouts.admin')

@section('content')
@php $bayar = $pesanan->pembayaran; @endphp
<a href="{{ route('admin.pesanan.index') }}">← Data pesanan</a>
<h2>Pesanan #{{ str_pad($pesanan->id, 3, '0', STR_PAD_LEFT) }}</h2>

<div class="two">
    <div class="card">
        <b>{{ $pesanan->pelanggan->user->name }}</b>
        <div class="mu">Kirim {{ $pesanan->tanggal_kirim->format('d M Y') }} · {{ $pesanan->alamat_kirim }}</div>
        <table>
            @foreach($pesanan->detail as $d)
                <tr><td>{{ $d->menu->nama_menu }} × {{ $d->jumlah }}</td><td class="r">Rp{{ number_format($d->subtotal, 0, ',', '.') }}</td></tr>
            @endforeach
            <tr><td><b>Total</b></td><td class="r"><b>Rp{{ number_format($pesanan->total, 0, ',', '.') }}</b></td></tr>
        </table>

        <form method="POST" action="{{ route('admin.pesanan.status', $pesanan) }}" class="inl" style="margin-top:12px">
            @csrf @method('PATCH')
            <select name="status" style="flex:1">
                @foreach(['baru','diproses','dikirim','selesai','batal'] as $s)
                    <option value="{{ $s }}" @selected($pesanan->status === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <button class="btn">Simpan status</button>
        </form>
    </div>

    <div class="card">
        <b>Pembayaran: {{ ucfirst($bayar->status_verifikasi ?? 'belum') }}</b>
        @if($bayar && $bayar->bukti_bayar)
            <p><img src="{{ asset('storage/'.$bayar->bukti_bayar) }}" alt="Bukti bayar" style="max-width:260px;border-radius:10px"></p>
        @else
            <p class="mu">Belum ada bukti pembayaran.</p>
        @endif

        @if(auth()->user()->role === 'admin' && $bayar && $bayar->status_verifikasi === 'menunggu')
            <form method="POST" action="{{ route('admin.pesanan.verifikasi', $pesanan) }}" class="inl">
                @csrf @method('PATCH')
                <button name="aksi" value="terima" class="btn">Verifikasi</button>
                <button name="aksi" value="tolak" class="btn red">Tolak</button>
            </form>
        @elseif(auth()->user()->role === 'staf')
            <p class="mu">Verifikasi pembayaran hanya dapat dilakukan admin.</p>
        @endif
    </div>
</div>
@endsection
