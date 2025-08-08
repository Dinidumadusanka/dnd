<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeControllers;
use App\Http\Controllers\LaptopController;
use App\Http\Controllers\keyboardController;
use App\Http\Controllers\mouseController;






Route::get('/', [HomeControllers::class, 'index'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});




Route::get('/laptops', [LaptopController::class, 'index'])->name('laptops.index');
Route::get('/keyboard', [keyboardController::class, 'index'])->name('keyboard.index');
Route::get('/mouse', [mouseController::class, 'index'])->name('mouse.index');








require __DIR__.'/auth.php';
