<?php

namespace App\Http\Controllers;

use App\Models\RentalItem;
use Illuminate\View\View;

class RentalItemController extends Controller
{
    public function index(): View
    {
        $items = RentalItem::query()
            ->where('is_available', true)
            ->orderBy('brand')
            ->orderBy('rental_price')
            ->get();

        $featuredItem = $items->firstWhere('brand', 'Louis Vuitton') ?? $items->first();
        $brands = $items->pluck('brand')->unique()->values();

        return view('home', [
            'items' => $items,
            'featuredItem' => $featuredItem,
            'brands' => $brands,
        ]);
    }

    public function show(RentalItem $rentalItem): View
    {
        abort_unless($rentalItem->is_available, 404);

        return view('item', [
            'item' => $rentalItem,
            'relatedItems' => RentalItem::query()
                ->where('is_available', true)
                ->whereKeyNot($rentalItem->id)
                ->where('category', $rentalItem->category)
                ->limit(3)
                ->get(),
        ]);
    }
}
