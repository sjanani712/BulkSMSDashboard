<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SmsController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('sms-dashboard');
    })->name('dashboard');

    Route::get('/send-sms', function () {
        return view('send-sms-new');
    })->name('send-sms');

    Route::post('/send-sms', [SmsController::class, 'store'])->name('send-sms.store');

    Route::get('/reports', function () {
        return view('reports');
    })->name('reports');

    Route::get('/settings', function () {
        return view('settings');
    })->name('settings');

    Route::get('/sender-id', function () {
        return view('sender-id');
    })->name('sender-id');

    Route::get('/templates', function () {
        return view('templates');
    })->name('templates');

    Route::get('/send-message', function () {
        return Inertia::render('SendMessage');
    })->name('send-message');

    Route::get('/message-history', function () {
        return Inertia::render('MessageHistory');
    })->name('message-history');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
