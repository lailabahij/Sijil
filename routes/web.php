<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SijilNewController;
use App\Http\Controllers\ProfileController;

// Page d'accueil
Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Routes avec authentification
Route::middleware('auth')->group(function () {
    Route::resource('sijils', SijilNewController::class);

    // Routes pour le profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


    // Routes spécifiques
    Route::get('/sijils', [SijilNewController::class, 'index'])->name('sijils.index');
    Route::get('/sijils/create', [SijilNewController::class, 'create'])->name('sijils.create');
Route::post('/sijils', [SijilNewController::class, 'store'])->name('sijils.store');

Route::get('/sijils/{sijil}', [SijilNewController::class, 'show'])->name('sijils.show');


Route::put('sijils/{sijil}', [SijilNewController::class, 'update'])->name('sijils.update');
Route::get('/sijils/{id}/print', [SijilNewController::class, 'print'])->name('sijils.print');



Route::delete('/sijils/{sijil}', [SijilNewController::class, 'destroy'])->name('sijils.destroy');








// Authentification
require __DIR__.'/auth.php';
