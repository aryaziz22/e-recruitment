<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Home\LandingPageController;
use App\Http\Controllers\Master\Perusahaan\ProfileController; 
use Illuminate\Support\Facades\Route;

Route::get('/', function() {
    return redirect()->route('landing');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/landing', [LandingPageController::class, 'index'])->name('landing');


// Route untuk halaman lowongan perusahaan
Route::get('/master/perusahaan/lowongan', function () {
    return view('master.perusahaan.lowongan');
})->name('master.perusahaan.lowongan');

// Alias untuk lowongan.index (agar tidak error jika ada yang pakai name ini)
Route::get('/lowongan', function () {
    return view('home.lowongan');
})->name('lowongan.index');

// Contoh route untuk profil perusahaan
Route::get('/perusahaan', function () {
    return view('home.perusahaan');
})->name('perusahaan.index');

// Profil Perusahaan
Route::get('/master/perusahaan/profil', [ProfileController::class, 'show'])->name('master.perusahaan.profil');
Route::post('/master/perusahaan/profil', [ProfileController::class, 'update'])->name('master.perusahaan.profil.update');

// Route untuk halaman edit profil perusahaan
Route::get('/master/perusahaan/profil/edit', function () {
    return view('master.perusahaan.profile-edit');
})->name('profile.edit');

require __DIR__.'/auth.php';

$DS = DIRECTORY_SEPARATOR;
\App\Http\Controllers\Utils\RouteUtil::getRouteFromController($DS . 'Http' . $DS . 'Controllers' . $DS);
\App\Http\Controllers\Utils\RouteUtil::getRouteFromController($DS . 'DataProvider' . $DS);
