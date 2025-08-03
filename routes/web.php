<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\MembersController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Kalau akses root "/", langsung ke /books
Route::get('/', function () {
    return redirect()->route('books.index');
});

// Resource untuk CRUD buku, dengan middleware auth dan verified
Route::resource('books', BookController::class)->middleware(['auth', 'verified']);

// Resource untuk CRUD members, tambahkan middleware juga jika perlu
Route::resource('members', MembersController::class)->middleware(['auth', 'verified']);

// Route edit member sudah otomatis termasuk dalam Route::resource di atas, jadi gak perlu ditulis manual

// Dashboard, arahkan ke /books dan pakai middleware
Route::get('/dashboard', function () {
    return redirect()->route('books.index');
})->middleware(['auth', 'verified'])->name('dashboard');

// Route untuk profile user
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
