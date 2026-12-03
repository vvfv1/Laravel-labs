<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    // Добавление нового комментария
    public function store(Request $request, Article $article)
    {
        $this->authorize('create', Comment::class);

        $validated = $request->validate([
            'body' => 'required|string|max:2000',
        ]);

        $article->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
            'is_approved' => false,
        ]);

        return redirect()
            ->route('articles.show', $article)
            ->with('success', 'Комментарий отправлен и ожидает модерации!');
    }

    // Удаление комментария
    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);

        $articleId = $comment->article_id;

        $comment->delete();

        return redirect()
            ->route('articles.show', $articleId)
            ->with('success', 'Комментарий успешно удалён!');
    }

    // Список комментариев, ожидающих модерации
    public function moderationIndex()
    {
        $comments = Comment::where('is_approved', false)
            ->with(['user', 'article'])
            ->latest()
            ->get();

        return view('comments.moderation', compact('comments'));
    }

    // Принятие комментария
    public function approve(Comment $comment)
    {
        $comment->update([
            'is_approved' => true,
        ]);

        return redirect()
            ->route('comments.moderation')
            ->with('success', 'Комментарий одобрен!');
    }

    // Отклонение комментария
    public function reject(Comment $comment)
    {
        $comment->delete();

        return redirect()
            ->route('comments.moderation')
            ->with('success', 'Комментарий отклонён и удалён!');
    }
}
