<?php

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Route resource untuk CRUD Mahasiswa (tanpa 'show')
Route::resource('mahasiswa', MahasiswaController::class)->except(['show']);

// Route tambahan untuk ambil data JSON (misalnya untuk DataTables/AJAX)
Route::get('/mahasiswa/get-data', [MahasiswaController::class, 'getData'])
    ->name('mahasiswa.get-data');