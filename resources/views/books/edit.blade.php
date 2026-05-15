@extends('layouts.app')

@section('content')

    <h3>Edit Buku</h3>

    <form method="POST" action="/books/{{$book->id}}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <input name="title" value="{{$book->title}}" class="form-control mb-2">

        <input name="author" value="{{$book->author}}" class="form-control mb-2">

        <input name="year" value="{{$book->year}}" class="form-control mb-2">

        {{-- PREVIEW COVER LAMA --}}
        @if($book->cover)
            <img src="{{ asset('storage/' . $book->cover) }}" width="150" class="mb-2">
        @endif

        @if($book->cover)
            <img src="{{ asset('storage/' . $book->cover) }}" width="150" class="mb-2">
        @endif

        <input type="file" name="cover" class="form-control mb-2">

        <button class="btn btn-primary">Update</button>

    </form>

@endsection