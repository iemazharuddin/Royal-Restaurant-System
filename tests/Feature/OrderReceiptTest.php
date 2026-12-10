<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class OrderReceiptTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_receipt_is_shown_after_admin_confirms_the_order(): void
    {
        $category = Category::create([
            'name' => 'Main Course',
            'slug' => 'main-course',
            'is_active' => true,
        ]);
        $menuItem = MenuItem::create([
            'category_id' => $category->id,
            'name' => 'Chicken Karahi',
            'slug' => 'chicken-karahi',
            'price' => 200,
            'is_available' => true,
        ]);

        $checkout = $this->post(route('orders.store'), [
            'customer_name' => 'Test Customer',
            'phone' => '03001234567',
            'address' => '1 Test Street',
            'items' => json_encode([
                ['menu_item_id' => $menuItem->id, 'quantity' => 2],
            ]),
        ]);

        $order = Order::query()->firstOrFail();
        $checkout->assertRedirect(route('home'))
            ->assertSessionHas('order_receipt_token', $order->receipt_token);
        $this->assertSame(64, strlen($order->receipt_token));
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'pending',
            'total' => '400.00',
        ]);

        $home = $this->get(route('home'));
        $home->assertOk()
            ->assertSee($order->order_number)
            ->assertSee(route('orders.receipt', $order->receipt_token), false);

        $pendingReceipt = $this->get(route('orders.receipt', $order->receipt_token));
        $pendingReceipt->assertOk()
            ->assertSee('waiting for restaurant confirmation')
            ->assertDontSee('Test Customer')
            ->assertDontSee('03001234567');

        Setting::create(['key' => 'restaurant_name', 'value' => 'Royal Test Restaurant']);
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('orders.edit', 'web'));

        $this->actingAs($user)
            ->patch(route('admin.orders.update-status', $order), ['status' => 'confirmed'])
            ->assertSessionHas('success');

        $this->assertSame('confirmed', $order->fresh()->status);
        $confirmedReceipt = $this->get(route('orders.receipt', $order->receipt_token));
        $confirmedReceipt->assertOk()
            ->assertSee('Royal Test Restaurant')
            ->assertSee('Confirmed')
            ->assertSee('Test Customer')
            ->assertSee('03001234567')
            ->assertSee('Chicken Karahi')
            ->assertSee('Print / Save as PDF')
            ->assertSee('Rs. 400.00');
    }

    public function test_order_status_cannot_be_confirmed_without_edit_permission(): void
    {
        $customer = Customer::create([
            'name' => 'Test Customer',
            'phone' => '03001234567',
            'address' => '1 Test Street',
        ]);
        $order = Order::create([
            'order_number' => 'RR-TEST-ORDER',
            'receipt_token' => Str::random(64),
            'customer_id' => $customer->id,
            'order_type' => 'delivery',
            'items' => [],
            'subtotal' => 0,
            'discount' => 0,
            'tax' => 0,
            'total' => 0,
            'status' => 'pending',
        ]);
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->patch(route('admin.orders.update-status', $order), ['status' => 'confirmed']);

        $response->assertForbidden();
        $this->assertSame('pending', $order->fresh()->status);
    }

    public function test_unknown_receipt_token_returns_not_found(): void
    {
        $response = $this->get(route('orders.receipt', str_repeat('a', 64)));

        $response->assertNotFound();
    }
}
