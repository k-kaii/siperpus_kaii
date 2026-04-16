<?php

use App\Http\Controllers\MahasiswaController;
use App\Models\Category;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/user', function () {
//    $users = User::all();
//    return view('users.index', compact('users'));
// });

Route::get('/categories', function () { 
    $cat = Category::first();
    return view('categories.index', compact('cat')); 
});