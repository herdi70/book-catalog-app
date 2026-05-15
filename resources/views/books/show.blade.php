@extends('layouts.app')

@section('content')

    <style>
        .card-review {
            border-radius: 10px;
            transition: 0.3s;
        }

        .card-review:hover {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
    </style>

    <h2 class="fw-bold">{{$book->title}}</h2>

    @if($book->cover)
        <img src="{{ asset('storage/' . $book->cover) }}" width="200" class="mb-3 rounded shadow-sm">
    @else
        <img src="https://via.placeholder.com/200" class="mb-3 rounded">
    @endif

    <h4 class="mt-3">Tambah Review</h4>
    <form method="POST" action="/books/{{$book->id}}/reviews">
        @csrf
        <input name="user_name" placeholder="Nama" class="form-control mb-2">

        <input name="rating" type="number" min="1" max="5" class="form-control mb-2">

        <textarea name="comment" class="form-control mb-2" placeholder="Tulis komentar..."></textarea>

        <button class="btn btn-primary">Kirim</button>
    </form>

    <h4 class="mt-4">Review</h4>

    @foreach($book->reviews as $r)
        <div class="border p-3 mb-3 card-review">

            <b>{{$r->user_name}}</b>

            {{-- BINTANG --}}
            <div>
                @for($i = 1; $i <= 5; $i++)
                    @if($i <= $r->rating)
                        ⭐
                    @else
                        ☆
                    @endif
                @endfor
            </div>

            <p class="mt-2">{{$r->comment}}</p>

            <form method="POST" action="/reviews/{{$r->id}}">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm">Hapus</button>
            </form>

        </div>
    @endforeach

@endsection