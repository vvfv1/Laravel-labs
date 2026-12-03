<?php

namespace App\Console\Commands;

use App\Models\ArticleView;
use App\Models\Comment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendDailyStatistics extends Command
{
    protected $signature = 'stats:send';

    protected $description = 'Отправка ежедневной статистики сайта модератору';

    public function handle(): int
    {
        // Количество просмотров новостей за сегодня
        $viewsCount = ArticleView::whereDate('created_at', today())->count();

        // Количество новых комментариев за сегодня
        $commentsCount = Comment::whereDate('created_at', today())->count();

        // Отправка статистики модератору
        Mail::raw(
            "Статистика сайта за " . today()->format('d.m.Y') . "\n\n" .
            "Количество просмотров новостей: {$viewsCount}\n" .
            "Количество новых комментариев: {$commentsCount}",
            function ($message) {
                $message->to(env('MAIL_MODERATOR_ADDRESS'))
                    ->subject('Ежедневная статистика сайта');
            }
        );

        $this->info('Статистика успешно отправлена модератору.');

        return self::SUCCESS;
    }
}
