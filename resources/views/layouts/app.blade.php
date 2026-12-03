<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        header {
            background-color: #26364a;
            padding: 20px 50px;
            color: white;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        nav h2 {
            font-size: 24px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 25px;
            font-size: 16px;
        }

        nav a:hover {
            color: #79b8ff;
        }

        nav form {
            display: inline;
            margin-left: 25px;
        }

        nav button {
            background: none;
            border: none;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        nav button:hover {
            color: #79b8ff;
        }

        .notifications {
            display: inline-block;
            position: relative;
            margin-left: 25px;
        }

        .notifications-button {
            background: none;
            border: none;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        .notifications-count {
            display: inline-block;
            background: #e74c3c;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 12px;
            margin-left: 4px;
        }

        .notifications-dropdown {
            display: none;
            position: absolute;
            top: 30px;
            right: 0;
            width: 280px;
            background: white;
            color: #333;
            border-radius: 6px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            padding: 10px;
        }

        .notifications:hover .notifications-dropdown,
        .notifications:focus-within .notifications-dropdown {
            display: block;
        }

        .notifications-dropdown a {
            display: block;
            color: #26364a;
            margin: 0;
            padding: 10px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        .notifications-dropdown a:hover {
            background: #f4f6f9;
        }

        .notifications-empty {
            padding: 10px;
            font-size: 14px;
        }

        main {
            flex: 1;
            max-width: 1000px;
            width: 90%;
            margin: 50px auto;
            padding: 35px;
            background-color: white;
            border-radius: 10px;
        }

        h1 {
            margin-bottom: 25px;
            color: #26364a;
        }

        p {
            font-size: 17px;
            line-height: 1.7;
            margin-bottom: 15px;
        }

        footer {
            background-color: #26364a;
            color: white;
            text-align: center;
            padding: 20px;
        }

        footer p {
            margin: 5px;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <header>
        <nav>
            <h2>Фаизова веб</h2>

            <div>
                <a href="{{ route('home') }}">Главная</a>
                <a href="{{ route('about') }}">О нас</a>
                <a href="{{ route('contacts') }}">Контакты</a>
                <a href="{{ route('articles.index') }}">Новости</a>

                @auth
                    @can('create', \App\Models\Article::class)
                        <a href="{{ route('articles.create') }}">Создать новость</a>
                    @endcan

                    @can('moderate-comments')
                        <a href="{{ route('comments.moderation') }}">
                            Модерация комментариев
                        </a>
                    @endcan

                    <div class="notifications">
                        <button type="button" class="notifications-button">
                            Уведомления

                            @if (Auth::user()->unreadNotifications->count() > 0)
                                <span class="notifications-count">
                                    {{ Auth::user()->unreadNotifications->count() }}
                                </span>
                            @endif
                        </button>

                        <div class="notifications-dropdown">
                            @forelse (Auth::user()->unreadNotifications as $notification)
                                <a href="{{ route('notifications.show', $notification->id) }}">
                                    {{ $notification->data['message'] ?? 'Новое уведомление' }}:
                                    {{ $notification->data['article_title'] ?? 'Статья' }}
                                </a>
                            @empty
                                <div class="notifications-empty">
                                    Нет новых уведомлений
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <span>Привет, {{ Auth::user()->name }}!</span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit">Выйти</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Войти</a>
                    <a href="{{ route('register') }}">Регистрация</a>
                @endauth
            </div>
        </nav>
    </header>

    <div id="app"></div>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>ФИО: Фаизова Виктория Денисовна</p>
        <p>Группа: 251-321</p>
    </footer>

</body>
</html>
