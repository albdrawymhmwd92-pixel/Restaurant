<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\MenuItem;
use App\Models\OrderItem;
use App\Models\RestaurantTable;
use App\Models\Reservation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_renders_seeded_restaurant_data(): void
    {
        $this->seed();

        $response = $this->get('/control-panel');

        $response->assertOk();
        $response->assertSee('الطلبات المباشرة');
        $response->assertSee('مايا ثوماس');
        $response->assertSee('بيتزا مارغريتا');
    }

    public function test_public_restaurant_page_and_reservation_request_work(): void
    {
        $this->seed();

        $this->get('/')->assertOk()->assertSee('نكهات')->assertSee('اجعل من مساءك');

        $this->post(route('reservations.store'), [
            'name' => 'Maya Thompson',
            'email' => 'maya@example.com',
            'date' => now()->addDay()->toDateString(),
            'time' => '19:00',
            'guests' => 2,
        ])->assertRedirect()->assertSessionHas('reservation');

        $this->assertDatabaseHas('reservations', ['email' => 'maya@example.com', 'guests' => 2, 'status' => 'requested']);
    }

    public function test_guest_can_checkout_delivery_order_with_server_calculated_total(): void
    {
        $this->seed();
        $pizza = MenuItem::where('name', 'بيتزا مارغريتا')->first();

        $this->post(route('checkout.store'), [
            'name' => 'Alex Morgan',
            'email' => 'alex@example.com',
            'fulfillment_type' => 'delivery',
            'delivery_address' => '18 Pine Street, New York, 10012',
            'payment_method' => 'card',
            'items' => [$pizza->id => 2],
        ])->assertRedirect()->assertSessionHas('checkout');

        $this->assertDatabaseHas('orders', [
            'guest' => 'Alex Morgan',
            'customer_email' => 'alex@example.com',
            'fulfillment_type' => 'delivery',
            'payment_method' => 'card',
            'total' => 44,
        ]);
    }

    public function test_order_status_update_is_persisted(): void
    {
        $this->seed();

        $this->post(route('orders.status', '#1042'), ['status' => 'ready'])
            ->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'order_number' => 1042,
            'status' => 'ready',
        ]);
    }

    public function test_table_status_update_is_persisted(): void
    {
        $this->seed();

        $this->post(route('tables.status', 'table-1'), ['status' => 'occupied'])
            ->assertRedirect();

        $this->assertDatabaseHas('restaurant_tables', [
            'name' => 'Table 1',
            'status' => 'occupied',
        ]);
    }

    public function test_admin_can_create_an_order(): void
    {
        $this->seed();
        $table = RestaurantTable::where('name', 'Table 1')->first();

        $this->get(route('orders.create'))->assertOk()->assertSee('Start a new order');

        $pizza = MenuItem::where('name', 'بيتزا مارغريتا')->first();

        $this->post(route('orders.store'), [
            'guest' => 'Sam Rivera',
            'restaurant_table_id' => $table->id,
            'items' => [$pizza->id => 2],
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('orders', ['order_number' => 1043, 'guest' => 'Sam Rivera', 'status' => 'preparing']);
        $this->assertDatabaseHas('orders', ['order_number' => 1043, 'item_count' => 2, 'total' => 44]);
        $this->assertDatabaseHas('order_items', ['order_id' => Order::where('order_number', 1043)->value('id'), 'menu_item_id' => $pizza->id, 'quantity' => 2, 'line_total' => 44]);
        $this->assertDatabaseHas('restaurant_tables', ['id' => $table->id, 'status' => 'occupied']);
    }
}
