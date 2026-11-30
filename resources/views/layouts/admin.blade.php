<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel Admin  Dapur Bunda</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<header class="bar"><div class="in">
    <span class="brand"> Panel {{ ucfirst(auth()->user()->role) }}</span>
        <nav class="nav">
        @if(auth()->user()->role === 'admin')<a href="{{ route('admin.dashboard') }}">Dashboard</a>@endif
        <a href="{{ route('admin.pesanan.index') }}">Pesanan</a>
        @if(auth()->user()->role === 'admin')<a href="{{ route('admin.menu.index') }}">Menu</a>@endif
        <a href="{{ route('admin.stok.index') }}">Stok</a>
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.pemasok.index') }}">Pemasok</a>
            <a href="{{ route('admin.pembelian.index') }}">Pembelian</a>
            <a href="{{ route('admin.pengeluaran.index') }}">Pengeluaran</a>
            <a href="{{ route('admin.laporan.index') }}">Laporan</a>
        @endif
        <a href="{{ route('katalog') }}">Lihat situs</a>
        <form method="POST" action="{{ route('logout') }}">@csrf<button>Keluar</button></form>
    </nav>
</div></header>
<main class="wrap">
    @if(session('sukses'))<div class="flash ok">{{ session('sukses') }}</div>@endif
    @if($errors->any())<div class="flash err">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
    @yield('content')
</main>
@include('partials.konfirmasi')
</body>
</html>