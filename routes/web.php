<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PostController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::view('/', 'pages.home')->name('home');

Route::view('/about', 'pages.about')->name('about');

Route::view('/contact', 'pages.contact')->name('contact');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');



// Route::get('/contact',function(){
//     return 'this is our contact page';
// });

// Route::get('/dashboard', function () {
//     return 'Welcome to Dashboard';
// })->name('dashboard');

// Route::get('products/{id}', [ProductController::class, 'show']);
// Route::resource('posts', PostController::class);

Route::get('/adult', function () {
    return 'Welcome! You are allowed.';
})->middleware('checkage');


Route::prefix('admin')->group(function () {

    Route::get('/dashboard', function () {
    return 'Welcome to Dashboard';
    })->name('dashboard');

    Route::post('/user', function(){
    return 'user created';
    });

    Route::post('/setting', function(){
    return 'setting route';
    });

});