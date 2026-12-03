<?php

use App\Http\Controllers\MainController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NotificationController;

// Главная страница
Route::get('/', [MainController::class, 'index'])->name('home');

Route::get('/galery/{id}', [MainController::class, 'galery']);

// Страница "О нас"
Route::get('/about', function () {
    return view('about');
})->name('about');

// Страница "Контакты"
Route::get('/contacts', function () {
    $contacts = [
        ['name' => 'Email', 'value' => 'vvfv1@yandex.ru'],
        ['name' => 'Телефон', 'value' => '+7 (912) 326-01-28'],
        ['name' => 'Адрес', 'value' => 'Москва, Россия']
    ];

    return view('contacts', [
        'contacts' => $contacts
    ]);
})->name('contacts');

// Новости
Route::get('/articles', [ArticleController::class, 'index'])
    ->name('articles.index');

// Операции для авторизованных пользователей
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/articles/create', [ArticleController::class, 'create'])
        ->name('articles.create');

    Route::post('/articles', [ArticleController::class, 'store'])
        ->name('articles.store');

    Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])
        ->name('articles.edit');

    Route::put('/articles/{article}', [ArticleController::class, 'update'])
        ->name('articles.update');

    Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])
        ->name('articles.destroy');

    // Добавление комментария
    Route::post('/articles/{article}/comments', [CommentController::class, 'store'])
        ->name('comments.store');

    // Удаление комментария
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])
        ->name('comments.destroy');

    // Просмотр уведомления и отметка о прочтении
    Route::get('/notifications/{notification}', [NotificationController::class, 'show'])
        ->name('notifications.show');

    // Панель модерации — только для модератора
    Route::middleware('can:moderate-comments')->group(function () {

        Route::get('/moderation/comments', [CommentController::class, 'moderationIndex'])
            ->name('comments.moderation');

        // Принять комментарий
        Route::patch('/moderation/comments/{comment}/approve', [CommentController::class, 'approve'])
            ->name('comments.approve');

        // Отклонить комментарий
        Route::delete('/moderation/comments/{comment}/reject', [CommentController::class, 'reject'])
            ->name('comments.reject');
    });

    // Выход из аккаунта
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

// Просмотр отдельной новости
Route::get('/articles/{article}', [ArticleController::class, 'show'])
    ->middleware('track.article.views')
    ->name('articles.show');

// Регистрация
Route::get('/register', [AuthController::class, 'showRegistrationForm'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');

// Авторизация
Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.store');
