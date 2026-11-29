@extends('layouts.publik')

@section('content')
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
    <p>Belum ada pesanan.</p>
@endforelse
{{ $pesanan->links('pagination::default') }}
@endsection
