@extends('layouts.admin')

@section('content')
<h2>Data pemasok</h2>

<div class="card mb">
    <form method="POST" action="{{ route('admin.pemasok.store') }}" class="filter" style="margin:0">
        @csrf
        <input name="nama" placeholder="Nama pemasok" required style="flex:2">
        <input name="kontak" placeholder="Kontak (HP)" style="max-width:180px">
        <input name="alamat" placeholder="Alamat" style="flex:2">
        <button class="btn">Tambah</button>
    </form>
</div>

<div class="card tbl">
    <table>
        <tr><th>Nama</th><th>Kontak</th><th>Alamat</th><th></th></tr>
        @forelse($pemasok as $p)
            <tr>
                <td>{{ $p->nama }}</td><td>{{ $p->kontak }}</td><td>{{ $p->alamat }}</td>
                <td><form method="POST" action="{{ route('admin.pemasok.destroy', $p) }}" onsubmit="return confirm('Hapus pemasok ini?')">
                    @csrf @method('DELETE')<button class="btn red sm">Hapus</button></form></td>
            </tr>
        @empty
            <tr><td colspan="4">Belum ada pemasok.</td></tr>
        @endforelse
    </table>
</div>
@endsection