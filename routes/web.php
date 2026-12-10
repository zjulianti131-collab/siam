<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\AuthController;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;

// Route untuk pengguna yang belum Login
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

// Route untuk pengguna yang sudah Login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', function () {
        $jumlahMahasiswa = Mahasiswa::count();
        $jumlahProgramStudi = ProgramStudi::count();

        return view('dashboard', compact(
            'jumlahMahasiswa',
            'jumlahProgramStudi'
        ));
    })->name('dashboard');

    // Data Mahasiswa
    Route::get('/mahasiswa', [MahasiswaController::class, 'index'])
        ->name('mahasiswa.index');

    // Form tambah mahasiswa
    Route::get('/mahasiswa/tambah', [MahasiswaController::class, 'create']);

    // Menyimpan data mahasiswa
    Route::post('/mahasiswa', [MahasiswaController::class, 'store'])
        ->name('mahasiswa.store');

    // Form edit mahasiswa
    Route::get('/mahasiswa/{id}/edit', [MahasiswaController::class, 'edit'])
        ->name('mahasiswa.edit');

    // Memproses update mahasiswa
    Route::put('/mahasiswa/{id}', [MahasiswaController::class, 'update'])
        ->name('mahasiswa.update');

    // Menghapus mahasiswa
    Route::delete('/mahasiswa/{id}', [MahasiswaController::class, 'destroy'])
        ->name('mahasiswa.destroy');

        // Export PDF hasil pencarian/filter
    Route::get('/mahasiswa/export-filtered', [MahasiswaController::class, 'exportFiltered'])
        ->name('mahasiswa.export.filtered');

    // Export PDF seluruh data
    Route::get('/mahasiswa/export-all', [MahasiswaController::class, 'exportAll'])
        ->name('mahasiswa.export.all');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});