<?php

use App\Http\Controllers\CandidateRegistrationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ElectionController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\SessionController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth:sanctum',])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');
    Route::view('/welcome', 'components.welcome')->middleware(['auth', 'verified']);

    Route::get('/email/verify', function () {
        return view('verification.notice');
    })->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();

        return redirect('/dashboard');
    })->middleware(['signed'])->name('verification.verify');

    Route::view('/createElection', 'components.create-election')->can('admin');
    Route::post('/createElection', [ElectionController::class, 'store']);
});

Route::view('/home', 'home');
Route::view('/', 'home');



Route::prefix('auth')->group(function () {
    Route::get('/signup', [RegisteredUserController::class, 'create']);
    Route::post('/signup', [RegisteredUserController::class, 'store']);

    Route::get('/login', [SessionController::class, 'create']);
    Route::post('/login', [SessionController::class, 'store']);
    Route::post('/logout', [SessionController::class, 'destroy']);
});

Route::post('/candidateRegistration', [CandidateRegistrationController::class, 'store']);
Route::get('/candidateRegistration', [CandidateRegistrationController::class, 'create']);

