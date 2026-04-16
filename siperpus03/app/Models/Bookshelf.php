<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bookshelf extends Model
{
    protected $fillable = [
        'code',
        'name'
    ];
    protected function book()
    {
        return $this->belongsTo(Book::class, 'bookshelves_id', 'id');
    }
}
