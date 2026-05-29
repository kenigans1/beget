<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Maison Rent — аренда люксовой одежды</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <a class="logo" href="{{ route('home') }}">Maison Rent</a>
        <nav>
            <a href="#catalog">Каталог</a>
            <a href="#booking">Примерка</a>
            <a href="#delivery">Доставка</a>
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
        <section class="hero">
            <div class="hero__content">
                <p class="eyebrow">Luxury rental concierge</p>
                <h1>Аренда люксовой одежды с примеркой и курьерской доставкой</h1>
                <p class="hero__lead">
                    Louis Vuitton, Goyard, Stefano Ricci, Saint Laurent и другие премиальные вещи
                    для мероприятий, съемок, поездок и особых вечеров.
                </p>
                <div class="hero__actions">
                    <a class="button button--primary" href="#booking">Забронировать примерку</a>
                    <a class="button button--ghost" href="#catalog">Смотреть каталог</a>
                </div>
            </div>

            @if ($featuredItem)
                <article class="hero-card" style="--accent: {{ $featuredItem->accent_color }}">
                    <img src="{{ $featuredItem->image_url }}" alt="{{ $featuredItem->brand }} {{ $featuredItem->name }}">
                    <div class="hero-card__content">
                        <span>{{ $featuredItem->brand }}</span>
                        <h2>{{ $featuredItem->name }}</h2>
                        <p>{{ $featuredItem->description }}</p>
                        <div class="price-row">
                            <strong>{{ number_format($featuredItem->rental_price, 0, ',', ' ') }} ₽</strong>
                            <small>на {{ $featuredItem->rental_days }} дня</small>
                        </div>
                    </div>
                </article>
            @endif
        </section>

        <section class="brand-strip" aria-label="Бренды">
            @foreach ($brands as $brand)
                <span>{{ $brand }}</span>
            @endforeach
        </section>

        @if (session('booking_success'))
            <div class="notice" role="status">
                {{ session('booking_success') }}
            </div>
        @endif

        <section class="section" id="catalog">
            <div class="section-heading">
                <p class="eyebrow">Curated wardrobe</p>
                <h2>Каталог для аренды</h2>
                <p>Каждая вещь проходит проверку состояния, химчистку и доставляется в защитном кофре.</p>
            </div>

            <div class="catalog-grid">
                @foreach ($items as $item)
                    <article class="product-card" style="--accent: {{ $item->accent_color }}">
                        <div class="product-card__visual">
                            <img src="{{ $item->image_url }}" alt="{{ $item->brand }} {{ $item->name }}">
                            <span>{{ $item->category }}</span>
                        </div>
                        <div class="product-card__body">
                            <p class="product-card__brand">{{ $item->brand }}</p>
                            <h3>{{ $item->name }}</h3>
                            <p>{{ $item->description }}</p>
                            <dl class="meta-grid">
                                <div>
                                    <dt>Размер</dt>
                                    <dd>{{ $item->size }}</dd>
                                </div>
                                <div>
                                    <dt>Цвет</dt>
                                    <dd>{{ $item->color }}</dd>
                                </div>
                                <div>
                                    <dt>Аренда</dt>
                                    <dd>{{ number_format($item->rental_price, 0, ',', ' ') }} ₽</dd>
                                </div>
                                <div>
                                    <dt>Залог</dt>
                                    <dd>{{ $item->deposit_percent }}%</dd>
                                </div>
                            </dl>
                            <a class="text-link" href="{{ route('items.show', $item) }}">Подробнее и примерка</a>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="section service-grid" id="delivery">
            <article>
                <span>01</span>
                <h3>Бронирование даты</h3>
                <p>Вы выбираете вещь и удобное время примерки. Система не принимает повторную заявку на уже занятый день.</p>
            </article>
            <article>
                <span>02</span>
                <h3>Курьер и кофр</h3>
                <p>Курьер привозит изделие в защитном чехле, забирает после мероприятия и передает в сервисный уход.</p>
            </article>
            <article>
                <span>03</span>
                <h3>Консьерж-сервис</h3>
                <p>Менеджер подтверждает размер, адрес, окно доставки и может предложить альтернативы под ваш образ.</p>
            </article>
        </section>

        <section class="section booking-section" id="booking">
            <div>
                <p class="eyebrow">Private fitting</p>
                <h2>Забронировать примерку</h2>
                <p>
                    Оставьте контакты, выберите изделие и время. После заявки консьерж уточнит детали доставки
                    и подтвердит бронирование.
                </p>
            </div>

            <form class="booking-form" method="POST" action="{{ route('bookings.store') }}">
                @csrf
                <label>
                    Изделие
                    <select name="rental_item_id" required>
                        @foreach ($items as $item)
                            <option value="{{ $item->id }}" @selected((int) old('rental_item_id', $featuredItem?->id) === $item->id)>
                                {{ $item->brand }} — {{ $item->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('rental_item_id')<small class="error">{{ $message }}</small>@enderror
                </label>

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
                    <textarea name="comment" rows="4" placeholder="Расскажите про мероприятие, желаемый образ или размер">{{ old('comment') }}</textarea>
                    @error('comment')<small class="error">{{ $message }}</small>@enderror
                </label>

                <button class="button button--primary" type="submit">Отправить заявку</button>
            </form>
        </section>
    </main>
</body>
</html>
