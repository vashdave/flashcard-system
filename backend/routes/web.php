<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\FlashcardWebController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware(['guest', 'prevent-back'])->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::middleware(['auth', 'prevent-back'])->group(function () {
    Route::get('/dashboard', [FlashcardWebController::class, 'index'])->name('dashboard');
    Route::post('/flashcards', [FlashcardWebController::class, 'store'])->name('flashcards.store');
    Route::delete('/flashcards/{flashcard}', [FlashcardWebController::class, 'destroy'])->name('flashcards.destroy');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});