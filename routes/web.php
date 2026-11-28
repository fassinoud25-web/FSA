<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EpreuveController as AdminEpreuveController;
use App\Http\Controllers\Admin\FiliereController as AdminFiliereController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\MatiereController as AdminMatiereController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\Public\FiliereController as PublicFiliereController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\MatiereController as PublicMatiereController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/filieres/{filiere:slug}', [PublicFiliereController::class, 'show'])->name('filieres.show');
Route::get('/filieres/{filiere:slug}/matieres/{matiere:code}', [PublicMatiereController::class, 'show'])
    ->name('filieres.matieres.show');
Route::get('/telecharger/{epreuve}', DownloadController::class)->name('epreuves.download');

Route::get('/admin/login', [LoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [LoginController::class, 'store'])
    ->middleware('throttle:login')
    ->name('admin.login.store');
Route::post('/admin/logout', [LoginController::class, 'logout'])->name('admin.logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('filieres', AdminFiliereController::class)->except('show');
    Route::resource('matieres', AdminMatiereController::class)->except('show');
    Route::resource('epreuves', AdminEpreuveController::class)
        ->parameters(['epreuves' => 'epreuve'])
        ->except('show');
});
