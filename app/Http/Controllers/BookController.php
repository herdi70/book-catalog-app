<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with('reviews');

        if ($request->search) {
            $query->where('title', 'like', "%{$request->search}%");
        }

        if ($request->author) {
            $query->where('author', $request->author);
        }

        $books = $query->paginate(6);
        $authors = Book::select('author')->distinct()->pluck('author');

        return view('books.index', compact('books', 'authors'));
    }

    public function create()
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        // TAMBAHAN ✅ VALIDASI
        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'year' => 'required|integer|min:1900|max:' . date('Y'),
            'cover' => 'image|mimes:jpg,png|max:2048'
        ]);

        $path = null;

        if ($request->file('cover')) {
            $path = $request->file('cover')->store('covers', 'public');
        }

        Book::create([
            'title' => $request->title,
            'author' => $request->author,
            'year' => $request->year,
            'cover' => $path
        ]);

        // TAMBAHAN redirect biar konsisten
        return redirect('/books')->with('success', 'Buku berhasil ditambahkan');
    }

    public function show(Book $book)
    {
        $book->load('reviews');
        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'year' => 'required|integer|min:1900|max:' . date('Y'),
            'cover' => 'image|mimes:jpg,png|max:2048'
        ]);

        if ($request->file('cover')) {
            if ($book->cover) {
                Storage::disk('public')->delete($book->cover);
            }
            $book->cover = $request->file('cover')->store('covers', 'public');
        }

        $book->update([
            'title' => $request->title,
            'author' => $request->author,
            'year' => $request->year,
            'cover' => $book->cover
        ]);

        // TAMBAHAN redirect ke books (biar nyambung sama index kamu)
        return redirect('/books')->with('success', 'Buku berhasil diupdate');
    }

    public function destroy(Book $book)
    {
        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }

        $book->delete();

        return back()->with('success', 'Buku dihapus');
    }
}