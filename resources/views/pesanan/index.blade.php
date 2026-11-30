@extends('layouts.publik')

@section('content')
<a href="{{ route('katalog') }}" class="btn out" style="margin-bottom:14px">← Kembali ke beranda</a>
<h2>Riwayat pesanan</h2>
<form method="GET" class="filter">
    <input name="cari" value="{{ request('cari') }}" placeholder="Nomor pesanan">
    <select name="status">
        <option value="">Semua status</option>
        @foreach(['baru','diproses','dikirim','selesai','batal'] as $s)
            <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
    <button class="btn">Filter</button>
</form>

@forelse($pesanan as $p)
    <a href="{{ route('pesanan.show', $p) }}" class="card item mb row">
        <div><b>Pesanan #{{ str_pad($p->id, 3, '0', STR_PAD_LEFT) }}</b><div class="mu">Kirim {{ $p->tanggal_kirim->format('d M Y') }}</div></div>
        <div class="r"><b>Rp{{ number_format($p->total, 0, ',', '.') }}</b>
            <div><span class="tag">{{ ucfirst($p->status) }}</span> <span class="tag">{{ ucfirst($p->pembayaran->status_verifikasi ?? 'belum') }}</span></div></div>
    </a>
@empty
    <div class="card kosong">
    <div class="ikon">📦</div>
    <h3>Belum ada pesanan</h3>
    <p>Pesanan Anda akan muncul di sini setelah Anda memesan.</p>
    <a href="{{ route('katalog') }}" class="btn">Lihat menu</a>
</div>
@endforelse
{{ $pesanan->links('partials.paginasi') }}
@endsection