<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;

// Route::get('/', function () {
//     // return view('welcome');
//     // return "WELCOME TO THE JUNGLE";

// });

Route::get('/', HomeController::class);

Route::post('/submit', function () {
    return "FORM SUBMITTED";
});


// Route::get('/post/{post}', function ($post) {
//     return "POST: " . $post;
// });

Route::get('/posts', [PostController::class, 'index']);
Route::get('/posts/create', [PostController::class, 'create']);
Route::get('/post/{post}', [PostController::class, 'show']);

Route::get('/post/{post}/{category?}', function ($post, $category = 'general') {
    return "POST: " . $post . " | CATEGORY: " . $category;
});
