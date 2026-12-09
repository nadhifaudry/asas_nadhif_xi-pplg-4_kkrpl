
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfilPplgController;
use App\Http\Middleware\AdminAuth;

// HALAMAN PENGUNJUNG
Route::get('/', [ProfilPplgController::class, 'dashboard'])->name('home');

Route::get('/guru', [ProfilPplgController::class, 'guruPublik'])->name('guru.public');

Route::get('/about', [ProfilPplgController::class, 'about'])->name('about');

// LOGIN ADMIN
Route::get('/login', [AuthController::class, 'login'])->name('login');

Route::post('/login', [AuthController::class, 'authenticate'])->name('login.process');

// HALAMAN KHUSUS ADMIN
Route::middleware([AdminAuth::class])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [ProfilPplgController::class, 'adminDashboard'])->name('dashboard');

    Route::get('/guru', [ProfilPplgController::class, 'index'])->name('guru.index');

    Route::get('/guru/tambah', [ProfilPplgController::class, 'create'])->name('guru.create');

    Route::post('/guru/simpan', [ProfilPplgController::class, 'store'])->name('guru.store');

    Route::get('/guru/edit/{id}', [ProfilPplgController::class, 'edit'])->name('guru.edit');

    Route::put('/guru/update/{id}', [ProfilPplgController::class, 'update'])->name('guru.update');

    
    Route::delete('/guru/hapus/{id}', [ProfilPplgController::class, 'destroy'])->name('guru.destroy');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
