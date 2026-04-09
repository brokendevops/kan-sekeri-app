<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GlucoseReadingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [GlucoseReadingController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::post('/glucose', [GlucoseReadingController::class, 'store'])->name('glucose.store');
    Route::delete('/glucose/{glucoseReading}', [GlucoseReadingController::class, 'destroy'])->name('glucose.destroy');
    Route::get('/import', [GlucoseReadingController::class, 'importView'])->name('glucose.import');
    Route::post('/import', [GlucoseReadingController::class, 'processImport'])->name('glucose.processImport');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
