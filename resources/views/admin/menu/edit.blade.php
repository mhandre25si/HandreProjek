@extends('layouts.admin')

@section('content')
<h2>Ubah menu</h2>
<form method="POST" action="{{ route('admin.menu.update', $menu) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    @include('admin.menu._form')
</form>
@endsection
