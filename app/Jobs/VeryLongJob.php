<?php

namespace App\Jobs;

use App\Mail\NewArticleMail;
use App\Models\Article;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class VeryLongJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $article;

    public function __construct(Article $article)
    {
        $this->article = $article;
    }

    public function handle(): void
    {
        $moderatorEmail = env('MAIL_MODERATOR_ADDRESS');

        if ($moderatorEmail) {
            Mail::to($moderatorEmail)->send(
                new NewArticleMail($this->article)
            );
        }
    }
}
