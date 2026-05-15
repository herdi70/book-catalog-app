@extends('layouts.app')

@section('content')

    <h3>Tambah Buku</h3>

    <form method="POST" action="/books" enctype="multipart/form-data">
        @csrf

        <input name="title" placeholder="Judul" class="form-control mb-2">
        <input name="author" placeholder="Penulis" class="form-control mb-2">
        <input name="year" placeholder="Tahun" class="form-control mb-2">
        <input type="file" name="cover" class="form-control mb-2">
        <input name="title" required>
        <input name="author" required>
        <input name="year" type="number" min="1900" max="{{date('Y')}}">
        <input type="file" name="cover">

        <button class="btn btn-success">Simpan</button>

    </form>

@endsection