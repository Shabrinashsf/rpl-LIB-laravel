<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\PingController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\WaitlistController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    Route::get('ping', [PingController::class, 'ping']);

    Route::post('auth', [AuthController::class, 'register']);
    Route::post('auth/login', [AuthController::class, 'login']);
    Route::post('auth/send-verification-email', [AuthController::class, 'sendVerificationEmail']);
    Route::get('auth/verify-email', [AuthController::class, 'verifyEmail'])->name('verification.verify');
    Route::post('auth/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('auth/reset-password', [AuthController::class, 'resetPassword'])->name('password.reset');

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('auth/me', [AuthController::class, 'me']);
        Route::patch('auth/update', [AuthController::class, 'update']);

        Route::get('books', [BookController::class, 'list']);
        Route::get('books/{id}', [BookController::class, 'show']);
        Route::post('books', [BookController::class, 'create'])->middleware('role:Admin');
        Route::patch('books/{id}', [BookController::class, 'update'])->middleware('role:Admin');
        Route::delete('books/{id}', [BookController::class, 'delete'])->middleware('role:Admin');

        Route::post('tags', [TagController::class, 'create'])->middleware('role:Admin');
        Route::get('tags', [TagController::class, 'list'])->middleware('role:Admin');
        Route::get('tags/{id}', [TagController::class, 'show'])->middleware('role:Admin');
        Route::put('tags/{id}', [TagController::class, 'update'])->middleware('role:Admin');
        Route::delete('tags/{id}', [TagController::class, 'delete'])->middleware('role:Admin');

        Route::post('borrows', [BorrowController::class, 'create']);
        Route::get('borrows/me', [BorrowController::class, 'myBorrows']);
        Route::get('borrows', [BorrowController::class, 'list'])->middleware('role:Admin');
        Route::get('borrows/{id}', [BorrowController::class, 'show'])->middleware('role:Admin');
        Route::patch('borrows/{id}', [BorrowController::class, 'update'])->middleware('role:Admin');

        Route::post('waitlists', [WaitlistController::class, 'join']);
        Route::get('waitlists/me', [WaitlistController::class, 'myWaitlists']);
        Route::patch('waitlists/{id}/claim', [WaitlistController::class, 'claim']);
        Route::get('waitlists', [WaitlistController::class, 'list'])->middleware('role:Admin');
        Route::get('waitlists/{id}', [WaitlistController::class, 'show'])->middleware('role:Admin');

        Route::get('assets/{path}', [FileController::class, 'serve'])->where('path', '.*');
    });
});