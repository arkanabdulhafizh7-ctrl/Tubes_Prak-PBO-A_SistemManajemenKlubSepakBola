<?php

use App\Http\Controllers\ClubController;
use App\Http\Controllers\MatchController;
use App\Http\Controllers\PlayerController;
use Illuminate\Support\Facades\Route;

Route::get('/club', [ClubController::class, 'show']);

Route::get('/players', [PlayerController::class, 'index']);
Route::post('/players', [PlayerController::class, 'store']);
Route::get('/players/{id}', [PlayerController::class, 'show'])->whereNumber('id');
Route::delete('/players/{id}', [PlayerController::class, 'destroy'])->whereNumber('id');

Route::get('/matches', [MatchController::class, 'index']);
Route::post('/matches', [MatchController::class, 'store']);
Route::put('/matches/{id}/result', [MatchController::class, 'finish'])->whereNumber('id');