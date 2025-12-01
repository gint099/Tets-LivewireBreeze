<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if (auth()->user()->role === 'kader') {
        return redirect()->route('kader.dashboard');
    }

    abort(403);
})->middleware(['auth', 'verified'])->name('dashboard');

// === Dashboard Admin ===
Route::middleware(['auth', 'role:admin'])
    ->get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');


// === Dashboard Kader ===
Route::middleware(['auth', 'role:kader'])
    ->get('/kader/dashboard', function () {
        return view('kader.dashboard');
    })->name('kader.dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
