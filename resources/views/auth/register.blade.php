<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Регистрация — Maison Rent</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <a class="logo" href="{{ route('home') }}">Maison Rent</a>
        <nav>
            <a href="{{ route('home') }}#catalog">Каталог</a>
            <a href="{{ route('login') }}">Войти</a>
        </nav>
    </header>

    <main>
        <section class="auth-shell">
            <div>
                <p class="eyebrow">Private wardrobe</p>
                <h1>Регистрация клиента</h1>
                <p class="hero__lead">Создайте аккаунт, чтобы все заявки на примерку и доставку сохранялись в личном кабинете.</p>
            </div>

            <form class="booking-form" method="POST" action="{{ route('register.store') }}">
                @csrf
                <label>
                    Имя
                    <input name="name" value="{{ old('name') }}" placeholder="Анна" required autofocus>
                    @error('name')<small class="error">{{ $message }}</small>@enderror
                </label>

                <label>
                    Email
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="name@example.com" required>
                    @error('email')<small class="error">{{ $message }}</small>@enderror
                </label>

                <label>
                    Пароль
                    <input type="password" name="password" required>
                    @error('password')<small class="error">{{ $message }}</small>@enderror
                </label>

                <label>
                    Повторите пароль
                    <input type="password" name="password_confirmation" required>
                </label>

                <button class="button button--primary" type="submit">Зарегистрироваться</button>
                <a class="text-link" href="{{ route('login') }}">Уже есть аккаунт</a>
            </form>
        </section>
    </main>
</body>
</html>
