@extends('layouts.publik')

@section('content')
<form method="POST" action="{{ route('login') }}" class="card auth">
    @csrf
    <h2>Masuk</h2>
    <label>Email<input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
    <label>Password<input type="password" name="password" required></label>
    <label style="display:flex;gap:8px;align-items:center"><input type="checkbox" name="ingat" value="1" style="width:auto"> Ingat saya</label>
    <button class="btn full">Masuk</button>
    <p class="mu">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
</form>
@endsection