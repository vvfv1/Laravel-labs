<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function show(Request $request, string $notification)
    {
        // Ищем уведомление только среди уведомлений текущего пользователя
        $userNotification = $request->user()
            ->notifications()
            ->where('id', $notification)
            ->firstOrFail();

        // Отмечаем уведомление как прочитанное
        $userNotification->markAsRead();

        // Получаем ID статьи из уведомления
        $articleId = $userNotification->data['article_id'];

        // Перенаправляем пользователя на статью
        return redirect()->route('articles.show', $articleId);
    }
}