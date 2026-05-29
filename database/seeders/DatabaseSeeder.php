<?php

namespace Database\Seeders;

use App\Models\RentalItem;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $items = [
            [
                'brand' => 'Louis Vuitton',
                'name' => 'Monogram Tailored Blazer',
                'category' => 'Жакет',
                'size' => 'S-M',
                'color' => 'Черный / золото',
                'retail_price' => 420000,
                'rental_price' => 28000,
                'deposit_percent' => 25,
                'rental_days' => 3,
                'description' => 'Структурный жакет с акцентной фурнитурой для вечерних выходов, деловых ужинов и fashion-съемок.',
                'image_url' => '/images/catalog/louis-vuitton-blazer.svg',
                'features' => ['Итальянская шерсть', 'Фирменная подкладка', 'Подбор аксессуаров включен'],
                'accent_color' => '#b89b5e',
            ],
            [
                'brand' => 'Goyard',
                'name' => 'Maison Travel Set',
                'category' => 'Комплект',
                'size' => 'One size',
                'color' => 'Burgundy',
                'retail_price' => 560000,
                'rental_price' => 36000,
                'deposit_percent' => 30,
                'rental_days' => 2,
                'description' => 'Редкий travel-комплект с узнаваемой геометрией Goyard для премиальных поездок и событий.',
                'image_url' => '/images/catalog/goyard-travel-set.svg',
                'features' => ['Премиальная упаковка', 'Страхование на период аренды', 'Доставка в защитном кофре'],
                'accent_color' => '#7c1f2f',
            ],
            [
                'brand' => 'Stefano Ricci',
                'name' => 'Silk Evening Jacket',
                'category' => 'Смокинг',
                'size' => 'L',
                'color' => 'Deep navy',
                'retail_price' => 870000,
                'rental_price' => 52000,
                'deposit_percent' => 30,
                'rental_days' => 3,
                'description' => 'Вечерний жакет из шелкового жаккарда с безупречной посадкой для black tie и закрытых мероприятий.',
                'image_url' => '/images/catalog/stefano-ricci-jacket.svg',
                'features' => ['Ручная отделка', 'Консьерж-примерка', 'Экспресс-подгонка по фигуре'],
                'accent_color' => '#152844',
            ],
            [
                'brand' => 'Saint Laurent',
                'name' => 'Le Smoking Dress',
                'category' => 'Платье',
                'size' => 'XS-S',
                'color' => 'Black',
                'retail_price' => 390000,
                'rental_price' => 24000,
                'deposit_percent' => 20,
                'rental_days' => 3,
                'description' => 'Лаконичное платье-смокинг Saint Laurent с сильным силуэтом для коктейля или премьеры.',
                'image_url' => '/images/catalog/saint-laurent-dress.svg',
                'features' => ['Профессиональная химчистка', 'Стилизация образа', 'Резервная дата примерки'],
                'accent_color' => '#111111',
            ],
            [
                'brand' => 'Brunello Cucinelli',
                'name' => 'Cashmere Quiet Luxury Coat',
                'category' => 'Пальто',
                'size' => 'M',
                'color' => 'Camel',
                'retail_price' => 640000,
                'rental_price' => 33000,
                'deposit_percent' => 25,
                'rental_days' => 4,
                'description' => 'Кашемировое пальто в эстетике quiet luxury для премиального гардероба на несколько дней.',
                'image_url' => '/images/catalog/brunello-cucinelli-coat.svg',
                'features' => ['100% кашемир', 'Курьерская примерка', 'Отпаривание перед доставкой'],
                'accent_color' => '#c8a46d',
            ],
            [
                'brand' => 'Tom Ford',
                'name' => 'Velvet Dinner Suit',
                'category' => 'Костюм',
                'size' => 'M-L',
                'color' => 'Emerald',
                'retail_price' => 590000,
                'rental_price' => 41000,
                'deposit_percent' => 25,
                'rental_days' => 3,
                'description' => 'Бархатный dinner suit для ужинов, церемоний и съемок с высоким дресс-кодом.',
                'image_url' => '/images/catalog/tom-ford-suit.svg',
                'features' => ['Формованный чехол', 'Подбор сорочки', 'Доставка день в день'],
                'accent_color' => '#0b4a3f',
            ],
        ];

        foreach ($items as $item) {
            RentalItem::updateOrCreate(
                ['brand' => $item['brand'], 'name' => $item['name']],
                $item
            );
        }

        User::updateOrCreate(
            ['email' => 'admin@maison-rent.test'],
            [
                'name' => 'Maison Rent Admin',
                'password' => Hash::make('admin12345'),
                'is_admin' => true,
            ]
        );
    }
}
