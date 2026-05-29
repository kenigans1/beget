<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Личный кабинет — Maison Rent</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <a class="logo" href="{{ route('home') }}">Maison Rent</a>
        <nav>
            <a href="{{ route('home') }}#catalog">Каталог</a>
            @if (auth()->user()->is_admin)
                <a href="{{ route('admin.bookings') }}">Админ</a>
            @endif
            <form class="nav-form" method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Выйти</button>
            </form>
        </nav>
    </header>

    <main>
        <section class="page-heading">
            <p class="eyebrow">Dashboard</p>
            <h1>Личный кабинет</h1>
            <p class="hero__lead">Здравствуйте, {{ auth()->user()->name }}. Здесь отображаются ваши заявки на примерку и курьерскую доставку.</p>
        </section>

        <section class="section">
            @if ($bookings->isEmpty())
                <div class="empty-state">
                    <h2>Заявок пока нет</h2>
                    <p>Выберите вещь в каталоге и забронируйте удобную дату примерки.</p>
                    <a class="button button--primary" href="{{ route('home') }}#catalog">Перейти в каталог</a>
                </div>
            @else
                <div class="booking-list">
                    @foreach ($bookings as $booking)
                        <article class="booking-card">
                            <img src="{{ $booking->rentalItem->image_url }}" alt="{{ $booking->rentalItem->brand }} {{ $booking->rentalItem->name }}">
                            <div>
                                <p class="eyebrow">{{ $booking->status }}</p>
                                <h3>{{ $booking->rentalItem->brand }} — {{ $booking->rentalItem->name }}</h3>
                                <dl class="meta-grid">
                                    <div>
                                        <dt>Примерка</dt>
                                        <dd>{{ $booking->fitting_at->format('d.m.Y H:i') }}</dd>
                                    </div>
                                    <div>
                                        <dt>Курьер</dt>
                                        <dd>{{ $booking->delivery_needed ? ($booking->courier_window ?: 'нужно уточнить') : 'не нужен' }}</dd>
                                    </div>
                                    <div>
                                        <dt>Телефон</dt>
                                        <dd>{{ $booking->phone }}</dd>
                                    </div>
                                    <div>
                                        <dt>Адрес</dt>
                                        <dd>{{ $booking->delivery_address ?: 'самовывоз / уточнить' }}</dd>
                                    </div>
                                </dl>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </main>
</body>
</html>
