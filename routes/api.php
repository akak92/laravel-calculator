<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalculatorController;

// Salud de la API
Route::get('/', fn () => response()->json(['message' => 'Welcome to calculator!']));

// Endpoints de la calculadora
Route::prefix('calculator')->group(function () {
    Route::post('/suma', [CalculatorController::class, 'suma']);
    Route::post('/resta', [CalculatorController::class, 'resta']);
    Route::post('/producto', [CalculatorController::class, 'producto']);
    Route::post('/division', [CalculatorController::class, 'division']);
});
