<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EbookController;
use App\Http\Controllers\PdfController;

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes (require authentication)
Route::middleware(['web'])->group(function () {
    Route::get('/dashboard', [EbookController::class, 'dashboard'])->name('dashboard');
    Route::get('/ebook/create', [EbookController::class, 'create'])->name('ebook.create');
    Route::post('/ebook/store', [EbookController::class, 'store'])->name('ebook.store');
    Route::get('/ebook/{id}/view', [EbookController::class, 'viewPdf'])->name('ebook.view');
    Route::get('/pdf/{id}', [PdfController::class, 'show'])->name('pdf.show');
    Route::delete('/ebook/{id}/delete', [EbookController::class, 'delete'])->name('ebook.delete');
});
