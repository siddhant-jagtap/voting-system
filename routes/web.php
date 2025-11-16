<?php

use App\Http\Controllers\CandidateRegistrationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;


Route::middleware
Route::view('/', 'home');
Route::get('/dashboard', [DashboardController::class, 'index']);
Route::view('/welcome', 'components.welcome');

Route::prefix('auth')->group(function () {
    Route::get('/signup', [RegisteredUserController::class, 'create']);
    Route::post('/signup', [RegisteredUserController::class, 'store']);

    Route::get('/login', [SessionController::class, 'create']);
    Route::post('/login', [SessionController::class, 'store']);
    Route::post('/logout', [SessionController::class, 'destroy']);
});

Route::post('/candidateRegistration', [CandidateRegistrationController::class, 'store']);

Route::get('/candidate-registration', function () {
    return view('candidate-registration-form');
});
