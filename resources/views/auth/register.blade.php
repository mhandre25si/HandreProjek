@extends('layouts.publik')

@section('content')
<form method="POST" action="{{ route('register') }}" class="card auth">
    @csrf
    <h2>Daftar</h2>
    <label>Nama<input name="name" value="{{ old('name') }}" required autofocus></label>
    <label>Email<input type="email" name="email" value="{{ old('email') }}" required></label>
    <label>Password (min. 8 karakter)<input type="password" name="password" required></label>
    <label>Ulangi password<input type="password" name="password_confirmation" required></label>
    <button class="btn full">Daftar</button>
    <p class="mu">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
</form>
@endsection