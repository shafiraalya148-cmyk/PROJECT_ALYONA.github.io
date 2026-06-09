<?php

use App\Support\Facades\Schema;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;

// 1. Store Front & API
Route::get('/', [BookController::class, 'index'])->name('home');
Route::get('/api/books', [BookController::class, 'getBooksApi'])->name('api.books');

// 2. Auth Routes
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 3. Checkout & Invoice
Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout');
Route::get('/orders/invoice/{invoice_id}/download', [OrderController::class, 'downloadInvoice'])->name('orders.invoice.download');

// 4. Admin CRUD Routes
Route::middleware(['auth'])->group(function() {
    Route::get('/admin/books', [BookController::class, 'adminIndex'])->name('admin.books.index');
    Route::get('/admin/books/create', [BookController::class, 'adminCreate'])->name('admin.books.create');
    Route::post('/admin/books', [BookController::class, 'adminStore'])->name('admin.books.store');
    Route::get('/admin/books/{id}/edit', [BookController::class, 'adminEdit'])->name('admin.books.edit');
    Route::put('/admin/books/{id}', [BookController::class, 'adminUpdate'])->name('admin.books.update');
    Route::delete('/admin/books/{id}', [BookController::class, 'adminDestroy'])->name('admin.books.destroy');
});
