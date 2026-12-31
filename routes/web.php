<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminBookController;
use App\Http\Controllers\AdminGenreController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register']);

// Login routes
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

// explore books
Route::get('/books', [BookController::class, 'index'])
    ->name('books.index');

// Admin routes
Route::middleware('admin')->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/admin/books', [AdminBookController::class, 'index'])
        ->name('admin.books.index');

    Route::get('/admin/books/search', [AdminBookController::class, 'search'])
        ->name('admin.books.search');

    Route::post('/admin/books/store', [AdminBookController::class, 'store'])
        ->name('admin.books.store');

    Route::get('/admin/genres', [AdminGenreController::class, 'index'])
        ->name('admin.genres.index');

    Route::post('/admin/genres', [AdminGenreController::class, 'store'])
        ->name('admin.genres.store');

    Route::get('/admin/books/{book}/edit', [AdminBookController::class, 'edit'])
        ->name('admin.books.edit');

    Route::put('/admin/books/{book}', [AdminBookController::class, 'update'])
        ->name('admin.books.update');

    Route::delete('/admin/books/{book}', [AdminBookController::class, 'destroy'])
        ->name('admin.books.destroy');
});