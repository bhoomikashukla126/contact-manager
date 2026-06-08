<?php

use App\Http\Controllers\Auth\CentralAuthController;
use App\Http\Controllers\ContactController;
use App\Http\Middleware\EnsureCentralAuthenticated;
use App\Http\Middleware\EnsureWorkspaceCanEdit;
use Illuminate\Support\Facades\Route;

Route::get('/auth/callback', [CentralAuthController::class, 'callback'])->name('auth.callback');
Route::post('/logout', [CentralAuthController::class, 'logout'])->name('auth.logout');

Route::middleware(EnsureCentralAuthenticated::class)->group(function () {
    Route::get('/', [ContactController::class, 'index'])->name('contacts.index');

    Route::middleware(EnsureWorkspaceCanEdit::class)->group(function () {
        Route::get('/contacts/create', [ContactController::class, 'create'])->name('contacts.create');
        Route::post('/contacts', [ContactController::class, 'store'])->name('contacts.store');
        Route::get('/contacts/{contact}/edit', [ContactController::class, 'edit'])->name('contacts.edit');
        Route::put('/contacts/{contact}', [ContactController::class, 'update'])->name('contacts.update');
        Route::delete('/contacts/{contact}', [ContactController::class, 'destroy'])->name('contacts.destroy');
    });
});
