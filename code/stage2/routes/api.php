<?php

use App\Http\Controllers\PaydayController;
use App\Http\Middleware\SimulationToken;
use Illuminate\Support\Facades\Route;

Route::post('/incomes', [PaydayController::class, 'income']);
Route::put('/allocation-rules', [PaydayController::class, 'saveRules']);
Route::post('/distributions/preview', [PaydayController::class, 'preview']);
Route::post('/transfers/simulate', [PaydayController::class, 'simulate'])->middleware(SimulationToken::class);
Route::get('/transactions', [PaydayController::class, 'history']);
Route::get('/transactions/{id}', [PaydayController::class, 'detail'])->whereNumber('id');
