<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\SleepController;
use App\Http\Controllers\ProgressPhotoController;
use App\Http\Controllers\GoalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WaterController;
use App\Http\Controllers\CalorieCalculatorController;
use App\Http\Controllers\BiographyController;


// Главная страница
Route::get('/', function () {
    return view('welcome');
});

// Dashboard с прогресс-фотками, историями и KPI
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// AJAX маршруты для пагинации
Route::get('/meal-logs', [DashboardController::class, 'mealLogsAjax'])
    ->middleware(['auth', 'verified'])
    ->name('meal.logs.ajax');

Route::get('/sleep-logs', [DashboardController::class, 'sleepLogsAjax'])
    ->middleware(['auth', 'verified'])
    ->name('sleep.logs.ajax');

// Защищенные маршруты для авторизованных пользователей
Route::middleware('auth')->group(function () {

    // Профиль
    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

    // Трекер еды
    Route::prefix('tracker/foods')->group(function () {
        Route::get('/', [FoodController::class, 'index'])->name('foods.index');
        Route::post('/calculate', [FoodController::class, 'calculate'])->name('foods.calculate');
        Route::get('/history', [FoodController::class, 'history'])->name('foods.history');
    });

    // Трекер сна
    Route::prefix('tracker/sleep')->group(function () {
        Route::get('/', [SleepController::class, 'index'])->name('sleep.index');
        Route::post('/', [SleepController::class, 'store'])->name('sleep.store');
    });

    // Прогресс-фотки
    Route::prefix('progress-photos')->group(function () {
        Route::get('/', [ProgressPhotoController::class, 'index'])->name('progress.index');
        Route::post('/', [ProgressPhotoController::class, 'store'])->name('progress.store');
        Route::patch('/{progress}', [ProgressPhotoController::class, 'update'])->name('progress.update');
        Route::delete('/{progress}', [ProgressPhotoController::class, 'destroy'])->name('progress.destroy');
    });

    // Цели пользователя
    Route::prefix('goals')->group(function () {
        Route::get('/', [GoalController::class, 'index'])->name('goals.index');
        Route::get('/create', [GoalController::class, 'create'])->name('goals.create');
        Route::post('/', [GoalController::class, 'store'])->name('goals.store');
        Route::get('/{goal}/log', [GoalController::class, 'log'])->name('goals.log');
        Route::post('/{goal}/log', [GoalController::class, 'storeLog'])->name('goals.storeLog');
        Route::patch('/{goal}', [GoalController::class, 'update'])->name('goals.update');
        Route::delete('/{goal}', [GoalController::class, 'destroy'])->name('goals.destroy');
    });

    // Трекер воды
    Route::prefix('tracker/water')->group(function () {
        Route::get('/', [WaterController::class, 'index'])->name('water.index');
        Route::post('/', [WaterController::class, 'store'])->name('water.store');
    });

    
    Route::middleware(['auth'])->group(function () {
       Route::get('/calories', [CalorieCalculatorController::class, 'index'])->name('calories.index');
       Route::post('/calories', [CalorieCalculatorController::class, 'calculate'])->name('calories.calculate'); 
    });

    Route::middleware('auth')->group(function () {
       Route::get('/biography', [BiographyController::class, 'edit'])->name('biography.edit');
       Route::patch('/biography', [BiographyController::class, 'update'])->name('biography.update');
});

});

// Аутентификация (login, register, logout)
require __DIR__.'/auth.php';
