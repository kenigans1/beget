<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $item->brand }} {{ $item->name }} — Maison Rent</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <a class="logo" href="{{ route('home') }}">Maison Rent</a>
        <nav>
            <a href="{{ route('home') }}#catalog">Каталог</a>
            <a href="{{ route('home') }}#booking">Примерка</a>
            <a href="{{ route('home') }}#delivery">Доставка</a>
            @auth
                <a href="{{ route('dashboard') }}">Кабинет</a>
                @if (auth()->user()->is_admin)
                    <a href="{{ route('admin.bookings') }}">Админ</a>
                @endif
            @else
                <a href="{{ route('login') }}">Войти</a>
            @endauth
        </nav>
    </header>

    <main>
        @if (session('booking_success'))
            <div class="notice" role="status">
                {{ session('booking_success') }}
            </div>
        @endif

        <section class="item-hero" style="--accent: {{ $item->accent_color }}">
            <div class="item-visual">
                <img src="{{ $item->image_url }}" alt="{{ $item->brand }} {{ $item->name }}">
                <span>{{ $item->category }}</span>
            </div>
            <div class="item-info">
                <a class="text-link" href="{{ route('home') }}#catalog">← Назад в каталог</a>
                <p class="eyebrow">{{ $item->brand }}</p>
                <h1>{{ $item->name }}</h1>
                <p>{{ $item->description }}</p>

                <dl class="meta-grid meta-grid--large">
                    <div>
                        <dt>Аренда</dt>
                        <dd>{{ number_format($item->rental_price, 0, ',', ' ') }} ₽</dd>
                    </div>
                    <div>
                        <dt>Срок</dt>
                        <dd>{{ $item->rental_days }} дня</dd>
                    </div>
                    <div>
                        <dt>Ритейл</dt>
                        <dd>{{ number_format($item->retail_price, 0, ',', ' ') }} ₽</dd>
                    </div>
                    <div>
                        <dt>Залог</dt>
                        <dd>{{ $item->deposit_percent }}%</dd>
                    </div>
                    <div>
                        <dt>Размер</dt>
                        <dd>{{ $item->size }}</dd>
                    </div>
                    <div>
                        <dt>Цвет</dt>
                        <dd>{{ $item->color }}</dd>
                    </div>
                </dl>

                <ul class="feature-list">
                    @foreach ($item->features as $feature)
                        <li>{{ $feature }}</li>
                    @endforeach
                </ul>
            </div>
        </section>

        <section class="section booking-section">
            <div>
                <p class="eyebrow">Reserve this look</p>
                <h2>Записаться на примерку</h2>
                <p>Выбранное изделие уже закреплено в заявке. Оставьте контакты и удобное окно курьерской доставки.</p>
            </div>

            <form class="booking-form" method="POST" action="{{ route('bookings.store') }}">
                @csrf
                <input type="hidden" name="rental_item_id" value="{{ $item->id }}">

                <div class="form-row">
                    <label>
                        Имя
                        <input name="client_name" value="{{ old('client_name', auth()->user()?->name) }}" placeholder="Анна" required>
                        @error('client_name')<small class="error">{{ $message }}</small>@enderror
                    </label>
                    <label>
                        Телефон
                        <input name="phone" value="{{ old('phone') }}" placeholder="+7 999 000-00-00" required>
                        @error('phone')<small class="error">{{ $message }}</small>@enderror
                    </label>
                </div>

                <div class="form-row">
                    <label>
                        Email
                        <input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" placeholder="name@example.com">
                        @error('email')<small class="error">{{ $message }}</small>@enderror
                    </label>
                    <label>
                        Дата и время примерки
                        <input type="datetime-local" name="fitting_at" value="{{ old('fitting_at') }}" min="{{ now()->addDay()->format('Y-m-d\TH:i') }}" required>
                        @error('fitting_at')<small class="error">{{ $message }}</small>@enderror
                    </label>
                </div>

                <label class="checkbox">
                    <input type="checkbox" name="delivery_needed" value="1" @checked(old('delivery_needed', true))>
                    Нужна доставка курьером
                </label>

                <label>
                    Адрес доставки
                    <input name="delivery_address" value="{{ old('delivery_address') }}" placeholder="Город, улица, дом, квартира">
                    @error('delivery_address')<small class="error">{{ $message }}</small>@enderror
                </label>

                <label>
                    Окно курьера
                    <select name="courier_window">
                        <option value="">Выберите интервал</option>
                        @foreach (['10:00-13:00', '13:00-16:00', '16:00-19:00', '19:00-22:00'] as $window)
                            <option value="{{ $window }}" @selected(old('courier_window') === $window)>{{ $window }}</option>
                        @endforeach
                    </select>
                    @error('courier_window')<small class="error">{{ $message }}</small>@enderror
                </label>

                <label>
                    Комментарий
                    <textarea name="comment" rows="4" placeholder="Дата мероприятия, пожелания по образу или посадке">{{ old('comment') }}</textarea>
                    @error('comment')<small class="error">{{ $message }}</small>@enderror
                </label>

                <button class="button button--primary" type="submit">Забронировать {{ $item->brand }}</button>
            </form>
        </section>

        @if ($relatedItems->isNotEmpty())
            <section class="section">
                <div class="section-heading">
                    <p class="eyebrow">Similar pieces</p>
                    <h2>Похожие позиции</h2>
                </div>
                <div class="catalog-grid catalog-grid--compact">
                    @foreach ($relatedItems as $relatedItem)
                        <article class="product-card" style="--accent: {{ $relatedItem->accent_color }}">
                            <div class="product-card__visual">
                                <img src="{{ $relatedItem->image_url }}" alt="{{ $relatedItem->brand }} {{ $relatedItem->name }}">
                                <span>{{ $relatedItem->category }}</span>
                            </div>
                            <div class="product-card__body">
                                <p class="product-card__brand">{{ $relatedItem->brand }}</p>
                                <h3>{{ $relatedItem->name }}</h3>
                                <p>{{ number_format($relatedItem->rental_price, 0, ',', ' ') }} ₽ на {{ $relatedItem->rental_days }} дня</p>
                                <a class="text-link" href="{{ route('items.show', $relatedItem) }}">Открыть</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </main>
</body>
</html>
