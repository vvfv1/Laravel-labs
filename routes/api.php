<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ArticleController;

// Регистрация
Route::post('/register', [AuthController::class, 'register']);

// Авторизация
Route::post('/login', [AuthController::class, 'login']);

// Просмотр новостей
Route::get('/articles', [ArticleController::class, 'index']);
Route::get('/articles/{article}', [ArticleController::class, 'show']);

// Маршруты для авторизованных пользователей
Route::middleware('auth:sanctum')->group(function () {

    // Выход из аккаунта
    Route::post('/logout', [AuthController::class, 'logout']);

    // Добавление новости
    Route::post('/articles', [ArticleController::class, 'store']);

    // Редактирование новости
    Route::put('/articles/{article}', [ArticleController::class, 'update']);

    // Удаление новости
    Route::delete('/articles/{article}', [ArticleController::class, 'destroy']);
});
