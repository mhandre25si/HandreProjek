@extends('layouts.admin')

@section('content')
<h2>Data pesanan</h2>
<form method="GET" class="filter">
    <select name="status">
        <option value="">Semua status</option>
        @foreach(['baru','diproses','dikirim','selesai','batal'] as $s)
            <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
    <select name="bayar">
        <option value="">Semua pembayaran</option>
        @foreach(['belum','menunggu','terverifikasi','ditolak'] as $b)
            <option value="{{ $b }}" @selected(request('bayar') === $b)>{{ ucfirst($b) }}</option>
        @endforeach
    </select>
    <button class="btn">Filter</button>
</form>

<div class="card tbl">
    <table>
        <tr><th>No</th><th>Pelanggan</th><th>Kirim</th><th>Total</th><th>Pembayaran</th><th>Status</th><th></th></tr>
        @forelse($pesanan as $p)
            <tr>
                <td>#{{ str_pad($p->id, 3, '0', STR_PAD_LEFT) }}</td>
                <td>{{ $p->pelanggan->user->name }}</td>
                <td>{{ $p->tanggal_kirim->format('d M Y') }}</td>
                <td>Rp{{ number_format($p->total, 0, ',', '.') }}</td>
                <td>{{ ucfirst($p->pembayaran->status_verifikasi ?? 'belum') }}</td>
                <td>{{ ucfirst($p->status) }}</td>
                <td><a href="{{ route('admin.pesanan.show', $p) }}">Detail</a></td>
            </tr>
        @empty
            <tr><td colspan="7">Belum ada pesanan.</td></tr>
        @endforelse
    </table>
</div>
{{ $pesanan->links('pagination::default') }}
@endsection