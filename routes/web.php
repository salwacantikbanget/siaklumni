<?php
use App\Http\Controllers\Admin\AlumniController;
use App\Http\Controllers\Admin\PerusahaanController;
use App\Http\Controllers\Admin\InformasiProdiController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});

// Setelah login, arahkan ke dashboard sesuai peran
Route::get('/dashboard', function (Request $request) {
    return redirect('/' . $request->user()->role . '/dashboard');
})->middleware('auth')->name('dashboard');

// Halaman admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::view('/dashboard', 'admin.dashboard')->name('dashboard');

    Route::resource('informasi-prodi', InformasiProdiController::class)
        ->parameters(['informasi-prodi' => 'informasiProdi'])
        ->except('show');
});
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::view('/dashboard', 'admin.dashboard')->name('dashboard');

    Route::resource('informasi-prodi', InformasiProdiController::class)
        ->parameters(['informasi-prodi' => 'informasiProdi'])
        ->except('show');

    Route::resource('perusahaan', PerusahaanController::class)
        ->parameters(['perusahaan' => 'perusahaan'])
        ->except('show');
});

    Route::resource('alumni', AlumniController::class)
        ->parameters(['alumni' => 'alumni'])
        ->except('show');

// Halaman kaprodi
Route::middleware(['auth', 'role:kaprodi'])->prefix('kaprodi')->group(function () {
    Route::view('/dashboard', 'kaprodi.dashboard');
});

// Halaman alumni
Route::middleware(['auth', 'role:alumni'])->prefix('alumni')->group(function () {
    Route::view('/dashboard', 'alumni.dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
