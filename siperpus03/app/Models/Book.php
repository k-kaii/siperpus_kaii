<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'publisher',
        'year',
        'city',
        'cover',
    ];

    protected function bookshelf()
    {
        return $this->hasMany(Bookshelf::class, 'bookshelves_id', 'id');
    }
}

