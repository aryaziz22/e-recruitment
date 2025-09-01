<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Home\LandingPageController;
use App\Http\Controllers\Master\Perusahaan\ProfileController;
use App\Http\Controllers\ProfileController as UserProfileController;
use App\Http\Controllers\Applicant\LamaranController;
use App\Http\Controllers\Home\JobController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini Anda dapat mendaftarkan rute web untuk aplikasi Anda. Rute-rute
| ini dimuat oleh RouteServiceProvider dan semuanya akan ditugaskan ke
| grup middleware "web". Buat sesuatu yang hebat!
|
*/

// Rute Publik (dapat diakses tanpa login)
// PERUBAHAN 1: Jadikan rute root ('/') menampilkan landing page.
Route::get('/', [LandingPageController::class, 'index'])->name('landing');
Route::get('/lowongan', [JobController::class, 'index'])->name('lowongan.index');


// Rute Otentikasi (login, register, logout, dll)
require __DIR__.'/auth.php';

// Rute untuk Pengguna yang Sudah Terotentikasi
Route::middleware(['auth'])->group(function () {

    // Rute Dashboard Utama
    // PERUBAHAN 2: Ganti rute dashboard menjadi '/dashboard' agar tidak konflik dengan root.
    // Setelah login, pengguna akan diarahkan ke sini.
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');

    // Rute Profil (umum untuk semua peran)
    Route::get('/profile', [UserProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [UserProfileController::class, 'edit'])->name('profile.edit');

    // Tambahkan alias update universal
    Route::put('/profile/update', [UserProfileController::class, 'updateBasic'])->name('profile.update');

    Route::put('/profile/update/basic', [UserProfileController::class, 'updateBasic'])->name('profile.update.basic');
    Route::put('/profile/update/contact', [UserProfileController::class, 'updateContact'])->name('profile.update.contact');
    Route::put('/profile/update/experience', [UserProfileController::class, 'updateExperience'])->name('profile.update.experience');
    Route::put('/profile/update/education', [UserProfileController::class, 'updateEducation'])->name('profile.update.education');
    Route::put('/profile/update/skills', [UserProfileController::class, 'updateSkills'])->name('profile.update.skills');
    Route::post('/profile/update-interest', [UserProfileController::class, 'updateInterest'])
        ->name('profile.update.interest');
    Route::put('/profile/update/cv', [UserProfileController::class, 'updateCv'])->name('profile.update.cv');
    Route::delete('/profile', [UserProfileController::class, 'destroy'])->name('profile.destroy');

    // --- Grup Rute Khusus Pelamar ---
    // Hanya pengguna dengan peran 'pelamar' yang bisa mengakses rute ini.
    Route::middleware(['role:Pelamar'])->group(function () {
        Route::get('/lamaran', [LamaranController::class, 'index'])->name('lamaran.index');
        // Tambahkan rute khusus pelamar lainnya di sini...
    });

    // --- Grup Rute Khusus Admin ---
    Route::middleware(['role:Admin'])->group(function () {
        // Rute master perusahaan
        Route::get('/master/perusahaan/lowongan', function () {
            return view('master.perusahaan.lowongan');
        })->name('master.perusahaan.lowongan');

        Route::get('/master/perusahaan/profil', [ProfileController::class, 'show'])->name('master.perusahaan.profil');
        Route::post('/master/perusahaan/profil', [ProfileController::class, 'update'])->name('master.perusahaan.profil.update');

        Route::get('/master/perusahaan/profil/edit', function () {
            return view('master.perusahaan.profile-edit');
        })->name('profile.edit.admin'); // Ganti nama agar tidak konflik

        // Rute yang dibuat secara otomatis, diasumsikan untuk admin
        $DS = DIRECTORY_SEPARATOR;
        $controllerPath = app_path('Http' . $DS . 'Controllers');
        $dataProviderPath = app_path('DataProvider');

        if (is_dir($controllerPath)) {
            \App\Http\Controllers\Utils\RouteUtil::getRouteFromController($DS . 'Http' . $DS . 'Controllers' . $DS);
        }
        if (is_dir($dataProviderPath)) {
            \App\Http\Controllers\Utils\RouteUtil::getRouteFromController($DS . 'DataProvider' . $DS);
        }
    });
});
