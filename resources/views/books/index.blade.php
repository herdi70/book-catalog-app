@extends('layouts.app')

@section('content')

    <style>
        .card {
            border-radius: 15px;
            overflow: hidden;
            transition: 0.3s;
        }

        .card:hover {
            transform: scale(1.03);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
        }

        .btn-info {
            background: linear-gradient(45deg, #00c6ff, #0072ff);
            border: none;
        }

        .btn-danger {
            background: linear-gradient(45deg, #ff416c, #ff4b2b);
            border: none;
        }
    </style>

    <form method="GET" class="mb-4 d-flex gap-2">
        {{-- TAMBAHAN VALUE AGAR TETAP --}}
        <input name="search" placeholder="🔍 Cari buku..." class="form-control w-25" value="{{ request('search') }}">

        <select name="author" class="form-select w-25">
            <option value="">Semua Penulis</option>
            @foreach($authors as $a)
                {{-- TAMBAHAN SELECTED --}}
                <option value="{{$a}}" {{ request('author') == $a ? 'selected' : '' }}>
                    {{$a}}
                </option>
            @endforeach
        </select>

        <button class="btn btn-dark">Filter</button>

        {{-- TAMBAHAN RESET --}}
        @if(request('search') || request('author'))
            <a href="/books" class="btn btn-secondary">Reset</a>
        @endif
    </form>

    <a href="/books/create" class="btn btn-primary mb-4">+ Tambah Buku</a>

    <div class="row">
        @foreach($books as $b)
            <div class="col-md-4">
                <div class="card mb-4 shadow-sm">

                    {{-- GAMBAR --}}
                    @if($b->cover)
                        <img src="{{ asset('storage/' . $b->cover) }}" class="card-img-top">
                    @else
                        <img src="https://via.placeholder.com/300x200" class="card-img-top">
                    @endif

                    <div class="card-body">
                        <h5 class="fw-bold">{{$b->title}}</h5>
                        <p class="text-muted">{{$b->author}}</p>
                        <p>Tahun: {{$b->year}}</p>

                        {{-- RATING BINTANG --}}
                        <p>
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= round($b->averageRating()))
                                    ⭐
                                @else
                                    ☆
                                @endif
                            @endfor
                        </p>

                        <a href="/books/{{$b->id}}" class="btn btn-info btn-sm">Detail</a>

                        <a href="/books/{{$b->id}}/edit" class="btn btn-warning btn-sm">Edit</a>

                        <form action="/books/{{$b->id}}" method="POST">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm mt-2">Hapus</button>
                        </form>

                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4">
        {{$books->links()}}
    </div>

@endsection