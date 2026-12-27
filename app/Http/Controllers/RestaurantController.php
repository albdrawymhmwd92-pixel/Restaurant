<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\RestaurantTable;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RestaurantController extends Controller
{
    public function home(): View
    {
        return view('restaurant', [
            'menuItems' => MenuItem::where('is_available', true)->orderBy('category')->orderBy('name')->get(),
            'categories' => MenuItem::where('is_available', true)->distinct()->orderBy('category')->pluck('category'),
            'tables' => RestaurantTable::whereIn('status', ['available', 'reserved'])->orderBy('name')->get(),
        ]);
    }

    public function checkout(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'fulfillment_type' => ['required', 'in:dine_in,delivery'],
            'restaurant_table_id' => ['nullable', 'exists:restaurant_tables,id'],
            'delivery_address' => ['nullable', 'string', 'max:255'],
            'payment_method' => ['required', 'in:card,pay_at_table'],
            'items' => ['required', 'array', 'min:1'],
            'items.*' => ['integer', 'min:1', 'max:50'],
        ]);

        if ($validated['fulfillment_type'] === 'delivery' && blank($validated['delivery_address'])) {
            return back()->withErrors(['delivery_address' => 'A delivery address is required.'])->withInput();
        }

        if ($validated['fulfillment_type'] === 'dine_in' && blank($validated['restaurant_table_id'])) {
            return back()->withErrors(['restaurant_table_id' => 'Choose a table number for dine-in service.'])->withInput();
        }

        $quantities = collect($validated['items'])->mapWithKeys(fn ($quantity, $id) => [(int) $id => (int) $quantity]);
        $menuItems = MenuItem::whereIn('id', $quantities->keys())->where('is_available', true)->get()->keyBy('id');

        if ($menuItems->count() !== $quantities->count()) {
            return back()->withErrors(['items' => 'One or more selected items are no longer available.'])->withInput();
        }

        $lines = $quantities->map(function (int $quantity, int $id) use ($menuItems) {
            $price = (float) $menuItems[$id]->price;
            return ['menu_item_id' => $id, 'quantity' => $quantity, 'unit_price' => $price, 'line_total' => $price * $quantity];
        })->values();

        $order = DB::transaction(function () use ($validated, $lines) {
            $order = Order::create([
                'order_number' => ((int) Order::max('order_number')) + 1,
                'restaurant_table_id' => $validated['restaurant_table_id'] ?? null,
                'guest' => $validated['name'],
                'customer_email' => $validated['email'],
                'item_count' => $lines->sum('quantity'),
                'status' => 'preparing',
                'fulfillment_type' => $validated['fulfillment_type'],
                'delivery_address' => $validated['delivery_address'] ?? null,
                'payment_method' => $validated['payment_method'],
                'total' => $lines->sum('line_total'),
                'accent' => 'coral',
                'ordered_at' => Carbon::now(),
            ]);
            $order->items()->createMany($lines->all());

            if ($validated['fulfillment_type'] === 'dine_in') {
                RestaurantTable::whereKey($validated['restaurant_table_id'])->update(['status' => 'occupied']);
            }

            return $order;
        });

        return back()->with('checkout', "Thanks, {$order->guest}. Order #{$order->order_number} is on its way.");
    }

    public function reserve(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'time' => ['required', 'date_format:H:i'],
            'guests' => ['required', 'integer', 'min:1', 'max:12'],
        ]);

        Reservation::create($validated);

        return back()->with('reservation', "Thanks, {$validated['name']}. We received your reservation request for {$validated['guests']} guests.");
    }
}