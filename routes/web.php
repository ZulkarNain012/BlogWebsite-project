<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/blog', function () {
    return 'all posts';
});
Route::post('/post', function(){
    return 'post created';
});
Route::post('/post/{id}', function(){
    return 'post created';
});
Route::get('/contact',function(){
    return 'this is our contact page';
});
Route::get('/dashboard', function () {
    return 'Welcome to Dashboard';
})->name('dashboard');