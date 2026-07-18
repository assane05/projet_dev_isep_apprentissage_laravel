<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\BlogController;

// Route::get('/', function() {
//     return view('welcome');
// });

Route::get('/contact', function(){
    return view('contact');
});

// Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
// Route::get('/articles/{id}', [ArticleController::class, 'show'])->name('articles.show');

Route::get('/', [BlogController::class, 'index']);
Route::resource('blogs', BlogController::class);