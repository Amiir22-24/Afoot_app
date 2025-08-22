<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\GoalController;

Route::get('/', [TeamController::class, 'index'])->name('teams.index');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::resource('team', TeamController::class);
Route::resource('player', PlayerController::class);
Route::resource('game', GameController::class);
Route::resource('goal', GoalController::class)->only(['create', 'store']);

Route::middleware('auth')->group(function () {
    Route::get('/teams/create', [TeamController::class, 'create'])->name('team.create');
    Route::post('/teams', [TeamController::class, 'store'])->name('team.store');
    Route::get('game/create', [GameController::class, 'create'])->name('game.create');
    Route::post('game', [GameController::class, 'store'])->name('game.store');
    Route::get('game/{game}/edit', [GameController::class, 'edit'])->name('game.edit');
    Route::put('game/{game}', [GameController::class, 'update'])->name('game.update');
    Route::delete('game/{game}', [GameController::class, 'destroy'])->name('game.destroy');
    Route::get('/game/{game}/goal/create', [GoalController::class, 'create'])->name('goal.create');
    Route::post('/game/{game}/goal', [GoalController::class, 'store'])->name('goal.store');
});