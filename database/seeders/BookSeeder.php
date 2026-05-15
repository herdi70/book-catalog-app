<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Review;

class BookSeeder extends Seeder
{
    public function run()
    {
        for ($i=1;$i<=10;$i++){
            $book = Book::create([
                'title'=>"Buku $i",
                'author'=>"Penulis $i",
                'year'=>rand(2000,2024)
            ]);

            for ($j=1;$j<=3;$j++){
                Review::create([
                    'book_id'=>$book->id,
                    'user_name'=>"User $j",
                    'rating'=>rand(1,5),
                    'comment'=>"Bagus"
                ]);
            }
        }
    }
}