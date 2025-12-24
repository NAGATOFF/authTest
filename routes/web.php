<?php

use App\Http\Controllers\PostsController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;


Route::get('/', function () {
    return view('welcome');
});

//CRUD

Route::get('/login', UserController::class . '@showLoginPage')->name('login');

Route::post('/login', UserController::class . '@login')->name('login.submit');

Route::get('/register', UserController::class . '@showRegisterPage')->name('register');

Route::post('/register', UserController::class . '@createAcc')->name('register.submit');

Route::get('/posts', PostsController::class . '@getAllPosts')->middleware('auth')->name('posts.index');

Route::get('/add-post', PostsController::class . '@addPost')->middleware('auth')->name('posts.create');

Route::post('/add-post', [PostsController::class, 'addPostAction'])
    ->middleware('auth')
    ->name('posts.store');

Route::get('/posts/{id}', PostsController::class . '@show')->name('posts.show');

Route::get('/my-posts', [PostsController::class, 'myPosts'])
    ->middleware('auth')
    ->name('posts.my');

Route::get('/posts/{id}/edit', [PostsController::class, 'edit'])
    ->middleware('auth')
    ->name('posts.edit');

Route::put('/posts/{id}', [PostsController::class, 'update'])
    ->middleware('auth')
    ->name('posts.update');


Route::delete('/posts/{id}', [PostsController::class, 'destroy'])->name('posts.destroy')->middleware('auth');


Route::post('/logout', function(){
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login');
})->name('logout');