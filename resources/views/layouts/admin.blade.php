<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel {{ ucfirst(auth()->user()->role) }} – Dapur Bunda</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
</head>
<body>
@php
    $adalahAdmin = auth()->user()->role === 'admin';
    // [nama rute, tulisan, pola menu aktif, khusus admin]
    $daftar = [
        ['admin.dashboard',   'Dashboard',  'admin.dashboard',    true],
        ['admin.pesanan.index','Pesanan',   'admin.pesanan.*',    false],
        ['admin.menu.index',  'Menu',       'admin.menu.*',       true],
        ['admin.stok.index',  'Stok bahan', 'admin.stok.*',       false],
        ['admin.pemasok.index','Pemasok',   'admin.pemasok.*',    true],
        ['admin.pembelian.index','Pembelian','admin.pembelian.*', true],
        ['admin.pengeluaran.index','Pengeluaran','admin.pengeluaran.*', true],
        ['admin.laporan.index','Laporan',   'admin.laporan.*',    true],
    ];
@endphp
<div class="adm">
    <aside class="adm-side">
        <a class="adm-brand" href="{{ route('katalog') }}">Dapur Bunda</a>
        <div class="adm-user"><b>{{ auth()->user()->name }}</b><span>{{ ucfirst(auth()->user()->role) }}</span></div>

        <nav class="adm-nav">
            @foreach($daftar as [$rute, $tulisan, $pola, $khususAdmin])
                @if(Route::has($rute) && (! $khususAdmin || $adalahAdmin))
                    <a href="{{ route($rute) }}" class="{{ request()->routeIs($pola) ? 'on' : '' }}">{{ $tulisan }}</a>
                @endif
            @endforeach
        </nav>

        <div class="adm-foot">
            <a href="{{ route('katalog') }}">Lihat situs</a>
            <form method="POST" action="{{ route('logout') }}">@csrf<button>Keluar</button></form>
        </div>
    </aside>

    <main class="adm-main">
        @if(session('sukses'))<div class="flash ok">{{ session('sukses') }}</div>@endif
        @if($errors->any())<div class="flash err">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
        @yield('content')
    </main>
</div>
@includeIf('partials.konfirmasi')
</body>
</html>