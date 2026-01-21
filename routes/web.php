<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InternshipController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => view('welcome'))->name('home');

/*
|--------------------------------------------------------------------------
| Auth
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);

/*
|--------------------------------------------------------------------------
| Authenticated
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');

    Route::get('/profile', fn () => view('profile', [
        'user' => auth()->user()
    ]))->name('profile');

    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    /*
    |--------------------------------------------------------------------------
    | Internships (SEMUA LOGIN)
    |--------------------------------------------------------------------------
    */
    Route::get('/internships', [InternshipController::class, 'index'])
        ->name('internships.index');

    Route::get('/internships/{internship}', [InternshipController::class, 'show'])
        ->whereNumber('internship')
        ->name('internships.show');

    Route::get('/internships/{internship}/edit', [InternshipController::class, 'edit'])
        ->whereNumber('internship')
        ->name('internships.edit');

    Route::put('/internships/{internship}', [InternshipController::class, 'update'])
        ->whereNumber('internship')
        ->name('internships.update');

    /*
    |--------------------------------------------------------------------------
    | Admin Only (AKSI, BUKAN ID)
    |--------------------------------------------------------------------------
    */
    Route::middleware('admin')->group(function () {

        // CREATE — HARUS DI ATAS SEMUA {internship}
        Route::get('/internships/create', [InternshipController::class, 'create'])
            ->name('internships.create');

        Route::post('/internships', [InternshipController::class, 'store'])
            ->name('internships.store');

        Route::delete('/internships/{internship}', [InternshipController::class, 'destroy'])
            ->whereNumber('internship')
            ->name('internships.destroy');

        Route::post('/internships/{internship}/create-user', [InternshipController::class, 'createUserFromInternship'])
            ->whereNumber('internship')
            ->name('internships.create-user');
            

        // User Management
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
