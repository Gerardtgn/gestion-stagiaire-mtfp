<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StagiaireController;
use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\AlerteController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DepartementController;
use App\Http\Controllers\EncadreurController;

// Route::middleware()->group(function () {
    Route::middleware('auth')->get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::middleware('auth')->get('/archives', [StagiaireController::class, 'archive'])->name('archives.index');
    Route::middleware('auth')->put('/archives/{stagiaire}', [StagiaireController::class, 'archiver'])->name('archives.archiver');
    Route::middleware('auth')->put('/archives/{stagiaire}/restore', [StagiaireController::class, 'restorer'])->name('archives.restorer');
    Route::middleware('auth')->resource('stagiaires', StagiaireController::class);

    Route::middleware('auth')->get('/alertes', [AlerteController::class, 'index'])->name('alertes.index');
    Route::middleware('auth')->put('/profile', [UserController::class, 'update'])->name('profile.update');
    Route::middleware('auth')->get('/profile', [UserController::class, 'me'])->name('profile.index');
    Route::middleware('auth')->put('/profile/password', [UserController::class, 'updatePassword'])->name('profile.password.update');
// });

Route::get('/login', [AuthController::class, 'loginPage'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Mot de passe oublié
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])
    ->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
    ->name('password.email');

// Réinitialisation du mot de passe
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])
    ->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])
    ->name('password.update');



/*
|--------------------------------------------------------------------------
| Routes Départements (AJAX)
|--------------------------------------------------------------------------
*/

Route::post('/departements/ajax', [DepartementController::class, 'storeAjax'])
    ->name('departements.store-ajax');

/*
|--------------------------------------------------------------------------
| Routes Encadreurs (AJAX)
|--------------------------------------------------------------------------
*/

Route::post('/encadreurs/ajax', [EncadreurController::class, 'storeAjax'])
    ->name('encadreurs.store-ajax');


