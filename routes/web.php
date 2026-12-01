<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\LinksAdminController;
use App\Http\Controllers\LinksController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::get('/link/{code}', [LinksController::class, 'redirect'])->name('links.redirect');
Route::post('/link/{code}/password', [LinksController::class, 'verifyPassword'])
    ->name('links.password.verify');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::get('/links', [LinksController::class, 'index'])->name('links.index');
    Route::get('/links/create', [LinksController::class, 'create'])->name('links.create');
    Route::post('/links', [LinksController::class, 'store'])
        ->name('links.store')
        ->middleware('throttle:create-link');
    Route::get('/links/{link}/edit', [LinksController::class, 'edit'])->name('links.edit');
    Route::put('/links/{link}', [LinksController::class, 'update'])->name('links.update');
    Route::get('/links/{link}', [LinksController::class, 'show'])->name('links.show');
    Route::delete('/links/{link}', [LinksController::class, 'destroy'])->name('links.destroy');

    Route::middleware(['admin'])->group(function () {
        Route::get('/admin', [LinksAdminController::class, 'index'])->name('admin');
        Route::inertia('/admin/links/create', 'links/admin/create')->name('admin.links.create');
        Route::get('/admin/links/{link}/edit', [LinksAdminController::class, 'edit']);
        Route::put('/admin/links/{link}', [LinksAdminController::class, 'update']);
        Route::post('/admin/links', [LinksAdminController::class, 'store'])
            ->middleware('throttle:create-link');
        Route::delete('/admin/links/{link}', [LinksAdminController::class, 'destroy']);
        Route::get('/admin/links/{link}', [LinksAdminController::class, 'show']);

        Route::get('users', [UsersController::class, 'index'])->name('users.index');
        Route::get('users/create', [UsersController::class, 'create'])->name('users.create');
        Route::post('users', [UsersController::class, 'store'])->name('users.store');
        Route::get('users/{user}/edit', [UsersController::class, 'edit'])->name('users.edit');
        Route::put('users/{user}', [UsersController::class, 'update'])->name('users.update');
        Route::delete('users/{user}', [UsersController::class, 'destroy'])->name('users.destroy');
        Route::get('users/{user}', [UsersController::class, 'show'])->name('users.show');
    });

});

Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])
    ->name('google.callback');

require __DIR__.'/settings.php';
