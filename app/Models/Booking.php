<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'rental_item_id',
        'user_id',
        'client_name',
        'phone',
        'email',
        'fitting_at',
        'delivery_needed',
        'delivery_address',
        'courier_window',
        'comment',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'fitting_at' => 'datetime',
            'delivery_needed' => 'boolean',
        ];
    }

    public function rentalItem(): BelongsTo
    {
        return $this->belongsTo(RentalItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
