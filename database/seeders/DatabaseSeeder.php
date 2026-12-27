<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\RestaurantTable;
use App\Models\StaffMember;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $tables = collect([
            ['name' => 'Table 1', 'seats' => 2, 'status' => 'available', 'shape' => 'round'],
            ['name' => 'Table 2', 'seats' => 4, 'status' => 'occupied', 'shape' => 'square'],
            ['name' => 'Table 3', 'seats' => 4, 'status' => 'occupied', 'shape' => 'square'],
            ['name' => 'Table 4', 'seats' => 6, 'status' => 'reserved', 'shape' => 'wide'],
            ['name' => 'Table 5', 'seats' => 2, 'status' => 'available', 'shape' => 'round'],
            ['name' => 'Table 6', 'seats' => 4, 'status' => 'available', 'shape' => 'square'],
            ['name' => 'Table 7', 'seats' => 6, 'status' => 'occupied', 'shape' => 'wide'],
            ['name' => 'Table 8', 'seats' => 4, 'status' => 'occupied', 'shape' => 'square'],
        ])->mapWithKeys(fn (array $table) => [$table['name'] => RestaurantTable::create($table)]);

        $menuItems = collect([
            ['name' => 'بيتزا مارغريتا', 'category' => 'الأطباق الرئيسية', 'price' => 22, 'orders_today' => 16, 'image' => 'pizza'],
            ['name' => 'فراخ مشوية بالأعشاب', 'category' => 'الأطباق الرئيسية', 'price' => 24, 'orders_today' => 14, 'image' => 'chicken'],
            ['name' => 'كفتة لحم مشوية', 'category' => 'الأطباق الرئيسية', 'price' => 29, 'orders_today' => 12, 'image' => 'beef'],
            ['name' => 'سلطة خضراء', 'category' => 'السلطات', 'price' => 10, 'orders_today' => 11, 'image' => 'salad'],
            ['name' => 'طبق فواكه طازجة', 'category' => 'الفواكه', 'price' => 12, 'orders_today' => 8, 'image' => 'fruit'],
            ['name' => 'عصير برتقال فريش', 'category' => 'العصائر الطازجة', 'price' => 8, 'orders_today' => 15, 'image' => 'fresh-juice'],
            ['name' => 'شوربة عدس', 'category' => 'الشوربات', 'price' => 9, 'orders_today' => 13, 'image' => 'soup'],
            ['name' => 'مكرونة بصوص الفطر', 'category' => 'الأطباق الرئيسية', 'price' => 20, 'orders_today' => 10, 'image' => 'pasta'],
            ['name' => 'تشيز كيك بالفراولة', 'category' => 'الحلويات', 'price' => 12, 'orders_today' => 7, 'image' => 'cheesecake'],
        ])->mapWithKeys(fn (array $item) => [$item['name'] => MenuItem::create($item)]);

        foreach ([
            ['name' => 'Ava Patel', 'role' => 'Floor manager', 'initials' => 'AP', 'color' => 'clay', 'status' => 'On shift'],
            ['name' => 'Marcus Reed', 'role' => 'Head chef', 'initials' => 'MR', 'color' => 'ink', 'status' => 'On shift'],
            ['name' => 'Lena Ortiz', 'role' => 'Server', 'initials' => 'LO', 'color' => 'gold', 'status' => 'Break'],
        ] as $member) {
            StaffMember::create($member);
        }

        foreach ([
            [1042, 'Table 8', 'مايا ثوماس', 2, 'preparing', 42, 'sage', 12, 42],
            [1041, 'Table 3', 'نور الدين', 4, 'ready', 86.50, 'coral', 12, 35],
            [1040, null, 'أوليفيا مارتين', 1, 'served', 18, 'blue', 12, 29],
            [1039, 'Table 7', 'إيثان كلارك', 3, 'preparing', 64, 'gold', 12, 18],
        ] as [$number, $table, $guest, $itemCount, $status, $total, $accent, $hour, $minute]) {
            $order = Order::create([
                'order_number' => $number,
                'restaurant_table_id' => $table ? $tables[$table]->id : null,
                'guest' => $guest,
                'item_count' => $itemCount,
                'status' => $status,
                'total' => $total,
                'accent' => $accent,
                'ordered_at' => Carbon::now()->setTime($hour, $minute),
            ]);
            $order->items()->createMany([
                ['menu_item_id' => $menuItems['بيتزا مارغريتا']->id, 'quantity' => 1, 'unit_price' => 22, 'line_total' => 22],
                ['menu_item_id' => $menuItems['فراخ مشوية بالأعشاب']->id, 'quantity' => max(1, $itemCount - 1), 'unit_price' => 24, 'line_total' => 24 * max(1, $itemCount - 1)],
            ]);
        }
    }
}
