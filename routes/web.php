<?php

use App\Http\controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\artikelcontroller;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\TelusuriController;

// Route::get('/', function () {
//     return view('dashboard.index');
// })->name('dashboard_user');

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::get(('/logout'), [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware(['auth', 'verified'])
        ->name('dashboard');
    Route::post('/contents', [DashboardController::class, 'store'])->name('contents.store');

    Route::get('/artikel/{id}', [ArtikelController::class, 'detail'])->name('artikel.detail');
    Route::post('/artikel/{id}/join', [ArtikelController::class, 'join'])->name('artikel.join');

    Route::get('/profile', [ProfilController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfilController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/edit', [ProfilController::class, 'update'])->name('profile.update');

    Route::get('/notifications', [NotificationController::class, 'indexs'])->name('notifications.indexs');
    Route::get('/notifications/{id}', [NotificationController::class, 'shows'])->name('notifications.shows');
    Route::post('/notifications/{id}/respond', [NotificationController::class, 'respond'])
        ->name('notifications.respond');
    Route::get('/telusuri', [TelusuriController::class, 'index'])->name('telusuri.index');
});
