<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, $book)
    {
        Review::create([
            'book_id' => $book,
            'user_name' => $request->user_name,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back();
    }

    public function destroy(Review $review)
    {
        $review->delete();
        return back();
    }
}