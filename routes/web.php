<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ContactController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::view('/', 'pages.home')->name('home');

Route::view('/about', 'pages.about')->name('about');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Route::get('/products', [ProductController::class, 'index'])->name('products.index');

Route::resource('products', ProductController::class);

Route::get('/category-count', [ProductController::class, 'categoryCount'])->name('products.categoryCount');
Route::get('/price-filter', [ProductController::class, 'filterByPrice'])->name('products.priceFilter');

Route::get('/eloquent-products', [ProductController::class, 'eloquentIndex'])->name('products.eloquent');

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