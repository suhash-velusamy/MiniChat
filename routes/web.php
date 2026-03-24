<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Route;

// Redirect root to chat or login
Route::get('/', function () {
    return redirect()->route('login');
});

// Guest routes (Authentication)
Route::middleware('guest')->group(function () {
    Route::get('register', [RegisterController::class, 'create'])->name('register');
    Route::post('register', [RegisterController::class, 'store']);

    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    // Chat application routes
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/get-users', [ChatController::class, 'getUsers'])->name('chat.getUsers');
    Route::get('/get-messages/{userId}', [ChatController::class, 'getMessages'])->name('chat.getMessages');
    Route::post('/send-message', [ChatController::class, 'sendMessage'])->name('chat.sendMessage');
    Route::post('/delete-message/{messageId}', [ChatController::class, 'deleteMessage'])->name('chat.deleteMessage');
    Route::post('/edit-message/{messageId}', [ChatController::class, 'editMessage'])->name('chat.editMessage');
    Route::post('/forward-message', [ChatController::class, 'forwardMessage'])->name('chat.forwardMessage');
});
