<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminBookingController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()?->is_admin, 403);

        $bookings = Booking::query()
            ->with(['rentalItem', 'user'])
            ->latest('created_at')
            ->get();

        return view('admin.bookings', [
            'bookings' => $bookings,
        ]);
    }
}
