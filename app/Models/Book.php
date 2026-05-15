<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    //protected $fillable = ['title','author','year','cover'];

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function averageRating()
    {
        return $this->reviews()->avg('rating');
    }
    protected $fillable = [
        'title',
        'author',
        'year',
        'cover'
    ];
}
