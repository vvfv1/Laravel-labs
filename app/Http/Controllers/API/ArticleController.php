<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Events\NewArticleEvent;
use App\Jobs\VeryLongJob;
use App\Models\Article;
use App\Models\User;
use App\Notifications\NewArticleNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Cache;

class ArticleController extends Controller
{
    public function index()
    {
        $page = request()->get('page', 1);

        $articles = Cache::remember('articles_page_' . $page, 3600, function () {
            return Article::paginate(5);
        });

        return response()->json($articles);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Article::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|url|max:255',
        ]);

        $article = Article::create($validated);

        // Отправляем письмо через очередь
        VeryLongJob::dispatch($article);

        // Отправляем событие через Pusher
        event(new NewArticleEvent($article));

        // Находим всех читателей
        $readers = User::whereHas('role', function ($query) {
            $query->where('name', 'reader');
        })->get();

        // Отправляем уведомления читателям
        Notification::send($readers, new NewArticleNotification($article));

        // Удаляем кэш страниц новостей
        $totalPages = (int) ceil(Article::count() / 5);

        for ($page = 1; $page <= $totalPages; $page++) {
            Cache::forget('articles_page_' . $page);
        }

        return response()->json([
            'message' => 'Новость успешно добавлена!',
            'article' => $article,
        ], 201);
    }

    public function show(Article $article)
    {
        $data = Cache::rememberForever('article_' . $article->id, function () use ($article) {
            $comments = $article->comments()
                ->where('is_approved', true)
                ->with('user')
                ->get();

            return [
                'article' => $article,
                'comments' => $comments,
            ];
        });

        return response()->json($data);
    }

    public function update(Request $request, Article $article)
    {
        $this->authorize('update', $article);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|url|max:255',
        ]);

        $article->update($validated);

        Cache::flush();

        return response()->json([
            'message' => 'Новость успешно обновлена!',
            'article' => $article,
        ]);
    }

    public function destroy(Article $article)
    {
        $this->authorize('delete', $article);

        $article->delete();

        Cache::flush();

        return response()->json([
            'message' => 'Новость успешно удалена!',
        ]);
    }
}
