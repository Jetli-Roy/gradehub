<?php

use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\GradeController;
use Illuminate\Support\Facades\Route;

// TODO: protect with Sanctum (auth:sanctum) once the auth flow is finished.
Route::get('/messages/{user}', [ChatController::class, 'index'])->name('api.messages.index');
Route::post('/messages', [ChatController::class, 'store'])->name('api.messages.store');
Route::get('/my-grades', [GradeController::class, 'index'])->name('api.grades.index');
