<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\StudentController;
use App\Http\Controllers\Web\BookController;
use App\Http\Controllers\Web\AuthorController;
use App\Http\Controllers\Web\CategoryController;
use App\Http\Controllers\Web\LibrarianController;
use App\Http\Controllers\Web\BorrowController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('students', StudentController::class);
Route::resource('books', BookController::class);
Route::resource('authors', AuthorController::class);
Route::resource('categories', CategoryController::class);  
Route::resource('librarians', LibrarianController::class);

Route::get('borrows', [BorrowController::class, 'index'])->name('borrows.index');
Route::post('borrows', [BorrowController::class, 'store'])->name('borrows.store');
Route::post('borrows/{borrowedBook}/return', [BorrowController::class, 'return'])->name('borrows.return');
Route::delete('borrows/{borrowedBook}', [BorrowController::class, 'destroy'])->name('borrows.destroy');