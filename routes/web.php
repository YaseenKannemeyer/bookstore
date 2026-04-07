<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Middleware\CheckAgeMiddleware;

// ─── Task 1: Basic Routes ─────────────────────────────────────────────────────

// Homepage
Route::get('/', function () {
    return view('welcome');
});

// Task 1 & 4: Books list — handled by BookController@index
Route::get('/books', [BookController::class, 'index']);

// Task 1, 2 & 4: Book details with OPTIONAL category parameter
// e.g. /books/1  OR  /books/1/fiction
Route::get('/books/{id}/{category?}', [BookController::class, 'show']);

// Task 1 & 2: Named route for Contact Us page
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// ─── Task 3: Restricted Route with Age Middleware ─────────────────────────────
Route::get('/restricted', function () {
    return view('restricted');
})->middleware(CheckAgeMiddleware::class);