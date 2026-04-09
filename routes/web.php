<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AlumniController; // Import Controller Alumni
use App\Http\Controllers\AdminController;  // Import Controller Admin
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (Bisa diakses semua orang tanpa login)
|--------------------------------------------------------------------------
*/

// Halaman utama: Daftar & Pencarian Alumni
Route::get('/', [AlumniController::class, 'index'])->name('alumni.index');

// Halaman detail profil alumni
Route::get('/alumni/{nim}', [AlumniController::class, 'show'])->name('alumni.show');


/*
|--------------------------------------------------------------------------
| Admin Routes (Hanya bisa diakses setelah Login)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard utama Admin (Bawaan Breeze)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Portal Manajemen Alumni (8 Data Pelacakan)
    Route::get('/admin/alumni', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/alumni/edit/{nim}', [AdminController::class, 'edit'])->name('admin.edit');
    Route::post('/admin/alumni/update/{nim}', [AdminController::class, 'update'])->name('admin.update');

    // Manajemen Profil Akun Admin (Bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
