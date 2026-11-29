@extends('layouts.admin')

@section('content')
<div class="row mb"><h2 style="margin:0">Data menu</h2><a href="{{ route('admin.menu.create') }}" class="btn">+ Tambah menu</a></div>
<div class="card tbl">
    <table>
        <tr><th>Foto</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Status</th><th></th></tr>
        @foreach($menu as $m)
            <tr>
                <td>@if($m->foto)<img src="{{ asset('storage/'.$m->foto) }}" alt="" style="height:40px;width:40px;object-fit:cover;border-radius:8px">@else 🍽️ @endif</td>
                <td>{{ $m->nama_menu }}</td>
                <td>{{ $m->kategori->nama_kategori }}</td>
                <td>Rp{{ number_format($m->harga, 0, ',', '.') }}</td>
                <td>{{ $m->status ? 'Aktif' : 'Nonaktif' }}</td>
                <td class="inl">
                    <a href="{{ route('admin.menu.edit', $m) }}">Ubah</a>
                    <form method="POST" action="{{ route('admin.menu.destroy', $m) }}" onsubmit="return confirm('Hapus menu ini?')">
                        @csrf @method('DELETE')<button class="btn red sm">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</div>
{{ $menu->links('pagination::default') }}
@endsection