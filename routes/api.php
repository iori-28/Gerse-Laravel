<?php

use App\Http\Controllers\Api\GameController;
use Illuminate\Support\Facades\Route;

Route::get('games', [GameController::class, 'index'])->name('api.games.index');
Route::get('games/{game}', [GameController::class, 'show'])
    ->name('api.games.show')
    // Laravel's default message would reveal the model class name
    ->missing(fn () => response()->json(['message' => 'Game not found.'], 404));
