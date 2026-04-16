<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{       //categories
    protected $table = 'categories';

    protected $primaryKey = 'id';
    protected $fillable = [
        'category'
    ];
}
