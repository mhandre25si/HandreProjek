<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dapur Handre Catering</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<header class="bar"><div class="in">
    <a class="brand" href="{{ route('katalog') }}"> Dapur Handre</a>
    <nav class="nav">
        <a href="{{ route('keranjang.index') }}">🛒 Keranjang ({{ array_sum(session('keranjang', [])) }})</a>
        @auth
            @if(auth()->user()->role === 'pelanggan')<a href="{{ route('pesanan.index') }}">Pesanan saya</a>@endif
            @if(auth()->user()->role === 'admin')<a href="{{ route('admin.dashboard') }}">Panel admin</a>@endif
            @if(auth()->user()->role === 'staf')<a href="{{ route('admin.pesanan.index') }}">Panel staf</a>@endif
            <form method="POST" action="{{ route('logout') }}">@csrf<button>Keluar</button></form>
        @else
            <a href="{{ route('login') }}">Masuk</a><a href="{{ route('register') }}">Daftar</a>
        @endauth
    </nav>
</div></header>
<main class="wrap">
    @if(session('sukses'))<div class="flash ok">{{ session('sukses') }}</div>@endif
    @if($errors->any())<div class="flash err">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
    @yield('content')
</main>
</body>
</html>