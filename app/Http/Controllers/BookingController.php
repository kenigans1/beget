<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'rental_item_id' => ['required', 'exists:rental_items,id'],
            'client_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:120'],
            'fitting_at' => ['required', 'date', 'after:now'],
            'delivery_needed' => ['nullable', 'boolean'],
            'delivery_address' => ['nullable', 'required_if:delivery_needed,1', 'string', 'max:255'],
            'courier_window' => ['nullable', 'required_if:delivery_needed,1', 'string', 'max:80'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $hasConflict = Booking::query()
            ->where('rental_item_id', $data['rental_item_id'])
            ->whereDate('fitting_at', $data['fitting_at'])
            ->whereIn('status', ['new', 'confirmed'])
            ->exists();

        if ($hasConflict) {
            throw ValidationException::withMessages([
                'fitting_at' => 'На эту дату изделие уже забронировано для примерки. Выберите другой день.',
            ]);
        }

        Booking::create([
            ...$data,
            'user_id' => $request->user()?->id,
            'delivery_needed' => $request->boolean('delivery_needed'),
            'status' => 'new',
        ]);

        return back()
            ->withInput(['rental_item_id' => $data['rental_item_id']])
            ->with('booking_success', 'Заявка принята. Консьерж свяжется с вами, подтвердит примерку и согласует курьера.');
    }
}
