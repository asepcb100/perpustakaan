<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\MemberAuthController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest:member')->group(function () {
    Route::get('login', [MemberAuthController::class, 'showLogin'])
        ->name('login');

    Route::post('login', [MemberAuthController::class, 'login']);

    Route::get('daftar', [MemberAuthController::class, 'showRegister'])
        ->name('member.register');

    Route::post('daftar', [MemberAuthController::class, 'register'])
        ->name('member.register.store');

    Route::get('auth/google/redirect', [MemberAuthController::class, 'redirectToGoogle'])
        ->name('google.redirect');

    Route::get('auth/google/callback', [MemberAuthController::class, 'handleGoogleCallback'])
        ->name('google.callback');
});

Route::middleware('guest:web')->group(function () {
    Route::get('panel/login', [AuthenticatedSessionController::class, 'create'])
        ->name('admin.login');

    Route::post('panel/login', [AuthenticatedSessionController::class, 'store'])
        ->name('admin.login.store');

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});

Route::post('member/logout', [MemberAuthController::class, 'logout'])
    ->middleware('auth:member')
    ->name('member.logout');
