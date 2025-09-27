<?php

use App\Http\Controllers\Api\AnswerController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PhaseController;
use App\Http\Controllers\Api\QuestionController;
use App\Http\Controllers\Api\ThemeController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('api')->group(function () {
    
    // Authentication routes
    Route::prefix('auth')->group(function () {
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/register', [AuthController::class, 'register']);
        Route::put('/profile/{id}', [AuthController::class, 'updateProfile']);
    });

    // Phases routes
    Route::prefix('phases')->group(function () {
        Route::get('/', [PhaseController::class, 'index']);
        Route::post('/', [PhaseController::class, 'store']);
        Route::get('/{id}', [PhaseController::class, 'show']);
        Route::put('/{id}', [PhaseController::class, 'update']);
        Route::delete('/{id}', [PhaseController::class, 'destroy']);
    });

    // Themes routes
    Route::prefix('themes')->group(function () {
        Route::get('/', [ThemeController::class, 'index']);
        Route::post('/', [ThemeController::class, 'store']);
        Route::get('/phase/{phaseId}', [ThemeController::class, 'getByPhase']);
        Route::get('/{id}', [ThemeController::class, 'show']);
        Route::put('/{id}', [ThemeController::class, 'update']);
        Route::delete('/{id}', [ThemeController::class, 'destroy']);
    });

    // Questions routes
    Route::prefix('questions')->group(function () {
        Route::get('/', [QuestionController::class, 'index']);
        Route::post('/', [QuestionController::class, 'store']);
        Route::get('/theme/{themeId}', [QuestionController::class, 'getByTheme']);
        Route::get('/{id}', [QuestionController::class, 'show']);
        Route::put('/{id}', [QuestionController::class, 'update']);
        Route::delete('/{id}', [QuestionController::class, 'destroy']);
    });

    // Answers routes
    Route::prefix('answers')->group(function () {
        Route::post('/submit', [AnswerController::class, 'submitAnswers']);
        Route::get('/stats/{userId}', [AnswerController::class, 'getUserStats']);
        Route::post('/reset', [AnswerController::class, 'resetUserProgress']);
    });
});

// Test route
Route::get('/test', function () {
    return response()->json(['message' => 'API Quiz fonctionne correctement!']);
});