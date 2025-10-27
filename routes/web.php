<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\VerifyCodeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ConversationController;
use App\Http\Controllers\MessageController;

Route::get('/', function () {
    return view('welcome');
});
Route::middleware('guest')->group(function () {
    Route::get('register', [RegisterController::class, 'create'])->name('register');
    Route::post('register', [RegisterController::class, 'store']);
    Route::get('/verify/registration', [VerifyCodeController::class, 'showRegistration'])->name('verify.registration.show');
    Route::post('/verify/registration', [VerifyCodeController::class, 'submitRegistration'])
        ->middleware('throttle:verify-codes')
        ->name('verify.registration.submit');
    Route::get('/verify/registration/resend', [VerifyCodeController::class, 'resendRegistration'])
        ->middleware('throttle:resend-codes')
        ->name('verify.registration.resend');
    Route::get('/verify/login', [VerifyCodeController::class, 'showLogin'])
        ->name('verify.login.show');
    Route::post('/verify/login', [VerifyCodeController::class, 'submitLogin'])
        ->middleware('throttle:verify-codes')
        ->name('verify.login.submit');
    Route::get('/verify/login/resend', [VerifyCodeController::class, 'resendLogin'])
        ->middleware('throttle:resend-codes')
        ->name('verify.login.resend');
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store']);
});
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Posts (unchanged)
    Route::resource('posts', PostController::class);

    // Conversations
    Route::get('/conversations', [ConversationController::class, 'index'])->name('conversations.index');
    Route::get('/conversations/create', [ConversationController::class, 'create'])->name('conversations.create'); // NEW
    Route::post('/conversations', [ConversationController::class, 'store'])->name('conversations.store');
    Route::get('/conversations/{conversation}', [ConversationController::class, 'show'])->name('conversations.show');
    Route::patch('/conversations/{conversation}', [ConversationController::class, 'update'])->name('conversations.update');

    // Participants
    Route::post('/conversations/{conversation}/participants', [ConversationController::class, 'addParticipants'])
        ->name('conversations.participants.add');
    Route::delete('/conversations/{conversation}/participants/{user}', [ConversationController::class, 'removeParticipant'])
        ->name('conversations.participants.remove');

    // Read receipts
    Route::post('/conversations/{conversation}/read', [ConversationController::class, 'markRead'])
        ->name('conversations.read');

    // Messages
    Route::post('/conversations/{conversation}/messages', [MessageController::class, 'store'])
        ->middleware('throttle:messages')
        ->name('messages.store');
    Route::patch('/messages/{message}', [MessageController::class, 'update'])->name('messages.update');
    Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');
});

Route::post('logout', [LoginController::class, 'destroy'])
    ->middleware('auth')->name('logout');