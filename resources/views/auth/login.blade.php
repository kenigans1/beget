<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Вход — Maison Rent</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <a class="logo" href="{{ route('home') }}">Maison Rent</a>
        <nav>
            <a href="{{ route('home') }}#catalog">Каталог</a>
            <a href="{{ route('register') }}">Регистрация</a>
        </nav>
    </header>

    <main>
        <section class="auth-shell">
            <div>
                <p class="eyebrow">Client area</p>
                <h1>Вход в личный кабинет</h1>
                <p class="hero__lead">После входа вы сможете видеть свои заявки на примерку и статусы бронирований.</p>
            </div>

            <form class="booking-form" method="POST" action="{{ route('login.store') }}">
                @csrf
                <label>
                    Email
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="name@example.com" required autofocus>
                    @error('email')<small class="error">{{ $message }}</small>@enderror
                </label>

                <label>
                    Пароль
                    <input type="password" name="password" required>
                    @error('password')<small class="error">{{ $message }}</small>@enderror
                </label>

                <label class="checkbox">
                    <input type="checkbox" name="remember" value="1">
                    Запомнить меня
                </label>

                <button class="button button--primary" type="submit">Войти</button>
                <a class="text-link" href="{{ route('register') }}">Создать аккаунт</a>
            </form>
        </section>
    </main>
</body>
</html>
