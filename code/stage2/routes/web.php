<?php
use App\Http\Controllers\PaydayController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PaydayController::class, 'health']);
Route::get('/health', [PaydayController::class, 'health']);
