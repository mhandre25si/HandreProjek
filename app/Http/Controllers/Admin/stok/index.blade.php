@extends('layouts.admin')

@section('content')
<h2>Stok bahan baku</h2>

<div class="card mb">
    <b>Catat barang masuk atau keluar</b>
    <form method="POST" action="{{ route('admin.stok.gerak') }}" class="filter" style="margin:10px 0 0">
        @csrf
        <select name="bahan_id" required style="flex:2">
            @foreach($bahan as $b)<option value="{{ $b->id }}">{{ $b->nama_bahan }} ({{ $b->satuan }})</option>@endforeach
        </select>
        <input type="number" step="0.01" min="0.01" name="jumlah" placeholder="Jumlah" required style="max-width:140px">
        <button name="aksi" value="masuk" class="btn">Barang masuk</button>
        <button name="aksi" value="keluar" class="btn out">Barang keluar</button>
    </form>
</div>

<div class="card tbl mb">
    <table>
        <tr><th>Bahan</th><th>Stok</th><th>Minimum</th><th>Kondisi</th>@if(auth()->user()->role === 'admin')<th></th>@endif</tr>
        @forelse($bahan as $b)
            @php $menipis = $b->stok < $b->stok_minimum; $persen = $b->stok_minimum > 0 ? min(100, $b->stok / ($b->stok_minimum * 2) * 100) : 100; @endphp
            <tr>
                <td>{{ $b->nama_bahan }}</td>
                <td>{{ $b->stok + 0 }} {{ $b->satuan }}</td>
                <td>{{ $b->stok_minimum + 0 }}</td>
                <td style="min-width:140px">
                    <span class="tag" @if($menipis) style="background:#fde3dc;color:#a23212" @endif>{{ $menipis ? 'Menipis' : 'Aman' }}</span>
                    <div class="meter" style="margin-top:6px"><i style="width: {{ $persen }}%; @if($menipis) background:#d9532b @endif"></i></div>
                </td>
                @if(auth()->user()->role === 'admin')
                    <td>
                        <form method="POST" action="{{ route('admin.stok.destroy', $b) }}" onsubmit="return confirm('Hapus bahan ini?')">
                            @csrf @method('DELETE')<button class="btn red sm">Hapus</button>
                        </form>
                    </td>
                @endif
            </tr>
        @empty
            <tr><td colspan="5">Belum ada bahan baku.</td></tr>
        @endforelse
    </table>
</div>

@if(auth()->user()->role === 'admin')
<div class="card">
    <b>Tambah bahan baru</b>
    <form method="POST" action="{{ route('admin.stok.store') }}" class="filter" style="margin:10px 0 0">
        @csrf
        <input name="nama_bahan" placeholder="Nama bahan" required style="flex:2">
        <input name="satuan" placeholder="Satuan (kg, liter)" required style="max-width:150px">
        <input type="number" step="0.01" min="0" name="stok" placeholder="Stok awal" required style="max-width:120px">
        <input type="number" step="0.01" min="0" name="stok_minimum" placeholder="Minimum" required style="max-width:120px">
        <button class="btn">Tambah</button>
    </form>
</div>
@endif
@endsection