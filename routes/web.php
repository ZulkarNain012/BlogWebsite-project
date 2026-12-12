<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::middleware('guest')->group(function () {

    Route::get('/register', [RegisterController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'store'])
        ->name('register.store');

    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->name('login.store');

    });



Route::middleware(['auth', 'can:admin-access'])->group(function () {

  Route::get('/admin/dashboard', function () {
    return view('dashboard.index');
})->middleware(['auth', 'can:admin-access'])
  ->name('admin.dashboard');
    Route::resource('products', ProductController::class);
});

Route::view('/', 'pages.home')->name('home');

Route::view('/about', 'pages.about')->name('about');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Route::get('/products', [ProductController::class, 'index'])->name('products.index');


Route::get('/category-count', [ProductController::class, 'categoryCount'])->name('products.categoryCount');
Route::get('/price-filter', [ProductController::class, 'filterByPrice'])->name('products.priceFilter');

Route::get('/eloquent-products', [ProductController::class, 'eloquentIndex'])->name('products.eloquent');


Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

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


    Route::post('/user', function(){
    return 'user created';
    });

    Route::post('/setting', function(){
    return 'setting route';
    });

});