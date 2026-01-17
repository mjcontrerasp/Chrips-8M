<?php

use App\Http\Controllers\BuloController;
use App\Http\Controllers\Auth\Register;
use App\Http\Controllers\Auth\Login;
use App\Http\Controllers\Auth\Logout;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Home (pública)
|--------------------------------------------------------------------------
*/

Route::get('/', [BuloController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Auth (guest)
|--------------------------------------------------------------------------
*/

Route::view('/register', 'auth.register')
    ->middleware('guest')
    ->name('register');

Route::post('/register', Register::class)
    ->middleware('guest');

Route::view('/login', 'auth.login')
    ->middleware('guest')
    ->name('login');

Route::post('/login', Login::class)
    ->middleware('guest');

/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/

Route::post('/logout', Logout::class)
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Bulos (protegidos)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::post('/bulos', [BuloController::class, 'store']);
    Route::get('/bulos/{bulo}/edit', [BuloController::class, 'edit']);
    Route::put('/bulos/{bulo}', [BuloController::class, 'update']);
    Route::delete('/bulos/{bulo}', [BuloController::class, 'destroy']);
});
