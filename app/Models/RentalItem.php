<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class RentalItem extends Model
{
    protected $fillable = [
        'brand',
        'name',
        'category',
        'size',
        'color',
        'retail_price',
        'rental_price',
        'deposit_percent',
        'rental_days',
        'description',
        'image_url',
        'features',
        'accent_color',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'is_available' => 'boolean',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
