<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AuthController;

// HOME & SEARCH
Route::get('/', [PostController::class,'index'])->name('home');
Route::get('/search', [PostController::class,'search'])->name('search'); // nama route harus sama di form

// AUTH
Route::get('/register',[AuthController::class,'registerView'])->name('register');
Route::post('/register',[AuthController::class,'registerStore'])->name('register.store');

Route::get('/login',[AuthController::class,'loginView'])->name('login');
Route::post('/login',[AuthController::class,'loginProcess'])->name('login.process');

Route::get('/logout',[AuthController::class,'logout'])->name('logout');

// POSTS CRUD
Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
Route::get('/posts/{id}', [PostController::class, 'show'])->name('posts.show');
Route::get('/posts/{id}/edit', [PostController::class, 'edit'])->name('posts.edit');
Route::put('/posts/{id}', [PostController::class, 'update'])->name('posts.update');
Route::delete('/posts/{id}', [PostController::class, 'destroy'])->name('posts.destroy');
