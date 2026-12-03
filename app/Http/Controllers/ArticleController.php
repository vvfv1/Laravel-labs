<?php

namespace App\Http\Controllers;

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

        return view('articles.index', compact('articles'));
    }

    public function create()
    {
        $this->authorize('create', Article::class);

        return view('articles.create');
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

        // Удаляем кэш всех страниц новостей
        $totalPages = (int) ceil(Article::count() / 5);

        for ($page = 1; $page <= $totalPages; $page++) {
            Cache::forget('articles_page_' . $page);
        }

        return redirect()
            ->route('articles.index')
            ->with('success', 'Новость успешно добавлена!');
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

        $article = $data['article'];
        $comments = $data['comments'];

        return view('articles.show', compact('article', 'comments'));
    }

    public function edit(Article $article)
    {
        $this->authorize('update', $article);

        return view('articles.edit', compact('article'));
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

        // Полностью очищаем кэш
        Cache::flush();

        return redirect()
            ->route('articles.index')
            ->with('success', 'Новость успешно обновлена!');
    }

    public function destroy(Article $article)
    {
        $this->authorize('delete', $article);

        $article->delete();

        // Полностью очищаем кэш
        Cache::flush();

        return redirect()
            ->route('articles.index')
            ->with('success', 'Новость успешно удалена!');
    }
}
