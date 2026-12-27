<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\RestaurantTable;
use App\Models\StaffMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard', $this->dashboardData());
    }

    public function createOrder(): View
    {
        return view('orders.create', [
            'tables' => RestaurantTable::whereIn('status', ['available', 'reserved'])->orderBy('name')->get(),
            'menuItems' => MenuItem::where('is_available', true)->orderBy('category')->orderBy('name')->get(),
        ]);
    }

    public function storeOrder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'guest' => ['required', 'string', 'max:120'],
            'restaurant_table_id' => ['nullable', 'exists:restaurant_tables,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*' => ['nullable', 'integer', 'min:0', 'max:50'],
        ]);

        $quantities = collect($validated['items'])
            ->mapWithKeys(fn ($quantity, $menuItemId) => [(int) $menuItemId => (int) $quantity])
            ->filter();
        $menuItems = MenuItem::whereIn('id', $quantities->keys())->where('is_available', true)->get()->keyBy('id');

        if ($menuItems->count() !== $quantities->count()) {
            return back()->withErrors(['items' => 'One or more selected menu items are unavailable.'])->withInput();
        }

        $lineItems = $quantities->map(function (int $quantity, int $menuItemId) use ($menuItems) {
            $menuItem = $menuItems[$menuItemId];
            $unitPrice = (float) $menuItem->price;

            return ['menu_item_id' => $menuItemId, 'quantity' => $quantity, 'unit_price' => $unitPrice, 'line_total' => $unitPrice * $quantity];
        })->values();

        $nextNumber = ((int) Order::max('order_number')) + 1;
        $order = Order::create([
            'restaurant_table_id' => $validated['restaurant_table_id'] ?? null,
            'guest' => $validated['guest'],
            'item_count' => $lineItems->sum('quantity'),
            'total' => $lineItems->sum('line_total'),
            'order_number' => $nextNumber,
            'status' => 'preparing',
            'accent' => 'sage',
            'ordered_at' => Carbon::now(),
        ]);
        $order->items()->createMany($lineItems->all());

        if (! empty($validated['restaurant_table_id'])) {
            RestaurantTable::whereKey($validated['restaurant_table_id'])->update(['status' => 'occupied']);
        }

        return redirect()->route('dashboard')->with('message', "Order #{$nextNumber} created and sent to the kitchen.");
    }

    public function updateOrder(Request $request, string $order): RedirectResponse
    {
        $status = $request->validate(['status' => ['required', 'in:preparing,ready,served']])['status'];
        $orderRecord = Order::where('order_number', ltrim($order, '#'))->firstOrFail();
        $orderRecord->update(['status' => $status]);

        return back()->with('message', "Order {$order} moved to {$status}.");
    }

    public function updateTable(Request $request, string $table): RedirectResponse
    {
        $status = $request->validate(['status' => ['required', 'in:available,occupied,reserved']])['status'];
        $tableName = ucwords(str_replace('-', ' ', $table));
        RestaurantTable::where('name', $tableName)->firstOrFail()->update(['status' => $status]);

        return back()->with('message', "Table {$table} is now {$status}.");
    }

    private function dashboardData(): array
    {
        $orders = Order::with('table')->latest('ordered_at')->get();

        return [
            'orders' => $orders->map(fn (Order $order) => [
                'id' => '#'.$order->order_number,
                'table' => $order->table?->name ?? 'Bar service',
                'guest' => $order->guest,
                'items' => $order->item_count.' items',
                'time' => $order->ordered_at->format('g:i A'),
                'status' => $order->status,
                'total' => '$'.number_format((float) $order->total, 2),
                'accent' => $order->accent,
            ])->values()->all(),
            'tables' => RestaurantTable::orderBy('id')->get()->toArray(),
            'menu' => MenuItem::where('is_available', true)->orderByDesc('orders_today')->get()->map(fn (MenuItem $item) => [
                'name' => $item->name,
                'category' => $item->category,
                'price' => '$'.number_format((float) $item->price, 0),
                'orders' => $item->orders_today.' orders',
                'image' => $item->image,
            ])->values()->all(),
            'staff' => StaffMember::whereIn('status', ['On shift', 'Break'])->orderBy('id')->get()->toArray(),
        ];
    }
}