<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Админ-панель — Maison Rent</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <a class="logo" href="{{ route('home') }}">Maison Rent</a>
        <nav>
            <a href="{{ route('dashboard') }}">Кабинет</a>
            <a href="{{ route('home') }}#catalog">Каталог</a>
            <form class="nav-form" method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Выйти</button>
            </form>
        </nav>
    </header>

    <main>
        <section class="page-heading">
            <p class="eyebrow">Admin</p>
            <h1>Заявки клиентов</h1>
            <p class="hero__lead">Все бронирования примерок, контакты клиентов, выбранные изделия и параметры курьерской доставки.</p>
        </section>

        <section class="section">
            @if ($bookings->isEmpty())
                <div class="empty-state">
                    <h2>Заявок пока нет</h2>
                    <p>Когда клиент отправит форму бронирования, она появится здесь.</p>
                </div>
            @else
                <div class="admin-table">
                    <div class="admin-table__head">
                        <span>Клиент</span>
                        <span>Изделие</span>
                        <span>Примерка</span>
                        <span>Доставка</span>
                        <span>Статус</span>
                    </div>

                    @foreach ($bookings as $booking)
                        <article class="admin-row">
                            <div>
                                <strong>{{ $booking->client_name }}</strong>
                                <small>{{ $booking->phone }}</small>
                                <small>{{ $booking->email ?: 'email не указан' }}</small>
                                <small>{{ $booking->user ? 'Аккаунт: '.$booking->user->email : 'Гость' }}</small>
                            </div>
                            <div>
                                <strong>{{ $booking->rentalItem->brand }}</strong>
                                <small>{{ $booking->rentalItem->name }}</small>
                                <small>{{ number_format($booking->rentalItem->rental_price, 0, ',', ' ') }} ₽</small>
                            </div>
                            <div>
                                <strong>{{ $booking->fitting_at->format('d.m.Y') }}</strong>
                                <small>{{ $booking->fitting_at->format('H:i') }}</small>
                            </div>
                            <div>
                                <strong>{{ $booking->delivery_needed ? 'Курьер' : 'Без доставки' }}</strong>
                                <small>{{ $booking->courier_window ?: 'окно не выбрано' }}</small>
                                <small>{{ $booking->delivery_address ?: 'адрес не указан' }}</small>
                            </div>
                            <div>
                                <span class="status-pill">{{ $booking->status }}</span>
                                @if ($booking->comment)
                                    <small>{{ $booking->comment }}</small>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </main>
</body>
</html>
