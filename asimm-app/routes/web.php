<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// Site public (visiteurs) : servi par Laravel, par exemple http://localhost:8000/index.html
Route::get('/{page}', [SiteController::class, 'page'])
    ->whereIn('page', ['index.html', 'membership.html', 'career.html', 'service-details.html', 'starter-page.html', 'sponsership.html', 'private_politique.html', 'style.css']);
Route::get('/assets/{path}', [SiteController::class, 'asset'])->where('path', '.*');

// Calendrier public : calendrier.html rempli avec les événements publiés
Route::get('/calendrier.html', [EventController::class, 'calendrierPublic'])->name('events.calendar');
Route::redirect('/calendrier', '/calendrier.html');

// Images des événements (envoyées depuis l'administration)
Route::get('/images-evenements/{fichier}', [SiteController::class, 'imageEvenement'])->name('events.image');

// Pages des membres connectés
Route::middleware('auth')->group(function () {

    Route::redirect('/', '/dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::redirect('/dashboard', '/dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Espace administration : toutes les URL commencent par /admin et les noms par "admin."
Route::prefix('admin')->name('admin.')->group(function () {

    // Connexion admin, accessible seulement aux visiteurs non connectés
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'create'])->name('login');
        // Limité à 5 tentatives par minute contre les attaques par force brute
        Route::post('login', [AuthController::class, 'store'])
            ->middleware('throttle:5,1')
            ->name('login.store');

    });

    // Déconnexion admin
    Route::post('logout', [AuthController::class, 'destroy'])
        ->middleware('auth')
        ->name('logout');

    // Pages protégées : il faut être connecté ET administrateur
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/events', [EventController::class, 'index'])->name('events.index');
        Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
        Route::post('/events', [EventController::class, 'store'])->name('events.store');
        Route::get('/events/{id}', [EventController::class, 'show'])->name('events.show');
        Route::get('/events/{id}/edit', [EventController::class, 'edit'])->name('events.edit');
        Route::put('/events/{id}', [EventController::class, 'update'])->name('events.update');
        Route::delete('/events/{id}', [EventController::class, 'destroy'])->name('events.destroy');
    });

});

require __DIR__.'/auth.php';
