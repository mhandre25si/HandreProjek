@extends('layouts.admin')

@section('content')
<h2>Tambah menu</h2>
<form method="POST" action="{{ route('admin.menu.store') }}" enctype="multipart/form-data">
    @csrf
    @include('admin.menu._form')
</form>
@endsection
