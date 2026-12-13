<?php

use App\Http\Controllers\Admin\DataPekerjaanController;
use App\Http\Controllers\Admin\DataDonasiController;
use App\Http\Controllers\Kaprodi\HasilKuesionerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\Admin\AlumniController;
use App\Http\Controllers\Admin\InformasiProdiController;
use App\Http\Controllers\Admin\KuesionerController;
use App\Http\Controllers\Admin\PerusahaanController;
use App\Http\Controllers\Alumni\DashboardController as AlumniDashboardController;
use App\Http\Controllers\Alumni\DonasiController;
use App\Http\Controllers\Alumni\PekerjaanController;
use App\Http\Controllers\Alumni\ProfilAlumniController;
use App\Http\Controllers\Kaprodi\DashboardController as KaprodiDashboardController;
use App\Http\Controllers\KuesionerPublikController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerandaController::class, 'index'])->name('beranda');

// Kuesioner untuk perusahaan (publik, tanpa login, diakses lewat token)
Route::get('/kuesioner/{token}', [KuesionerPublikController::class, 'tampil'])
    ->name('kuesioner.publik');
Route::post('/kuesioner/{token}', [KuesionerPublikController::class, 'kirim'])
    ->middleware('throttle:20,1')
    ->name('kuesioner.publik.kirim');
 Route::resource('akun', UserController::class)
        ->parameters(['akun' => 'user'])
        ->except('show');
 Route::get('data-pekerjaan', [DataPekerjaanController::class, 'index'])->name('pekerjaan.index');
 Route::get('data-donasi', [DataDonasiController::class, 'index'])->name('donasi.index');

// Setelah login, arahkan ke dashboard sesuai peran
Route::get('/dashboard', function (Request $request) {
    return redirect('/' . $request->user()->role . '/dashboard');
})->middleware('auth')->name('dashboard');

// Halaman admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('informasi-prodi', InformasiProdiController::class)
        ->parameters(['informasi-prodi' => 'informasiProdi'])
        ->except('show');

    Route::resource('perusahaan', PerusahaanController::class)
        ->parameters(['perusahaan' => 'perusahaan'])
        ->except('show');

    Route::resource('alumni', AlumniController::class)
        ->parameters(['alumni' => 'alumni'])
        ->except('show');
    Route::patch('alumni/{alumni}/verifikasi', [AlumniController::class, 'verifikasi'])
        ->name('alumni.verifikasi');

    Route::resource('kuesioner', KuesionerController::class)
        ->parameters(['kuesioner' => 'kuesioner'])
        ->only(['index', 'create', 'store', 'destroy']);
    Route::patch('kuesioner/{kuesioner}/kirim', [KuesionerController::class, 'tandaiTerkirim'])
        ->name('kuesioner.kirim');
});

// Halaman kaprodi
Route::middleware(['auth', 'role:kaprodi,admin'])->prefix('kaprodi')->name('kaprodi.')->group(function () {
    Route::get('/dashboard', [KaprodiDashboardController::class, 'index'])->name('dashboard');
    Route::get('/rekap/unduh', [KaprodiDashboardController::class, 'unduh'])->name('rekap.unduh');
        Route::get('/hasil-kuesioner', [HasilKuesionerController::class, 'index'])->name('hasil-kuesioner');
});

// Halaman alumni
Route::middleware(['auth', 'role:alumni'])->prefix('alumni')->name('alumni.')->group(function () {
    Route::get('/dashboard', [AlumniDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profil', [ProfilAlumniController::class, 'edit'])->name('profil.edit');
    Route::post('/profil', [ProfilAlumniController::class, 'simpan'])->name('profil.simpan');

    Route::resource('pekerjaan', PekerjaanController::class)
        ->parameters(['pekerjaan' => 'pekerjaan'])
        ->except('show');

    Route::resource('donasi', DonasiController::class)
        ->parameters(['donasi' => 'donasi'])
        ->except('show');
});

// Route profil akun bawaan Breeze
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';