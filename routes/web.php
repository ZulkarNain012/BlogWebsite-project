
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CommentController;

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


Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::view('/about', 'pages.about')
    ->name('about');

Route::get('/contact', [ContactController::class, 'index'])
    ->name('contact');

Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');

Route::get('/posts/{post:slug}', [PostController::class, 'show'])
    ->name('posts.show');

Route::post('/posts/{post:slug}/comments', [CommentController::class, 'store'])->name('comments.store');

Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->middleware('auth')->name('comments.destroy');


Route::middleware(['auth', 'can:dashboard-access'])->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('dashboard.index');
    })->name('admin.dashboard');

    Route::resource('posts', PostController::class)
        ->except(['show']);

});

Route::middleware(['auth', 'can:admin-access'])->group(function () {

    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('tags', TagController::class);

    Route::prefix('admin')->group(function () {

        Route::post('/user', function () {
            return 'user created';
        });

        Route::post('/setting', function () {
            return 'setting route';
        });

    });

});

Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');


});

Route::get('/adult', function () {
    return 'Welcome! You are allowed.';
})->middleware('checkage');
