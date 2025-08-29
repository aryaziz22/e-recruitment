<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ApplicationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // =========================
    // USER PROFILE
    // =========================
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');

    // Tambahkan alias update universal
    Route::put('/profile/update', [ProfileController::class, 'updateBasic'])->name('profile.update');

    Route::put('/profile/update/basic', [ProfileController::class, 'updateBasic'])->name('profile.update.basic');
    Route::put('/profile/update/contact', [ProfileController::class, 'updateContact'])->name('profile.update.contact');
    Route::put('/profile/update/experience', [ProfileController::class, 'updateExperience'])->name('profile.update.experience');
    Route::put('/profile/update/education', [ProfileController::class, 'updateEducation'])->name('profile.update.education');
    Route::put('/profile/update/skills', [ProfileController::class, 'updateSkills'])->name('profile.update.skills');
    Route::post('/profile/update-interest', [ProfileController::class, 'updateInterest'])
        ->name('profile.update.interest');
    Route::put('/profile/update/cv', [ProfileController::class, 'updateCv'])->name('profile.update.cv');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // =========================
    // APPLICATIONS
    // =========================
    Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');

    // =========================
    // COMPANY PROFILE (MASTER PERUSAHAAN)
    // =========================
    Route::get('/master/perusahaan/profil', [ProfileController::class, 'showCompany'])->name('master.perusahaan.profil');
    Route::post('/master/perusahaan/profil', [ProfileController::class, 'updateCompany'])->name('master.perusahaan.profil.update');

    // halaman edit profil perusahaan
    Route::get('/master/perusahaan/profil/edit', function () {
        return view('master.perusahaan.profile-edit');
    })->name('master.perusahaan.profil.edit');
});

require __DIR__ . '/auth.php';

$DS = DIRECTORY_SEPARATOR;
\App\Http\Controllers\Utils\RouteUtil::getRouteFromController($DS . 'Http' . $DS . 'Controllers' . $DS);
\App\Http\Controllers\Utils\RouteUtil::getRouteFromController($DS . 'DataProvider' . $DS);
