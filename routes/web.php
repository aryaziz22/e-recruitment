<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Home\LandingPageController;
use App\Http\Controllers\Home\JobController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
});

Route::get('/landing', [LandingPageController::class, 'index']);
// Contoh route untuk lowongan
Route::get('/lowongan', [JobController::class, 'index'])->name('lowongan.index');

// Contoh route untuk profil perusahaan
Route::get('/perusahaan', function () {
    return view('home.perusahaan');
})->name('perusahaan.index');

require __DIR__.'/auth.php';

$DS = DIRECTORY_SEPARATOR;
\App\Http\Controllers\Utils\RouteUtil::getRouteFromController($DS . 'Http' . $DS . 'Controllers' . $DS);
\App\Http\Controllers\Utils\RouteUtil::getRouteFromController($DS . 'DataProvider' . $DS);
