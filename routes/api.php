<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\WaitlistController;
use Illuminate\Support\Facades\Route;

// Única rota sem token: troca e-mail e senha por um token de acesso.
Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('auth.login');

// As rotas de dados exigem, além do token, a permissão marcada no painel (`permission:<chave de api_permissions>`).
Route::middleware(['auth:sanctum', 'throttle:120,1'])->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');

    Route::get('/waitlist', [WaitlistController::class, 'index'])->middleware('permission:waitlist.read')->name('waitlist.index');
    Route::get('/waitlist/count', [WaitlistController::class, 'count'])->middleware('permission:waitlist.read')->name('waitlist.count');
    Route::post('/waitlist', [WaitlistController::class, 'store'])->middleware(['permission:waitlist.write', 'throttle:60,1,post:waitlist|'])->name('waitlist.store');
});
