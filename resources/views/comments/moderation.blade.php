@extends('layouts.app')

@section('title', 'Модерация комментариев')

@section('content')

    <h1>Модерация комментариев</h1>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @if ($comments->isEmpty())
        <p>Нет комментариев, ожидающих модерации.</p>
    @else

        @foreach ($comments as $comment)

            <div style="border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; border-radius: 5px;">

                <h3>
                    Статья: {{ $comment->article->title }}
                </h3>

                <p>
                    <strong>Автор:</strong>
                    {{ $comment->user->name }}
                </p>

                <p>
                    <strong>Комментарий:</strong>
                    {{ $comment->body }}
                </p>

                <small>
                    Дата отправки:
                    {{ $comment->created_at->format('d.m.Y H:i') }}
                </small>

                <div style="display: flex; gap: 10px; margin-top: 15px;">

                    <form
                        action="{{ route('comments.approve', $comment) }}"
                        method="POST"
                    >
                        @csrf
                        @method('PATCH')

                        <button type="submit">
                            Принять
                        </button>
                    </form>

                    <form
                        action="{{ route('comments.reject', $comment) }}"
                        method="POST"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit">
                            Отклонить
                        </button>
                    </form>

                </div>

            </div>

        @endforeach

    @endif

@endsection
