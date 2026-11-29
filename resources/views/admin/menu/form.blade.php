@php $m = $menu ?? null; @endphp
<div class="card" style="max-width:520px">
    <label>Nama menu<input name="nama_menu" value="{{ old('nama_menu', $m->nama_menu ?? '') }}" required></label>
    <label>Kategori
        <select name="kategori_id">
            @foreach($kategori as $k)
                <option value="{{ $k->id }}" @selected(old('kategori_id', $m->kategori_id ?? '') == $k->id)>{{ $k->nama_kategori }}</option>
            @endforeach
        </select>
    </label>
    <label>Harga (Rp)<input type="number" name="harga" min="0" value="{{ old('harga', $m->harga ?? '') }}" required></label>
    <label>Deskripsi<textarea name="deskripsi">{{ old('deskripsi', $m->deskripsi ?? '') }}</textarea></label>
    <label>Foto (jpg atau png, maks 2 MB)
        @if($m && $m->foto)<img src="{{ asset('storage/'.$m->foto) }}" alt="Foto" style="height:80px;border-radius:8px;margin:6px 0">@endif
        <input type="file" name="foto" accept="image/png,image/jpeg">
    </label>
    <label style="display:flex;gap:8px;align-items:center">
        <input type="checkbox" name="status" value="1" style="width:auto" @checked(old('status', $m->status ?? true))> Tampilkan di katalog
    </label>
    <button class="btn full">Simpan</button>
</div>