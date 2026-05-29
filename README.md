# Maison Rent

Сервис аренды премиальной одежды и аксессуаров. Laravel 13, PHP 8.3+, SQLite/MySQL, Tailwind CSS 4, Vite.

## Возможности

- Каталог товаров с карточками и бронированием
- Регистрация и личный кабинет
- Админ-панель для управления бронированиями

## Локальный запуск

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite   # Windows: New-Item database/database.sqlite
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

Сайт: http://127.0.0.1:8000

### Учётная запись администратора (после сида)

- Email: `admin@maison-rent.test`
- Пароль: `admin12345`

## Деплой на Beget

Сборка архива для хостинга:

```powershell
powershell -ExecutionPolicy Bypass -File scripts/prepare-beget.ps1
```

Инструкция в `BEGET_INSTALL.txt` и скрипт `beget-after-upload.sh`.

## Стек

- [Laravel](https://laravel.com) 13
- [Tailwind CSS](https://tailwindcss.com) 4
- [Vite](https://vite.dev)

## Лицензия

MIT
